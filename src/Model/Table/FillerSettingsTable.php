<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * FillerSettings Model
 *
 * @property \App\Model\Table\BoardgamesTable&\Cake\ORM\Association\BelongsTo $Boardgames
 *
 * @method \App\Model\Entity\FillerSetting newEmptyEntity()
 * @method \App\Model\Entity\FillerSetting newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\FillerSetting> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\FillerSetting get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\FillerSetting findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\FillerSetting patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\FillerSetting> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\FillerSetting|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\FillerSetting saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\FillerSetting>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\FillerSetting>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\FillerSetting>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\FillerSetting> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\FillerSetting>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\FillerSetting>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\FillerSetting>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\FillerSetting> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class FillerSettingsTable extends Table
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

        $this->setTable('filler_settings');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Boardgames', [
            'foreignKey' => 'boardgame_id',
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
            ->integer('boardgame_id')
            ->notEmptyString('boardgame_id');

        $validator
            ->scalar('grid')
            ->requirePresence('grid', 'create')
            ->notEmptyString('grid');

        $validator
            ->scalar('colors')
            ->requirePresence('colors', 'create')
            ->notEmptyString('colors');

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
        $rules->add($rules->existsIn(['boardgame_id'], 'Boardgames'), ['errorField' => 'boardgame_id']);

        return $rules;
    }
}
