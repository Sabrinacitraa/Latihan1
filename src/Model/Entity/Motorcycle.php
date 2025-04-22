<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Motorcycle Entity
 *
 * @property int $id
 * @property string $brand
 * @property string $type
 * @property string $color
 * @property int $year
 * @property string $price
 * @property int $stock
 * @property \Cake\I18n\FrozenTime $created
 * @property \Cake\I18n\FrozenTime|null $modified
 *
 * @property \App\Model\Entity\PurchaseDetail[] $purchase_details
 * @property \App\Model\Entity\Purchase[] $purchases
 * @property \App\Model\Entity\SaleDetail[] $sale_details
 */
class Motorcycle extends Entity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
     *
     * @var array<string, bool>
     */
    protected $_accessible = [
        'brand' => true,
        'type' => true,
        'color' => true,
        'year' => true,
        'price' => true,
        'stock' => true,
        'created' => true,
        'modified' => true,
        'purchase_details' => true,
        'purchases' => true,
        'sale_details' => true,
    ];
}
