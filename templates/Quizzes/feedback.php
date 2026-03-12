<div class="box has-text-centered" style="max-width: 700px; margin: 0 auto;">
    <?php if ($feedback['is_correct']): ?>
        <!-- Correct Answer -->
        <div style="margin: 15px 0;">
            <?= $this->Html->image('success.gif', ['alt' => 'Success', 'style' => 'width: auto ; height: 110px;']) ?>
        </div>
        <h1 class="title is-3 has-text-success">Amazing!</h1>
    <?php else: ?>
        <!-- Wrong Answer -->
        <div style="margin: 15px 0;">
            <?= $this->Html->image('fail.gif', ['alt' => 'Try Again', 'style' => 'width: auto; height: 110px;']) ?>
        </div>
        <h1 class="title is-3" style="color: var(--kid-orange);">Let's Try Again!</h1>
    <?php endif; ?>
    
    <!-- Encouragement Message -->
    <p class="subtitle is-5 has-text-grey-dark my-3" style="font-weight: 600; line-height: 1.4;">
        <?= h($encouragement) ?>
    </p>
    
    <style>
        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-30px); }
        }
    </style>
    
    <!-- Question and Answers -->
    <div class="notification is-light" style="border-radius: 15px;">
        <div class="quiz-expression mb-4">
            <?= h($feedback['expression']) ?> = ?
        </div>
        
        <div class="content is-medium">
            <p class="mb-3">
                Your answer: 
                <span class="tag is-large <?= $feedback['is_correct'] ? 'is-success' : 'is-danger' ?>">
                    <?= h($feedback['user_answer']) ?>
                </span>
            </p>
            
            <?php if (!$feedback['is_correct']): ?>
            <p>
                Correct answer: 
                <span class="tag is-large is-success">
                    <?= h($feedback['correct_answer']) ?>
                </span>
            </p>
            <?php endif; ?>
        </div>
        
        <!-- Time Taken (always shown for tracking) -->
        <div class="mt-4 pt-4" style="border-top: 2px solid #e2e8f0;">
            <span class="tag is-light is-medium">
                <span class="icon"><i class="fas fa-stopwatch"></i></span>
                <span><?= h($feedback['time_taken']) ?> seconds</span>
            </span>
            
            <?php if ($quiz->timer_enabled && $feedback['is_correct']): ?>
                <span class="tag is-primary is-medium ml-2">
                    <span class="icon"><i class="fas fa-trophy"></i></span>
                    <span><?= h($feedback['points_earned']) ?> points</span>
                </span>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Progress -->
    <p class="has-text-grey my-4">
        Question <strong><?= h($currentPosition) ?></strong> of <strong><?= h($totalQuestions) ?></strong>
    </p>
    
    <!-- Next Button -->
    <?= $this->Form->create(null, ['type' => 'post', 'id' => 'feedback-form']) ?>
    <div class="mt-5">
        <?= $this->Form->button(
            $currentPosition < $totalQuestions ? 'Next Question →' : 'See Results 🎉',
            [
                'class' => 'button is-primary is-large is-rounded is-fullwidth',
                'style' => 'font-size: 1.5em;',
                'id' => 'next-button'
            ]
        ) ?>
        <p class="has-text-grey mt-3" id="auto-advance-timer" style="font-size: 1em;">
            Auto-advancing in <strong><span id="countdown">10</span></strong> seconds...
        </p>
    </div>
    <?= $this->Form->end() ?>
    
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        let countdown = 5;
        const countdownElement = document.getElementById('countdown');
        const form = document.getElementById('feedback-form');
        const timerDisplay = document.getElementById('auto-advance-timer');
        
        const timer = setInterval(function() {
            countdown--;
            countdownElement.textContent = countdown;
            
            if (countdown <= 0) {
                clearInterval(timer);
                timerDisplay.textContent = 'Advancing...';
                form.submit();
            }
        }, 1000);
        
        // Clear timer if user manually clicks next button
        const nextButton = document.getElementById('next-button');
        nextButton.addEventListener('click', function() {
            clearInterval(timer);
        });
    });
    </script>
    
    <!-- Quiz Info -->
    <div class="mt-5 pt-4 has-text-grey" style="border-top: 2px solid #e2e8f0;">
        <span class="tag is-light"><?= h(ucwords(str_replace('_', ' ', $quiz->category))) ?></span>
        <span class="tag is-light"><?= h(ucfirst($quiz->formula_type)) ?> <?= h($quiz->digit) ?></span>
        <span class="tag is-light"><?= h(ucfirst($quiz->difficulty)) ?></span>
    </div>
</div>
