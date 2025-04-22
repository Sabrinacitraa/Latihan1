<?php
declare(strict_types=1);

use Migrations\AbstractMigration;

class CreateSaleDetails extends AbstractMigration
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
        $table = $this->table('sale_details');
        $table
            ->addColumn('sale_id', 'integer')
            ->addColumn('motorcycle_id', 'integer', ['null' => true])
            ->addColumn('quantity', 'integer', ['default' => 1])
            ->addColumn('price', 'decimal', [
                'precision' => 15,
                'scale' => 2,
                'default' => 0,
            ])
            ->addColumn('subtotal', 'decimal', [
                'precision' => 15,
                'scale' => 2,
                'default' => 0,
            ])
            ->addColumn('created', 'datetime', ['default' => 'CURRENT_TIMESTAMP'])
            ->addColumn('modified', 'datetime', ['null' => true])
            ->addForeignKey('sale_id', 'sales', 'id', [
                'delete' => 'CASCADE',
                'update' => 'NO_ACTION'
            ])
            ->addForeignKey('motorcycle_id', 'motorcycles', 'id', [
                'delete' => 'SET_NULL',
                'update' => 'NO_ACTION'
            ])
            ->create();
    }
}
