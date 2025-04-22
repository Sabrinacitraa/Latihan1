<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * PurchasesFixture
 */
class PurchasesFixture extends TestFixture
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
                'motorcycle_id' => 1,
                'quantity' => 1,
                'total_price' => 1.5,
                'created' => '2025-04-22 07:21:04',
                'modified' => '2025-04-22 07:21:04',
            ],
        ];
        parent::init();
    }
}
