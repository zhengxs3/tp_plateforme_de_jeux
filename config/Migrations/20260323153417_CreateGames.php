<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateGames extends BaseMigration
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
        $table = $this->table('games');

        $table->addColumn('boardgame_id', 'integer', [
            'default' => null,
            'null' => true,
        ]);

        $table->addColumn('status', 'string', [
            'limit' => 20,
            'null' => false,
        ]);

        $table->addColumn('created', 'datetime', [
            'null' => false,
        ]);

        $table->addColumn('modified', 'datetime', [
            'null' => false,
        ]);

        $table->create();
    }
}
