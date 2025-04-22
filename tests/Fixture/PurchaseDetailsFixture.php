<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * PurchaseDetailsFixture
 */
class PurchaseDetailsFixture extends TestFixture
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
                'purchase_id' => 1,
                'motorcycle_id' => 1,
                'quantity' => 1,
                'price' => 1.5,
                'created' => '2025-04-22 07:21:11',
                'modified' => '2025-04-22 07:21:11',
            ],
        ];
        parent::init();
    }
}
