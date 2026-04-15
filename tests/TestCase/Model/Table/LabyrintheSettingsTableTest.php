<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\LabyrintheSettingsTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\LabyrintheSettingsTable Test Case
 */
class LabyrintheSettingsTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\LabyrintheSettingsTable
     */
    protected $LabyrintheSettings;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.LabyrintheSettings',
        'app.Boardgames',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('LabyrintheSettings') ? [] : ['className' => LabyrintheSettingsTable::class];
        $this->LabyrintheSettings = $this->getTableLocator()->get('LabyrintheSettings', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->LabyrintheSettings);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\LabyrintheSettingsTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test buildRules method
     *
     * @return void
     * @link \App\Model\Table\LabyrintheSettingsTable::buildRules()
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
