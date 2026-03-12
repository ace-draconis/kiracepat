<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Question Entity
 *
 * @property int $id
 * @property int $quiz_id
 * @property string $expression
 * @property int $answer
 * @property string|null $wrong_options
 * @property int $position
 * @property \Cake\I18n\DateTime $created
 *
 * @property \App\Model\Entity\Quiz $quiz
 * @property \App\Model\Entity\Attempt[] $attempts
 */
class Question extends Entity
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
        'expression' => true,
        'answer' => true,
        'wrong_options' => true,
        'position' => true,
        'created' => true,
        'quiz' => true,
        'attempts' => true,
    ];
}
