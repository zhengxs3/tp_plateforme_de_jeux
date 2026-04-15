<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Boardgame Entity
 *
 * @property int $id
 * @property int $game_id
 * @property string $board_data
 * @property string $board_type
 * @property int $rows
 * @property int $cols
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime $modified
 *
 * @property \App\Model\Entity\Game $game
 * @property \App\Model\Entity\FillerSetting[] $filler_settings
 * @property \App\Model\Entity\LabyrintheSetting[] $labyrinthe_settings
 */
class Boardgame extends Entity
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
        'board_data' => true,
        'board_type' => true,
        'rows' => true,
        'cols' => true,
        'created' => true,
        'modified' => true,
        'game' => true,
        'filler_settings' => true,
        'labyrinthe_settings' => true,
    ];
}
