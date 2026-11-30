<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\models;

use yii\db\ActiveRecord;

/**
 * @property mixed $_id
 * @property mixed $cart_uuid
 * @property mixed $product_uuid
 * @property mixed $display_name
 * @property mixed $qty
 * @property mixed $price_unit
 */
class ShopCartLine extends ActiveRecord
{
    public static function tableName(): string { return 'shop_cart_lines'; }

    public function rules(): array
    {
        return [
            [['_id'], 'integer'],
            [['cart_uuid'], 'string'],
            [['product_uuid'], 'string'],
            [['display_name'], 'string'],
            [['qty'], 'number'],
            [['price_unit'], 'integer'],
        ];
    }
}
