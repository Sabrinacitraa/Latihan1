<?php
declare(strict_types=1);

use Migrations\AbstractMigration;

class CreatePurchaseDetails extends AbstractMigration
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
        $table = $this->table('purchase_details');
        $table
            ->addColumn('purchase_id', 'integer') 
            ->addColumn('motorcycle_id', 'integer') 
            ->addColumn('quantity', 'integer')
            ->addColumn('price', 'decimal', [
                'precision' => 15,
                'scale' => 2,
                'default' => 0
            ])
            ->addColumn('created', 'datetime', ['default' => 'CURRENT_TIMESTAMP'])
            ->addColumn('modified', 'datetime', ['null' => true])
            ->addForeignKey('purchase_id', 'purchases', 'id', [
                'delete' => 'CASCADE', 
                'update' => 'NO_ACTION'
            ])
            ->addForeignKey('motorcycle_id', 'motorcycles', 'id', [
                'delete' => 'NO_ACTION', 
                'update' => 'NO_ACTION'
            ])
            ->create();

    }
}
