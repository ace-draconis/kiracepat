<?php
declare(strict_types=1);

namespace App\Service;

/**
 * Question Generator Service
 * 
 * Generates arithmetic questions based on Kira Cepat formulas
 */
class QuestionGeneratorService
{
    /**
     * Generate questions for a quiz
     *
     * @param string $category Category (kawan_kecil or kawan_besar)
     * @param string $formulaType Formula type (plus or minus)
     * @param string $digit Target digit (1-9)
     * @param string $difficulty Difficulty level (easy, medium, hard)
     * @param int $count Number of questions to generate
     * @return array Array of questions with expressions and answers
     */
    public function generateQuestions(
        string $category,
        string $formulaType,
        string $digit,
        string $difficulty,
        int $count = 10
    ): array {
        $questions = [];
        $usedExpressions = []; // Track used expressions to prevent duplicates
        $maxAttempts = 1000; // Prevent infinite loop
        $attempts = 0;

        while (count($questions) < $count && $attempts < $maxAttempts) {
            $attempts++;
            $question = $this->generateSingleQuestion($category, $formulaType, $digit, $difficulty);
            
            if ($question && $this->validateQuestion($question, $category, $formulaType, $digit, $difficulty)) {
                // Check if this expression already exists
                if (!in_array($question['expression'], $usedExpressions)) {
                    $questions[] = $question;
                    $usedExpressions[] = $question['expression'];
                }
            }
        }

        return $questions;
    }

    /**
     * Generate a single question
     *
     * @param string $category
     * @param string $formulaType
     * @param string $digit
     * @param string $difficulty
     * @return array|null
     */
    private function generateSingleQuestion(
        string $category,
        string $formulaType,
        string $digit,
        string $difficulty
    ): ?array {
        $operationCount = $this->getOperationCount($difficulty);
        $numbers = [];
        $operators = [];
        
        // Set range based on category
        $maxRange = $category === 'kawan_kecil' ? 9 : 99;
        $maxFirstNumber = $category === 'kawan_kecil' ? 9 : 80;
        
        // Generate first number based on category
        $numbers[] = rand(1, $maxFirstNumber);
        
        // Insert forced number at random position (1 to operationCount)
        $forcedPosition = rand(1, $operationCount);
        
        for ($i = 1; $i <= $operationCount; $i++) {
            if ($i == $forcedPosition) {
                // Insert forced number ending with target digit
                $forcedNumber = $this->generateForcedNumber($digit, $category);
                $numbers[] = $forcedNumber;
                $operators[] = $formulaType === 'plus' ? '+' : '-';
            } else {
                // Generate random number within category limits
                $maxNum = $category === 'kawan_kecil' ? 9 : 50;
                $numbers[] = rand(1, $maxNum);
                $operators[] = rand(0, 1) ? '+' : '-';
            }
        }
        
        // Calculate result AND validate intermediate steps
        $result = $numbers[0];
        for ($i = 0; $i < count($operators); $i++) {
            if ($operators[$i] === '+') {
                $result += $numbers[$i + 1];
            } else {
                $result -= $numbers[$i + 1];
            }
            
            // CRITICAL: Each intermediate step must be within valid range
            if ($result < 0 || $result > $maxRange) {
                return null;
            }
        }
        
        // Build expression
        $expression = (string)$numbers[0];
        for ($i = 0; $i < count($operators); $i++) {
            $expression .= ' ' . $operators[$i] . ' ' . $numbers[$i + 1];
        }
        
        return [
            'expression' => $expression,
            'answer' => $result,
            'numbers' => $numbers,
            'operators' => $operators,
        ];
    }

    /**
     * Validate question against rules
     *
     * @param array $question
     * @param string $category
     * @param string $formulaType
     * @param string $digit
     * @param string $difficulty
     * @return bool
     */
    private function validateQuestion(
        array $question,
        string $category,
        string $formulaType,
        string $digit,
        string $difficulty
    ): bool {
        $numbers = $question['numbers'];
        $operators = $question['operators'];
        $answer = $question['answer'];
        
        // Set max range based on category
        $maxRange = $category === 'kawan_kecil' ? 9 : 99;
        
        // Rule 1: Final result must be within valid range
        if ($answer < 0 || $answer > $maxRange) {
            return false;
        }
        
        // Rule 1b: ALL intermediate steps must be within valid range (NO NEGATIVES!)
        $intermediateResult = $numbers[0];
        for ($i = 0; $i < count($operators); $i++) {
            if ($operators[$i] === '+') {
                $intermediateResult += $numbers[$i + 1];
            } else {
                $intermediateResult -= $numbers[$i + 1];
            }
            
            if ($intermediateResult < 0 || $intermediateResult > $maxRange) {
                return false; // Invalid intermediate step
            }
        }
        
        // Rule 2: Must have correct operation count
        $expectedCount = $this->getOperationCount($difficulty);
        if (count($operators) !== $expectedCount) {
            return false;
        }
        
        // Rule 3: Must contain forced digit with correct operator
        $hasForcedDigit = false;
        for ($i = 0; $i < count($numbers); $i++) {
            $lastDigit = abs($numbers[$i]) % 10;
            
            if ($lastDigit == $digit) {
                if ($i > 0) { // Not the first number
                    $operator = $operators[$i - 1];
                    if ($formulaType === 'plus' && $operator === '+') {
                        $hasForcedDigit = true;
                    } elseif ($formulaType === 'minus' && $operator === '-') {
                        $hasForcedDigit = true;
                    }
                }
            }
        }
        
        if (!$hasForcedDigit) {
            return false;
        }
        
        // Rule 4: Must not contain opposite digit with opposite operator
        // If formula is +8, must not have -8, -18, -28...
        // If formula is -2, must not have +2, +12, +22...
        for ($i = 1; $i < count($numbers); $i++) {
            $lastDigit = abs($numbers[$i]) % 10;
            $operator = $operators[$i - 1];
            
            if ($lastDigit == $digit) {
                if ($formulaType === 'plus' && $operator === '-') {
                    return false; // Found -X when we need +X
                }
                if ($formulaType === 'minus' && $operator === '+') {
                    return false; // Found +X when we need -X
                }
            }
        }
        
        return true;
    }

    /**
     * Generate a number ending with the target digit
     *
     * @param string $digit
     * @param string $category
     * @return int
     */
    private function generateForcedNumber(string $digit, string $category = 'kawan_besar'): int
    {
        $digitInt = (int)$digit;
        
        if ($category === 'kawan_kecil') {
            // For Kawan Kecil: only single digit (0-9)
            // If digit is 4, can only be 4 (not 14, 24, etc.)
            return $digitInt;
        }
        
        // For Kawan Besar: can be X, 1X, 2X, ... 8X (0-8 tens digit for reasonable range)
        $tensDigit = rand(0, 8);
        return ($tensDigit * 10) + $digitInt;
    }

    /**
     * Get operation count based on difficulty
     *
     * @param string $difficulty
     * @return int
     */
    private function getOperationCount(string $difficulty): int
    {
        return match($difficulty) {
            'easy' => 1,
            'medium' => 2,
            'hard' => 3,
            'extreme' => 4,
            default => 2,
        };
    }

    /**
     * Get formula rules for display
     *
     * @param string $category
     * @param string $formulaType
     * @return array
     */
    public function getFormulaRules(string $category, string $formulaType): array
    {
        if ($category === 'kawan_kecil') {
            if ($formulaType === 'plus') {
                return [
                    '1' => '-4 +5',
                    '2' => '-3 +5',
                    '3' => '-2 +5',
                    '4' => '-1 +5',
                ];
            } else {
                return [
                    '1' => '+4 -5',
                    '2' => '+3 -5',
                    '3' => '+2 -5',
                    '4' => '+1 -5',
                ];
            }
        } else { // kawan_besar
            if ($formulaType === 'plus') {
                return [
                    '1' => '-9 +10',
                    '2' => '-8 +10',
                    '3' => '-7 +10',
                    '4' => '-6 +10',
                    '5' => '-5 +10',
                    '6' => '-4 +10',
                    '7' => '-3 +10',
                    '8' => '-2 +10',
                    '9' => '-1 +10',
                ];
            } else {
                return [
                    '1' => '-10 +9',
                    '2' => '-10 +8',
                    '3' => '-10 +7',
                    '4' => '-10 +6',
                    '5' => '-10 +5',
                    '6' => '-10 +4',
                    '7' => '-10 +3',
                    '8' => '-10 +2',
                    '9' => '-10 +1',
                ];
            }
        }
    }

    /**
     * Get available digits for a category
     *
     * @param string $category
     * @return array
     */
    public function getAvailableDigits(string $category): array
    {
        if ($category === 'kawan_kecil') {
            return ['1', '2', '3', '4'];
        }
        
        return ['1', '2', '3', '4', '5', '6', '7', '8', '9'];
    }
}
