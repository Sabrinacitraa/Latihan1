<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * SalesFixture
 */
class SalesFixture extends TestFixture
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
                'customer_id' => 1,
                'sale_date' => '2025-04-22',
                'total_price' => 1.5,
                'created' => '2025-04-22 07:21:18',
                'modified' => '2025-04-22 07:21:18',
            ],
        ];
        parent::init();
    }
}
