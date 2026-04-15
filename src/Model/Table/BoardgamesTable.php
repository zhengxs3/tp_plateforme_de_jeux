<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Boardgames Model
 *
 * @property \App\Model\Table\GamesTable&\Cake\ORM\Association\BelongsTo $Games
 * @property \App\Model\Table\FillerSettingsTable&\Cake\ORM\Association\HasMany $FillerSettings
 * @property \App\Model\Table\LabyrintheSettingsTable&\Cake\ORM\Association\HasMany $LabyrintheSettings
 *
 * @method \App\Model\Entity\Boardgame newEmptyEntity()
 * @method \App\Model\Entity\Boardgame newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Boardgame> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Boardgame get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Boardgame findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Boardgame patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Boardgame> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Boardgame|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Boardgame saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Boardgame>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Boardgame>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Boardgame>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Boardgame> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Boardgame>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Boardgame>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Boardgame>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Boardgame> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class BoardgamesTable extends Table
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

        $this->setTable('boardgames');
        $this->setDisplayField('board_type');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Games', [
            'foreignKey' => 'game_id',
            'joinType' => 'INNER',
        ]);
        $this->hasMany('FillerSettings', [
            'foreignKey' => 'boardgame_id',
        ]);
        $this->hasMany('LabyrintheSettings', [
            'foreignKey' => 'boardgame_id',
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
            ->scalar('board_data')
            ->requirePresence('board_data', 'create')
            ->notEmptyString('board_data');

        $validator
            ->scalar('board_type')
            ->maxLength('board_type', 20)
            ->requirePresence('board_type', 'create')
            ->notEmptyString('board_type');

        $validator
            ->integer('rows')
            ->requirePresence('rows', 'create')
            ->notEmptyString('rows');

        $validator
            ->integer('cols')
            ->requirePresence('cols', 'create')
            ->notEmptyString('cols');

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
