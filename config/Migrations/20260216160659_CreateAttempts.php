<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateAttempts extends BaseMigration
{
    /**
     * Change Method.
     *
     * More information on this method is available here:
     * https://book.cakephp.org/migrations/5/en/migrations.html#the-change-method
     *
     * @return void
     */
    public function change(): void
    {
        $table = $this->table('attempts');
        $table->addColumn('quiz_id', 'integer', [
            'default' => null,
            'limit' => 11,
            'null' => false,
        ]);
        $table->addColumn('question_id', 'integer', [
            'default' => null,
            'limit' => 11,
            'null' => false,
        ]);
        $table->addColumn('user_answer', 'integer', [
            'default' => null,
            'limit' => 11,
            'null' => false,
        ]);
        $table->addColumn('is_correct', 'boolean', [
            'default' => null,
            'null' => false,
        ]);
        $table->addColumn('answered_at', 'datetime', [
            'default' => null,
            'null' => false,
        ]);
        $table->create();
    }
}
