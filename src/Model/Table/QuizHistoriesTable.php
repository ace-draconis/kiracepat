<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * QuizHistories Model
 *
 * @property \App\Model\Table\UsersTable&\Cake\ORM\Association\BelongsTo $Users
 * @property \App\Model\Table\QuizzesTable&\Cake\ORM\Association\BelongsTo $Quizzes
 *
 * @method \App\Model\Entity\QuizHistory newEmptyEntity()
 * @method \App\Model\Entity\QuizHistory newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\QuizHistory> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\QuizHistory get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\QuizHistory findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\QuizHistory patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\QuizHistory> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\QuizHistory|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\QuizHistory saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\QuizHistory>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\QuizHistory>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\QuizHistory>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\QuizHistory> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\QuizHistory>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\QuizHistory>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\QuizHistory>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\QuizHistory> deleteManyOrFail(iterable $entities, array $options = [])
 */
class QuizHistoriesTable extends Table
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

        $this->setTable('quiz_histories');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->belongsTo('Users', [
            'foreignKey' => 'user_id',
        ]);
        $this->belongsTo('Quizzes', [
            'foreignKey' => 'quiz_id',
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
            ->integer('score')
            ->requirePresence('score', 'create')
            ->notEmptyString('score');

        $validator
            ->integer('total_points')
            ->allowEmptyString('total_points');

        $validator
            ->integer('total_questions')
            ->requirePresence('total_questions', 'create')
            ->notEmptyString('total_questions');

        $validator
            ->numeric('percentage')
            ->requirePresence('percentage', 'create')
            ->notEmptyString('percentage');

        $validator
            ->integer('duration')
            ->requirePresence('duration', 'create')
            ->notEmptyString('duration');

        $validator
            ->dateTime('completed_at')
            ->requirePresence('completed_at', 'create')
            ->notEmptyDateTime('completed_at');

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

        return $rules;
    }
}
