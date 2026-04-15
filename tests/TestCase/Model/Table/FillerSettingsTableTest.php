<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\FillerSettingsTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\FillerSettingsTable Test Case
 */
class FillerSettingsTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\FillerSettingsTable
     */
    protected $FillerSettings;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.FillerSettings',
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
        $config = $this->getTableLocator()->exists('FillerSettings') ? [] : ['className' => FillerSettingsTable::class];
        $this->FillerSettings = $this->getTableLocator()->get('FillerSettings', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->FillerSettings);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\FillerSettingsTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test buildRules method
     *
     * @return void
     * @link \App\Model\Table\FillerSettingsTable::buildRules()
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
