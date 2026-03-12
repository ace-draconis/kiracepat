<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Quiz Entity
 *
 * @property int $id
 * @property int|null $user_id
 * @property string $category
 * @property string $formula_type
 * @property string $digit
 * @property string $difficulty
 * @property string $answer_mode
 * @property bool $timer_enabled
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime $modified
 *
 * @property \App\Model\Entity\User|null $user
 * @property \App\Model\Entity\Attempt[] $attempts
 * @property \App\Model\Entity\Question[] $questions
 * @property \App\Model\Entity\QuizHistory[] $quiz_histories
 */
class Quiz extends Entity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'user_id' => true,
        'category' => true,
        'formula_type' => true,
        'digit' => true,
        'difficulty' => true,
        'answer_mode' => true,
        'timer_enabled' => true,
        'created' => true,
        'modified' => true,
        'user' => true,
        'attempts' => true,
        'questions' => true,
        'quiz_histories' => true,
    ];

    /**
     * Fields that should be cast to specific types
     *
     * @var array<string, string>
     */
    protected array $_casts = [
        'timer_enabled' => 'boolean',
    ];
}
