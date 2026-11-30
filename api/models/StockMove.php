<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. Stock move model. */
namespace anginger\models;

use yii\db\ActiveRecord;

/**
 * @property int $_id
 * @property string $picking_uuid
 * @property string $product_uuid
 * @property string $display_name
 * @property float $qty
 * @property float $qty_done
 * @property string $state
 * @property int|null $location_src_id
 * @property int|null $location_dest_id
 */
class StockMove extends ActiveRecord
{
    public static function tableName(): string { return 'stock_moves'; }

    public function rules(): array
    {
        return [
            [['picking_uuid', 'product_uuid', 'display_name', 'qty'], 'required'],
            [['picking_uuid', 'product_uuid'], 'string', 'max' => 36],
            [['display_name'], 'string', 'max' => 128],
            [['qty', 'qty_done'], 'number'],
            [['state'], 'string', 'max' => 16],
            [['location_src_id', 'location_dest_id'], 'integer'],
        ];
    }
}
