<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * QuizHistory Entity
 *
 * @property int $id
 * @property int|null $user_id
 * @property int $quiz_id
 * @property int $score
 * @property int $total_points
 * @property int $total_questions
 * @property float $percentage
 * @property int $duration
 * @property \Cake\I18n\DateTime $completed_at
 *
 * @property \App\Model\Entity\User|null $user
 * @property \App\Model\Entity\Quiz $quiz
 */
class QuizHistory extends Entity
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
        'quiz_id' => true,
        'score' => true,
        'total_points' => true,
        'total_questions' => true,
        'percentage' => true,
        'duration' => true,
        'completed_at' => true,
        'user' => true,
        'quiz' => true,
    ];
}
