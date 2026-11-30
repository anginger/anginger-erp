<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\models;

use yii\db\ActiveRecord;

/** @property int $_id @property string $display_name */
class ProductCategory extends ActiveRecord
{
    public static function tableName(): string { return 'product_categories'; }
    public function rules(): array
    {
        return [
            [['display_name'], 'required'],
            [['display_name'], 'string', 'max' => 64],
        ];
    }
}
