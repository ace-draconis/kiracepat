<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class AddUserIdToQuizzesAndHistories extends BaseMigration
{
    /**
     * Change Method.
     *
     * Add user_id column to quizzes and quiz_histories tables
     *
     * @return void
     */
    public function change(): void
    {
        // Add user_id to quizzes table
        $quizzes = $this->table('quizzes');
        $quizzes->addColumn('user_id', 'integer', [
            'default' => null,
            'limit' => 11,
            'null' => true,
            'after' => 'id',
        ]);
        $quizzes->addIndex(['user_id']);
        $quizzes->update();

        // Add user_id to quiz_histories table
        $histories = $this->table('quiz_histories');
        $histories->addColumn('user_id', 'integer', [
            'default' => null,
            'limit' => 11,
            'null' => true,
            'after' => 'id',
        ]);
        $histories->addIndex(['user_id']);
        $histories->update();
    }
}
