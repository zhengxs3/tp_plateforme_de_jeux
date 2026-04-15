<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * LabyrintheSettings Model
 *
 * @property \App\Model\Table\BoardgamesTable&\Cake\ORM\Association\BelongsTo $Boardgames
 *
 * @method \App\Model\Entity\LabyrintheSetting newEmptyEntity()
 * @method \App\Model\Entity\LabyrintheSetting newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\LabyrintheSetting> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\LabyrintheSetting get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\LabyrintheSetting findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\LabyrintheSetting patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\LabyrintheSetting> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\LabyrintheSetting|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\LabyrintheSetting saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\LabyrintheSetting>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\LabyrintheSetting>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\LabyrintheSetting>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\LabyrintheSetting> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\LabyrintheSetting>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\LabyrintheSetting>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\LabyrintheSetting>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\LabyrintheSetting> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class LabyrintheSettingsTable extends Table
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

        $this->setTable('labyrinthe_settings');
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
