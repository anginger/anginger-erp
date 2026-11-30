<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. Purchase order line model. */
namespace anginger\models;

use yii\db\ActiveRecord;

/**
 * @property int $_id
 * @property string $order_uuid
 * @property string $product_uuid
 * @property string $display_name
 * @property float $qty
 * @property int $price_unit
 * @property int $tax_rate
 * @property int $price_subtotal
 */
class PurchaseOrderLine extends ActiveRecord
{
    public static function tableName(): string { return 'purchase_order_lines'; }

    public function rules(): array
    {
        return [
            [['order_uuid', 'product_uuid', 'display_name', 'qty', 'price_unit'], 'required'],
            [['order_uuid', 'product_uuid'], 'string', 'max' => 36],
            [['display_name'], 'string', 'max' => 128],
            [['qty'], 'number'],
            [['price_unit', 'tax_rate', 'price_subtotal'], 'integer'],
        ];
    }
}
