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
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->hasMany('Games', [
            'foreignKey' => 'boardgame_id',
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
            ->scalar('name')
            ->maxLength('name', 30)
            ->requirePresence('name', 'create')
            ->notEmptyString('name');

        $validator
            ->scalar('board_data')
            ->allowEmptyString('board_data');

        $validator
            ->integer('row_count')
            ->allowEmptyString('row_count');

        $validator
            ->integer('col_count')
            ->allowEmptyString('col_count');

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
        return $rules;
    }
}
