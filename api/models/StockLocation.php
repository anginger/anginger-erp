<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. Stock location model. */
namespace anginger\models;

use yii\db\ActiveRecord;

/** @property int $_id @property string $display_name @property string $type @property int $active */
class StockLocation extends ActiveRecord
{
    public static function tableName(): string { return 'stock_locations'; }
    public function rules(): array
    {
        return [
            [['display_name'], 'required'],
            [['display_name'], 'string', 'max' => 64],
            [['type'], 'in', 'range' => ['internal', 'customer', 'supplier', 'inventory']],
            [['active'], 'integer'],
        ];
    }
}
