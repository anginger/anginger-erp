<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\models;

use yii\db\ActiveRecord;

/**
 * @property mixed $uuid
 * @property mixed $user_uuid
 * @property mixed $state
 * @property mixed $sale_uuid
 * @property mixed $created_time
 */
class ShopCart extends ActiveRecord
{
    public static function tableName(): string { return 'shop_carts'; }

    public function rules(): array
    {
        return [
            [['uuid'], 'string'],
            [['user_uuid'], 'string'],
            [['state'], 'string'],
            [['sale_uuid'], 'string'],
            [['created_time'], 'integer'],
        ];
    }
}
