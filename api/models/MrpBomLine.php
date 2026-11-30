<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\models;

use yii\db\ActiveRecord;

/**
 * @property mixed $_id
 * @property mixed $bom_uuid
 * @property mixed $product_uuid
 * @property mixed $display_name
 * @property mixed $qty
 */
class MrpBomLine extends ActiveRecord
{
    public static function tableName(): string { return 'mrp_bom_lines'; }

    public function rules(): array
    {
        return [
            [['_id'], 'integer'],
            [['bom_uuid'], 'string'],
            [['product_uuid'], 'string'],
            [['display_name'], 'string'],
            [['qty'], 'number'],
        ];
    }
}
