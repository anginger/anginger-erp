<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\models;

use yii\db\ActiveRecord;

/**
 * @property string $uuid
 * @property mixed $display_name
 * @property mixed $state
 * @property mixed $description
 * @property int $created_time
 */
class Survey extends ActiveRecord
{
    public static function tableName(): string { return 'surveys'; }

    public function rules(): array
    {
        return [
            [['uuid'], 'required'],
            [['display_name'], 'required'],
            [['display_name'], 'string'],
            [['state'], 'string'],
            [['description'], 'string'],
        ];
    }
}
