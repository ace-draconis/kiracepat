<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Attempt Entity
 *
 * @property int $id
 * @property int $quiz_id
 * @property int $question_id
 * @property int $user_answer
 * @property bool $is_correct
 * @property \Cake\I18n\DateTime $answered_at
 *
 * @property \App\Model\Entity\Quiz $quiz
 * @property \App\Model\Entity\Question $question
 */
class Attempt extends Entity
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
        'quiz_id' => true,
        'question_id' => true,
        'user_answer' => true,
        'is_correct' => true,
        'answered_at' => true,
        'started_at' => true,
        'time_taken' => true,
        'points_earned' => true,
        'quiz' => true,
        'question' => true,
    ];
}
