<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\models;

use yii\db\ActiveRecord;

/**
 * @property int $_id
 * @property mixed $user_uuid
 * @property mixed $product_uuid
 * @property mixed $display_name
 * @property mixed $qty
 * @property mixed $price
 * @property mixed $order_date
 * @property int $created_time
 */
class LunchOrder extends ActiveRecord
{
    public static function tableName(): string { return 'lunch_orders'; }

    public function rules(): array
    {
        return [
            [['product_uuid'], 'required'],
            [['qty'], 'required'],
            [['price'], 'required'],
            [['user_uuid'], 'string'],
            [['product_uuid'], 'string'],
            [['display_name'], 'string'],
            [['qty'], 'number'],
            [['price'], 'integer'],
            [['order_date'], 'integer'],
        ];
    }
}
