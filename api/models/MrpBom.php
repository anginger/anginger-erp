<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\models;

use yii\db\ActiveRecord;

/**
 * @property mixed $uuid
 * @property mixed $display_name
 * @property mixed $product_uuid
 * @property mixed $qty
 * @property mixed $state
 * @property mixed $created_time
 */
class MrpBom extends ActiveRecord
{
    public static function tableName(): string { return 'mrp_boms'; }

    public function rules(): array
    {
        return [
            [['uuid'], 'string'],
            [['display_name'], 'string'],
            [['product_uuid'], 'string'],
            [['qty'], 'number'],
            [['state'], 'string'],
            [['created_time'], 'integer'],
        ];
    }
}
