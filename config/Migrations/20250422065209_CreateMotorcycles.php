<?php
declare(strict_types=1);

use Migrations\AbstractMigration;

class CreateMotorcycles extends AbstractMigration
{
    /**
     * Change Method.
     *
     * More information on this method is available here:
     * https://book.cakephp.org/phinx/0/en/migrations.html#the-change-method
     * @return void
     */
    public function change(): void
    {
        $table = $this->table('motorcycles');
        $table
            ->addColumn('brand', 'string', ['limit' => 100])
            ->addColumn('type', 'string', ['limit' => 100])
            ->addColumn('color', 'string', ['limit' => 50])
            ->addColumn('year', 'integer')
            ->addColumn('price', 'decimal', [
                'precision' => 15,
                'scale' => 2,
                'default' => 0
            ])
            ->addColumn('stock', 'integer', ['default' => 0])
            ->addColumn('created', 'datetime', ['default' => 'CURRENT_TIMESTAMP'])
            ->addColumn('modified', 'datetime', ['null' => true])
            ->create();
    }
}
