<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Purchase Entity
 *
 * @property int $id
 * @property int $motorcycle_id
 * @property int $quantity
 * @property string $total_price
 * @property \Cake\I18n\FrozenTime $created
 * @property \Cake\I18n\FrozenTime|null $modified
 *
 * @property \App\Model\Entity\Motorcycle $motorcycle
 * @property \App\Model\Entity\PurchaseDetail[] $purchase_details
 */
class Purchase extends Entity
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
        'motorcycle_id' => true,
        'quantity' => true,
        'total_price' => true,
        'created' => true,
        'modified' => true,
        'motorcycle' => true,
        'purchase_details' => true,
    ];
}
