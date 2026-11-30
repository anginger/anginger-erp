<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\models;

use yii\db\ActiveRecord;

/**
 * @property int $_id
 * @property mixed $display_name
 * @property mixed $description
 * @property int $created_time
 */
class DiscussChannel extends ActiveRecord
{
    public static function tableName(): string { return 'discuss_channels'; }

    public function rules(): array
    {
        return [
            [['display_name'], 'required'],
            [['display_name'], 'string'],
            [['description'], 'string'],
        ];
    }
}
