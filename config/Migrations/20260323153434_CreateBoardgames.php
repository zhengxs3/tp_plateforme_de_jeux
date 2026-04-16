<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateBoardgames extends BaseMigration
{
    /**
     * Change Method.
     *
     * More information on this method is available here:
     * https://book.cakephp.org/migrations/5/en/migrations.html#the-change-method
     *
     * @return void
     */
    public function change(): void
    {
        $table = $this->table('boardgames');

        $table->addColumn('name', 'string', [
            'default' => null,
            'limit' => 30,
            'null' => false,
        ]);
        $table->addColumn('board_data', 'text', [
            'default' => null,
            'null' => true,
        ]);
        $table->addColumn('row_count', 'integer', [
            'default' => null,
            'null' => true,
        ]);
        $table->addColumn('col_count', 'integer', [
            'default' => null,
            'null' => true,
        ]);
        $table->addColumn('created', 'datetime', [
            'default' => null,
            'null' => false,
        ]);
        $table->addColumn('modified', 'datetime', [
            'default' => null,
            'null' => false,
        ]);
        $table->create();
    }
}
