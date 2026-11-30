<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\models;

use yii\db\ActiveRecord;

/**
 * @property int $_id
 * @property mixed $display_name
 * @property mixed $price
 * @property int $created_time
 */
class DeliveryCarrier extends ActiveRecord
{
    public static function tableName(): string { return 'delivery_carriers'; }

    public function rules(): array
    {
        return [
            [['display_name'], 'required'],
            [['price'], 'required'],
            [['display_name'], 'string'],
            [['price'], 'integer'],
        ];
    }
}
