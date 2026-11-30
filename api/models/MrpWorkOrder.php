<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\models;

use yii\db\ActiveRecord;

/**
 * @property mixed $uuid
 * @property mixed $bom_uuid
 * @property mixed $product_uuid
 * @property mixed $display_name
 * @property mixed $qty
 * @property mixed $state
 * @property mixed $picking_uuid
 * @property mixed $created_time
 */
class MrpWorkOrder extends ActiveRecord
{
    public static function tableName(): string { return 'mrp_work_orders'; }

    public function rules(): array
    {
        return [
            [['uuid'], 'string'],
            [['bom_uuid'], 'string'],
            [['product_uuid'], 'string'],
            [['display_name'], 'string'],
            [['qty'], 'number'],
            [['state'], 'string'],
            [['picking_uuid'], 'string'],
            [['created_time'], 'integer'],
        ];
    }
}
