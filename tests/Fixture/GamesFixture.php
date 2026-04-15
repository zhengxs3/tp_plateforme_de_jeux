<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * GamesFixture
 */
class GamesFixture extends TestFixture
{
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'id' => 1,
                'winner_user_id' => 1,
                'game_type' => 'Lorem ipsum dolor sit amet',
                'status' => 'Lorem ipsum dolor ',
                'created' => '2026-03-23 15:45:20',
                'modified' => '2026-03-23 15:45:20',
                'ended' => '2026-03-23 15:45:20',
            ],
        ];
        parent::init();
    }
}
