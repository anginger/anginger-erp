<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\models;

use yii\db\ActiveRecord;

/**
 * @property string $uuid
 * @property mixed $picking_uuid
 * @property mixed $product_uuid
 * @property mixed $display_name
 * @property mixed $result
 * @property mixed $note
 * @property int $created_time
 */
class QualityCheck extends ActiveRecord
{
    public static function tableName(): string { return 'quality_checks'; }

    public function rules(): array
    {
        return [
            [['uuid'], 'required'],
            [['product_uuid'], 'required'],
            [['display_name'], 'required'],
            [['picking_uuid'], 'string'],
            [['product_uuid'], 'string'],
            [['display_name'], 'string'],
            [['result'], 'string'],
            [['note'], 'string'],
        ];
    }
}
