<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Attempts Model
 *
 * @property \App\Model\Table\QuizzesTable&\Cake\ORM\Association\BelongsTo $Quizzes
 * @property \App\Model\Table\QuestionsTable&\Cake\ORM\Association\BelongsTo $Questions
 *
 * @method \App\Model\Entity\Attempt newEmptyEntity()
 * @method \App\Model\Entity\Attempt newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Attempt> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Attempt get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Attempt findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Attempt patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Attempt> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Attempt|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Attempt saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Attempt>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Attempt>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Attempt>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Attempt> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Attempt>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Attempt>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Attempt>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Attempt> deleteManyOrFail(iterable $entities, array $options = [])
 */
class AttemptsTable extends Table
{
    /**
     * Initialize method
     *
     * @param array<string, mixed> $config The configuration for the Table.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('attempts');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->belongsTo('Quizzes', [
            'foreignKey' => 'quiz_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Questions', [
            'foreignKey' => 'question_id',
            'joinType' => 'INNER',
        ]);
    }

    /**
     * Default validation rules.
     *
     * @param \Cake\Validation\Validator $validator Validator instance.
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->integer('quiz_id')
            ->notEmptyString('quiz_id');

        $validator
            ->integer('question_id')
            ->notEmptyString('question_id');

        $validator
            ->integer('user_answer')
            ->requirePresence('user_answer', 'create')
            ->notEmptyString('user_answer');

        $validator
            ->boolean('is_correct')
            ->requirePresence('is_correct', 'create')
            ->notEmptyString('is_correct');

        $validator
            ->dateTime('answered_at')
            ->requirePresence('answered_at', 'create')
            ->notEmptyDateTime('answered_at');

        return $validator;
    }

    /**
     * Returns a rules checker object that will be used for validating
     * application integrity.
     *
     * @param \Cake\ORM\RulesChecker $rules The rules object to be modified.
     * @return \Cake\ORM\RulesChecker
     */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->existsIn(['quiz_id'], 'Quizzes'), ['errorField' => 'quiz_id']);
        $rules->add($rules->existsIn(['question_id'], 'Questions'), ['errorField' => 'question_id']);

        return $rules;
    }
}
