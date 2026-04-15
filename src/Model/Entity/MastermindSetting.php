<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * MastermindSetting Entity
 *
 * @property int $id
 * @property int $game_id
 * @property string $combination
 * @property string $steps
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime $modified
 *
 * @property \App\Model\Entity\Game $game
 */
class MastermindSetting extends Entity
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
        'game_id' => true,
        'combination' => true,
        'steps' => true,
        'created' => true,
        'modified' => true,
        'game' => true,
    ];
}
