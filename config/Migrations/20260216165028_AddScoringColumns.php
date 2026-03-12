<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class AddScoringColumns extends BaseMigration
{
    /**
     * Change Method.
     *
     * Add columns for 1000-point scoring system with time tracking
     *
     * @return void
     */
    public function change(): void
    {
        // Add columns to questions table for MCQ options
        $questions = $this->table('questions');
        $questions->addColumn('wrong_options', 'text', [
            'default' => null,
            'null' => true,
            'after' => 'answer',
        ]);
        $questions->update();

        // Add columns to attempts table for time tracking and points
        $attempts = $this->table('attempts');
        $attempts->addColumn('started_at', 'datetime', [
            'default' => null,
            'null' => true,
            'after' => 'is_correct',
        ]);
        $attempts->addColumn('time_taken', 'integer', [
            'default' => 0,
            'limit' => 11,
            'null' => false,
            'after' => 'started_at',
            'comment' => 'Time taken in seconds',
        ]);
        $attempts->addColumn('points_earned', 'integer', [
            'default' => 0,
            'limit' => 11,
            'null' => false,
            'after' => 'time_taken',
            'comment' => 'Points earned (max 1000 per question)',
        ]);
        $attempts->update();

        // Add total_points column to quiz_histories
        $histories = $this->table('quiz_histories');
        $histories->addColumn('total_points', 'integer', [
            'default' => 0,
            'limit' => 11,
            'null' => false,
            'after' => 'score',
            'comment' => 'Total points earned (max 10000)',
        ]);
        $histories->update();
    }
}
