<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. Unit of measure model. */
namespace anginger\models;

use yii\db\ActiveRecord;

/** @property int $_id @property string $name @property float $factor */
class Uom extends ActiveRecord
{
    public static function tableName(): string { return 'uoms'; }
    public function rules(): array
    {
        return [
            [['name'], 'required'],
            [['name'], 'string', 'max' => 32],
            [['factor'], 'number'],
        ];
    }
}
