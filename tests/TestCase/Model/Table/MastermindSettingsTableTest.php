<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\MastermindSettingsTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\MastermindSettingsTable Test Case
 */
class MastermindSettingsTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\MastermindSettingsTable
     */
    protected $MastermindSettings;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.MastermindSettings',
        'app.Games',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('MastermindSettings') ? [] : ['className' => MastermindSettingsTable::class];
        $this->MastermindSettings = $this->getTableLocator()->get('MastermindSettings', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->MastermindSettings);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\MastermindSettingsTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test buildRules method
     *
     * @return void
     * @link \App\Model\Table\MastermindSettingsTable::buildRules()
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
