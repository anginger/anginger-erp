<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\models;

use yii\db\ActiveRecord;

/**
 * @property mixed $_id
 * @property mixed $order_uuid
 * @property mixed $product_uuid
 * @property mixed $display_name
 * @property mixed $qty
 * @property mixed $price_unit
 * @property mixed $price_subtotal
 */
class PosOrderLine extends ActiveRecord
{
    public static function tableName(): string { return 'pos_order_lines'; }

    public function rules(): array
    {
        return [
            [['_id'], 'integer'],
            [['order_uuid'], 'string'],
            [['product_uuid'], 'string'],
            [['display_name'], 'string'],
            [['qty'], 'number'],
            [['price_unit'], 'integer'],
            [['price_subtotal'], 'integer'],
        ];
    }
}
