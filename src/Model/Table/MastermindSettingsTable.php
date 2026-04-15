<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * MastermindSettings Model
 *
 * @property \App\Model\Table\GamesTable&\Cake\ORM\Association\BelongsTo $Games
 *
 * @method \App\Model\Entity\MastermindSetting newEmptyEntity()
 * @method \App\Model\Entity\MastermindSetting newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\MastermindSetting> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\MastermindSetting get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\MastermindSetting findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\MastermindSetting patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\MastermindSetting> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\MastermindSetting|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\MastermindSetting saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\MastermindSetting>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\MastermindSetting>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\MastermindSetting>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\MastermindSetting> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\MastermindSetting>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\MastermindSetting>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\MastermindSetting>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\MastermindSetting> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class MastermindSettingsTable extends Table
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

        $this->setTable('mastermind_settings');
        $this->setDisplayField('combination');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Games', [
            'foreignKey' => 'game_id',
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
            ->integer('game_id')
            ->notEmptyString('game_id');

        $validator
            ->scalar('combination')
            ->maxLength('combination', 255)
            ->requirePresence('combination', 'create')
            ->notEmptyString('combination');

        $validator
            ->scalar('steps')
            ->requirePresence('steps', 'create')
            ->notEmptyString('steps');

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
        $rules->add($rules->existsIn(['game_id'], 'Games'), ['errorField' => 'game_id']);

        return $rules;
    }
}
