<?php
declare(strict_types=1);

namespace App\Controller;

use App\Service\QuestionGeneratorService;

/**
 * Quizzes Controller
 *
 * @property \App\Model\Table\QuizzesTable $Quizzes
 */
class QuizzesController extends AppController
{
    private QuestionGeneratorService $questionGenerator;

    public function initialize(): void
    {
        parent::initialize();
        $this->questionGenerator = new QuestionGeneratorService();
        
        // Load users for the user selector
        $Users = $this->fetchTable('Users');
        $users = $Users->find()->all();
        $this->set(compact('users'));
    }

    /**
     * Select user for quiz session
     */
    public function selectUser($id = null)
    {
        $Users = $this->fetchTable('Users');
        $user = $Users->get($id);
        
        $session = $this->request->getSession();
        $session->write('selected_user', [
            'id' => $user->id,
            'name' => $user->name
        ]);
        
        $this->Flash->success('Welcome, ' . $user->name . '! 🎉');
        return $this->redirect(['action' => 'index']);
    }

    /**
     * Home/Index page
     */
    public function index()
    {
        $this->viewBuilder()->setLayout('quiz');
        
        // Get recent quiz histories
        $QuizHistories = $this->fetchTable('QuizHistories');
        $recentQuizzes = $QuizHistories->find()
            ->contain(['Quizzes', 'Users'])
            ->orderDesc('QuizHistories.completed_at')
            ->limit(5)
            ->all();
        
        $this->set(compact('recentQuizzes'));
    }

    /**
     * Step 1: Select Category
     */
    public function setup()
    {
        $this->viewBuilder()->setLayout('quiz');
        $step = (int)$this->request->getQuery('step', 1);
        
        // Clear session config when starting over (step 1)
        if ($step === 1 && !$this->request->is('post')) {
            $session = $this->request->getSession();
            $session->delete('quizConfig');
        }
        
        if ($this->request->is('post')) {
            $data = $this->request->getData();
            
            // Store in session
            $session = $this->request->getSession();
            $quizConfig = $session->read('quizConfig', []);
            $quizConfig = array_merge($quizConfig, $data);
            $session->write('quizConfig', $quizConfig);
            
            // Determine next step
            if ($step == 6) {
                // All steps complete, create quiz
                return $this->redirect(['action' => 'create']);
            } else {
                return $this->redirect(['action' => 'setup', '?' => ['step' => $step + 1]]);
            }
        }
        
        $session = $this->request->getSession();
        $quizConfig = $session->read('quizConfig', []);
        
        // Prepare data for current step
        $stepData = $this->getStepData($step, $quizConfig);
        
        $this->set(compact('step', 'quizConfig', 'stepData'));
    }

    /**
     * Create quiz with questions
     */
    public function create()
    {
        $session = $this->request->getSession();
        $config = $session->read('quizConfig', []);
        
        // Validate all required configuration exists
        $requiredKeys = ['category', 'formula_type', 'digit', 'difficulty', 'answer_mode', 'timer_enabled'];
        foreach ($requiredKeys as $key) {
            if (!isset($config[$key])) {
                $this->Flash->error('Quiz configuration incomplete. Please complete all steps.');
                return $this->redirect(['action' => 'setup']);
            }
        }
        
        // Get selected user from session
        $selectedUser = $session->read('selected_user');
        
        // Create quiz
        $quiz = $this->Quizzes->newEntity([
            'user_id' => $selectedUser['id'] ?? null,
            'category' => $config['category'],
            'formula_type' => $config['formula_type'],
            'digit' => $config['digit'],
            'difficulty' => $config['difficulty'],
            'answer_mode' => $config['answer_mode'],
            'timer_enabled' => $config['timer_enabled'] === 'yes',
        ]);
        
        if ($this->Quizzes->save($quiz)) {
            // Generate questions
            $questions = $this->questionGenerator->generateQuestions(
                $config['category'],
                $config['formula_type'],
                $config['digit'],
                $config['difficulty'],
                10
            );
            
            // Save questions
            $Questions = $this->fetchTable('Questions');
            foreach ($questions as $index => $questionData) {
                // Generate wrong options for MCQ
                $wrongOptions = [];
                if ($config['answer_mode'] === 'objective' || $config['answer_mode'] === 'mixed') {
                    $allOptions = $this->generateMCQOptions($questionData['answer']);
                    // Remove correct answer to get only wrong ones
                    $wrongOptions = array_values(array_filter($allOptions, fn($opt) => $opt !== $questionData['answer']));
                }
                
                $question = $Questions->newEntity([
                    'quiz_id' => $quiz->id,
                    'expression' => $questionData['expression'],
                    'answer' => $questionData['answer'],
                    'wrong_options' => !empty($wrongOptions) ? json_encode($wrongOptions) : null,
                    'position' => $index + 1,
                ]);
                $Questions->save($question);
            }
            
            // Clear session config
            $session->delete('quizConfig');
            
            // Redirect to first question
            return $this->redirect(['action' => 'take', $quiz->id]);
        }
        
        $this->Flash->error('Failed to create quiz. Please try again.');
        return $this->redirect(['action' => 'setup']);
    }

    /**
     * Take quiz
     */
    public function take($id = null)
    {
        $this->viewBuilder()->setLayout('quiz');
        
        $quiz = $this->Quizzes->get($id, contain: ['Questions']);
        
        if (empty($quiz->questions)) {
            $this->Flash->error('Quiz has no questions.');
            return $this->redirect(['action' => 'index']);
        }
        
        $session = $this->request->getSession();
        
        // Check if quiz is already completed
        if ($session->check("quiz_{$id}_completed")) {
            $this->Flash->info('This quiz has already been completed.');
            return $this->redirect(['action' => 'result', $id]);
        }
        
        $currentPosition = $session->read("quiz_{$id}_position", 1);
        
        // Find current question
        $currentQuestion = null;
        foreach ($quiz->questions as $question) {
            if ($question->position == $currentPosition) {
                $currentQuestion = $question;
                break;
            }
        }
        
        if (!$currentQuestion) {
            // Quiz complete
            return $this->redirect(['action' => 'result', $id]);
        }
        
        // Check if this question has already been answered
        $Attempts = $this->fetchTable('Attempts');
        $existingAttempt = $Attempts->find()
            ->where([
                'quiz_id' => $id,
                'question_id' => $currentQuestion->id
            ])
            ->first();
        
        if ($existingAttempt) {
            // Question already answered, move to next question
            $session->write("quiz_{$id}_position", $currentPosition + 1);
            return $this->redirect(['action' => 'take', $id]);
        }
        
        if ($this->request->is('post')) {
            // Double-check: Prevent duplicate submission
            $Attempts = $this->fetchTable('Attempts');
            $existingAttempt = $Attempts->find()
                ->where([
                    'quiz_id' => $id,
                    'question_id' => $currentQuestion->id
                ])
                ->first();
            
            if ($existingAttempt) {
                // Already answered, redirect to next question
                $session->write("quiz_{$id}_position", $currentPosition + 1);
                return $this->redirect(['action' => 'take', $id]);
            }
            
            $userAnswer = (int)$this->request->getData('answer');
            $isCorrect = $userAnswer === $currentQuestion->answer;
            
            // Calculate time taken and points (always track time, even if timer disabled)
            $startTime = $session->read("quiz_{$id}_q{$currentPosition}_start");
            $timeTaken = $startTime ? time() - $startTime : 0;
            $pointsEarned = $this->calculatePoints($quiz, $isCorrect, $timeTaken);
            
            // Save attempt
            $attempt = $Attempts->newEntity([
                'quiz_id' => $id,
                'question_id' => $currentQuestion->id,
                'user_answer' => $userAnswer,
                'is_correct' => $isCorrect,
                'answered_at' => new \DateTime(),
                'started_at' => $startTime ? (new \DateTime())->setTimestamp($startTime) : null,
                'time_taken' => $timeTaken,
                'points_earned' => $pointsEarned,
            ]);
            $Attempts->save($attempt);
            
            // Store feedback data in session for feedback page
            $session->write("quiz_{$id}_feedback", [
                'is_correct' => $isCorrect,
                'user_answer' => $userAnswer,
                'correct_answer' => $currentQuestion->answer,
                'expression' => $currentQuestion->expression,
                'time_taken' => $timeTaken,
                'points_earned' => $pointsEarned,
                'position' => $currentPosition,
            ]);
            
            $session->delete("quiz_{$id}_q{$currentPosition}_start");
            
            // Redirect to feedback page
            return $this->redirect(['action' => 'feedback', $id]);
        }
        
        // Track question start time (always track, even if timer disabled)
        if (!$session->check("quiz_{$id}_q{$currentPosition}_start")) {
            $session->write("quiz_{$id}_q{$currentPosition}_start", time());
        }
        
        // Generate MCQ options if needed
        $options = [];
        $showAsMCQ = false;
        
        if ($quiz->answer_mode === 'objective') {
            $showAsMCQ = true;
        } elseif ($quiz->answer_mode === 'mixed') {
            // Randomly decide for mixed mode (50/50 chance)
            $showAsMCQ = (rand(0, 1) === 1);
        }
        
        if ($showAsMCQ) {
            // Try to use stored wrong options first
            if ($currentQuestion->wrong_options) {
                $wrongOptions = json_decode($currentQuestion->wrong_options, true);
                $options = array_merge([$currentQuestion->answer], $wrongOptions);
            } else {
                // Generate options on-the-fly if not stored (for backward compatibility)
                $options = $this->generateMCQOptions($currentQuestion->answer);
            }
            shuffle($options);
        }
        
        $totalQuestions = count($quiz->questions);
        $progress = ($currentPosition / $totalQuestions) * 100;
        
        // Get formula display data
        $formulaData = $this->getFormulaDisplay($quiz->category, $quiz->formula_type, $quiz->digit);
        
        $this->set(compact('quiz', 'currentQuestion', 'currentPosition', 'totalQuestions', 'progress', 'options', 'formulaData'));
    }

    /**
     * Show feedback after answering a question
     */
    public function feedback($id = null)
    {
        $this->viewBuilder()->setLayout('quiz');
        
        $session = $this->request->getSession();
        
        // Check if quiz is already completed
        if ($session->check("quiz_{$id}_completed")) {
            return $this->redirect(['action' => 'result', $id]);
        }
        
        $feedback = $session->read("quiz_{$id}_feedback");
        
        if (empty($feedback)) {
            // No feedback data, redirect back to quiz
            return $this->redirect(['action' => 'take', $id]);
        }
        
        $quiz = $this->Quizzes->get($id);
        $currentPosition = $session->read("quiz_{$id}_position", 1);
        $totalQuestions = $this->Quizzes->Questions->find()->where(['quiz_id' => $id])->count();
        
        // Get encouragement message
        $encouragement = $this->getEncouragementMessage($feedback['is_correct']);
        
        // Get formula display data
        $formulaData = $this->getFormulaDisplay($quiz->category, $quiz->formula_type, $quiz->digit);
        
        // Handle "Next Question" button
        if ($this->request->is('post')) {
            $session->delete("quiz_{$id}_feedback");
            $session->write("quiz_{$id}_position", $currentPosition + 1);
            return $this->redirect(['action' => 'take', $id]);
        }
        
        $this->set(compact('quiz', 'feedback', 'encouragement', 'currentPosition', 'totalQuestions', 'formulaData'));
    }

    /**
     * Quiz result
     */
    public function result($id = null)
    {
        $this->viewBuilder()->setLayout('quiz');
        
        $quiz = $this->Quizzes->get($id, contain: ['Questions']);
        
        // Get attempts
        $Attempts = $this->fetchTable('Attempts');
        $attempts = $Attempts->find()
            ->where(['quiz_id' => $id])
            ->all();
        
        $score = 0;
        $totalPoints = 0;
        foreach ($attempts as $attempt) {
            if ($attempt->is_correct) {
                $score++;
            }
            $totalPoints += $attempt->points_earned;
        }
        
        $totalQuestions = count($quiz->questions);
        $percentage = ($score / $totalQuestions) * 100;
        $stars = $this->calculateStars($percentage);
        
        // Calculate total duration
        $totalDuration = 0;
        foreach ($attempts as $attempt) {
            $totalDuration += $attempt->time_taken;
        }
        
        // Save history
        $session = $this->request->getSession();
        $selectedUser = $session->read('selected_user');
        
        $QuizHistories = $this->fetchTable('QuizHistories');
        $history = $QuizHistories->newEntity([
            'user_id' => $selectedUser['id'] ?? null,
            'quiz_id' => $id,
            'score' => $score,
            'total_points' => $totalPoints,
            'total_questions' => $totalQuestions,
            'percentage' => $percentage,
            'duration' => $totalDuration,
            'completed_at' => new \DateTime(),
        ]);
        $QuizHistories->save($history);
        
        // Mark quiz as completed and clear all quiz session data
        $session = $this->request->getSession();
        $session->write("quiz_{$id}_completed", true);
        $session->delete("quiz_{$id}_position");
        $session->delete("quiz_{$id}_feedback");
        
        // Clear all question start times
        foreach ($quiz->questions as $question) {
            $session->delete("quiz_{$id}_q{$question->position}_start");
        }
        
        $this->set(compact('quiz', 'score', 'totalQuestions', 'percentage', 'stars', 'attempts', 'totalPoints'));
    }

    /**
     * Quiz history
     */
    public function history()
    {
        $this->viewBuilder()->setLayout('quiz');
        
        $QuizHistories = $this->fetchTable('QuizHistories');
        $histories = $QuizHistories->find()
            ->contain(['Quizzes', 'Users'])
            ->orderDesc('QuizHistories.completed_at')
            ->all();
        
        $this->set(compact('histories'));
    }

    /**
     * Retake quiz - creates new session with same questions
     * 
     * @param int|null $id Original quiz ID
     */
    public function retake($id = null)
    {
        $originalQuiz = $this->Quizzes->get($id, contain: ['Questions']);
        
        // Create new quiz with same configuration
        $newQuiz = $this->Quizzes->newEntity([
            'category' => $originalQuiz->category,
            'formula_type' => $originalQuiz->formula_type,
            'digit' => $originalQuiz->digit,
            'difficulty' => $originalQuiz->difficulty,
            'answer_mode' => $originalQuiz->answer_mode,
            'timer_enabled' => $originalQuiz->timer_enabled,
        ]);
        
        if ($this->Quizzes->save($newQuiz)) {
            // Copy questions to new quiz
            $Questions = $this->fetchTable('Questions');
            foreach ($originalQuiz->questions as $question) {
                $newQuestion = $Questions->newEntity([
                    'quiz_id' => $newQuiz->id,
                    'expression' => $question->expression,
                    'answer' => $question->answer,
                    'wrong_options' => $question->wrong_options,
                    'position' => $question->position,
                ]);
                $Questions->save($newQuestion);
            }
            
            $this->Flash->success('Ready to retake the quiz!');
            return $this->redirect(['action' => 'take', $newQuiz->id]);
        }
        
        $this->Flash->error('Failed to create retake quiz.');
        return $this->redirect(['action' => 'history']);
    }

    /**
     * Get step data for setup wizard
     */
    private function getStepData(int $step, array $config): array
    {
        return match($step) {
            1 => [
                'title' => 'Select Category',
                'field' => 'category',
                'options' => [
                    'kawan_kecil' => 'Kawan Kecil',
                    'kawan_besar' => 'Kawan Besar',
                ],
            ],
            2 => [
                'title' => 'Select Formula Type',
                'field' => 'formula_type',
                'options' => [
                    'plus' => 'Plus Formula (+)',
                    'minus' => 'Minus Formula (-)',
                ],
            ],
            3 => [
                'title' => 'Select Digit',
                'field' => 'digit',
                'options' => $this->getDigitOptions($config['category'] ?? 'kawan_besar', $config['formula_type'] ?? 'plus'),
            ],
            4 => [
                'title' => 'Select Difficulty',
                'field' => 'difficulty',
                'options' => [
                    'easy' => 'Easy (1 operation)',
                    'medium' => 'Medium (2 operations)',
                    'hard' => 'Hard (3 operations)',
                    'extreme' => 'Extreme (4 operations)',
                ],
            ],
            5 => [
                'title' => 'Answer Mode',
                'field' => 'answer_mode',
                'options' => [
                    'objective' => 'Multiple Choice',
                    'subjective' => 'Type Answer',
                    'mixed' => 'Mixed',
                ],
            ],
            6 => [
                'title' => 'Timer Settings',
                'field' => 'timer_enabled',
                'options' => [
                    'yes' => 'With Timer (3 min/question)',
                    'no' => 'No Timer',
                ],
            ],
            default => [],

        };
    }

    /**
     * Get digit options for category with formula display
     */
    private function getDigitOptions(string $category, string $formulaType): array
    {
        $digits = $this->questionGenerator->getAvailableDigits($category);
        $base = $category === 'kawan_kecil' ? 5 : 10;
        
        $options = [];
        foreach ($digits as $digit) {
            $complement = $base - (int)$digit;
            
            if ($formulaType === 'plus') {
                // Plus formula: +digit = +base-complement
                $formula = "+{$digit} = +{$base}-{$complement}";
            } else {
                // Minus formula
                if ($category === 'kawan_kecil') {
                    // Kawan Kecil: -digit = +complement-base
                    $formula = "-{$digit} = +{$complement}-{$base}";
                } else {
                    // Kawan Besar: -digit = -base+complement
                    $formula = "-{$digit} = -{$base}+{$complement}";
                }
            }
            
            $options[$digit] = $formula;
        }
        return $options;
    }

    /**
     * Get formula display text for the quiz
     * 
     * @param string $category Category (kawan_kecil or kawan_besar)
     * @param string $formulaType Formula type (plus or minus)
     * @param string $digit Digit (1-9)
     * @return array Array with 'category' and 'formula' keys
     */
    private function getFormulaDisplay(string $category, string $formulaType, string $digit): array
    {
        $categoryName = $category === 'kawan_kecil' ? 'Kawan Kecil' : 'Kawan Besar';
        
        // Determine base number (5 for Kawan Kecil, 10 for Kawan Besar)
        $base = $category === 'kawan_kecil' ? 5 : 10;
        
        // Calculate complement
        $complement = $base - (int)$digit;
        
        if ($formulaType === 'plus') {
            // Plus formula: +digit = -complement +base
            // Example: +3 = -2 +5 (for Kawan Kecil)
            // Example: +8 = -2 +10 (for Kawan Besar)
            $formula = "+{$digit} = -{$complement} +{$base}";
        } else {
            // Minus formula differs between Kawan Kecil and Kawan Besar
            if ($category === 'kawan_kecil') {
                // Kawan Kecil: -digit = +complement -base
                // Example: -3 = +2 -5
                $formula = "-{$digit} = +{$complement} -{$base}";
            } else {
                // Kawan Besar: -digit = -base +complement
                // Example: -3 = -10 +7
                $formula = "-{$digit} = -{$base} +{$complement}";
            }
        }
        
        return [
            'category' => $categoryName,
            'formula' => $formula
        ];
    }

    /**
     * Calculate points based on correctness and time taken
     * 
     * @param object $quiz Quiz entity
     * @param bool $isCorrect Whether answer is correct
     * @param int $timeTaken Time taken in seconds
     * @return int Points earned (0-1000)
     */
    private function calculatePoints($quiz, bool $isCorrect, int $timeTaken): int
    {
        if (!$isCorrect) {
            return 0;
        }
        
        // If timer is disabled, give full 1000 points for correct answer
        if (!$quiz->timer_enabled) {
            return 1000;
        }
        
        // For timed questions: 3 minutes (180 seconds) max
        // Faster answers get more points
        // Formula: 1000 - (timeTaken / 180 * 999) with minimum 1 point
        $maxTime = 180; // 3 minutes
        if ($timeTaken >= $maxTime) {
            return 1; // Minimum points for correct answer
        }
        
        $timeRatio = $timeTaken / $maxTime;
        $points = 1000 - (int)($timeRatio * 999);
        
        return max(1, min(1000, $points));
    }

    /**
     * Generate MCQ options
     */
    private function generateMCQOptions(int $correctAnswer): array
    {
        $options = [$correctAnswer];
        
        while (count($options) < 4) {
            $offset = rand(-10, 10);
            $option = $correctAnswer + $offset;
            
            if ($option >= 0 && $option <= 99 && !in_array($option, $options)) {
                $options[] = $option;
            }
        }
        
        shuffle($options);
        return $options;
    }

    /**
     * Calculate stars based on percentage
     */
    private function calculateStars(float $percentage): int
    {
        if ($percentage >= 90) return 5;
        if ($percentage >= 80) return 4;
        if ($percentage >= 60) return 3;
        if ($percentage >= 40) return 2;
        return 1;
    }

    /**
     * Get random encouragement message based on answer correctness
     * 
     * @param bool $isCorrect Whether the answer was correct
     * @return string Encouragement message
     */
    private function getEncouragementMessage(bool $isCorrect): string
    {
        if ($isCorrect) {
            $correctMessages = [
                'Amazing! You got it! 🎉',
                'Excellent work! 🌟',
                'Perfect! Keep it up! 👏',
                'Brilliant! You\'re doing great! ✨',
                'Fantastic! You\'re a math star! ⭐',
                'Wonderful! That\'s correct! 🎊',
                'Outstanding! You nailed it! 🚀',
                'Superb! You\'re on fire! 🔥',
                'Incredible! Keep going! 💪',
                'Great job! You\'re awesome! 🎯',
                'Yes! That\'s right! 🎈',
                'Spectacular! Well done! 🏆',
                'You\'re crushing it! 💯',
                'Perfect answer! Smart! 🧠',
                'Wow! You\'re amazing! 🌈',
            ];
            return $correctMessages[array_rand($correctMessages)];
        } else {
            $wrongMessages = [
                'Not quite, but don\'t give up! 💪',
                'Keep trying! You\'re learning! 📚',
                'Almost there! Practice makes perfect! ⭐',
                'Don\'t worry! Let\'s learn from this! 🌱',
                'That\'s okay! Every mistake helps you grow! 🌟',
                'Nice try! You\'ll get the next one! 👍',
                'Keep going! You\'re doing great! 🎯',
                'Don\'t stop now! You can do it! 💫',
                'Good effort! Let\'s keep practicing! 📝',
                'Stay positive! You\'re improving! 🌈',
                'That\'s alright! Every expert was once a beginner! 🚀',
                'Keep your head up! You\'re on the right track! 🌻',
                'No worries! Let\'s move forward! 🎈',
                'Good attempt! You\'re getting better! 💡',
                'Stay strong! You\'ve got this! ⚡',
            ];
            return $wrongMessages[array_rand($wrongMessages)];
        }
    }}