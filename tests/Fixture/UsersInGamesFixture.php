<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * UsersInGamesFixture
 */
class UsersInGamesFixture extends TestFixture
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
                'user_id' => 1,
                'game_id' => 1,
                'final_score' => 1,
                'chrono' => 1,
                'created' => '2026-03-23 15:50:03',
                'modified' => '2026-03-23 15:50:03',
            ],
        ];
        parent::init();
    }
}
