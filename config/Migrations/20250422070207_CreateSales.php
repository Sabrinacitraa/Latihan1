<?php
declare(strict_types=1);

use Migrations\AbstractMigration;

class CreateSales extends AbstractMigration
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
        $table = $this->table('sales');
        $table
            ->addColumn('customer_id', 'integer', ['null' => true])
            ->addColumn('sale_date', 'date')
            ->addColumn('total_price', 'decimal', [
                'precision' => 15,
                'scale' => 2,
                'default' => 0,
            ])
            ->addColumn('created', 'datetime', ['default' => 'CURRENT_TIMESTAMP'])
            ->addColumn('modified', 'datetime', ['null' => true])
            ->addForeignKey('customer_id', 'customers', 'id', [
                'delete' => 'SET_NULL',
                'update' => 'NO_ACTION'
            ])
            ->create();

    }
}
