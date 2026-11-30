<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\models;

use yii\db\ActiveRecord;

/**
 * @property mixed $uuid
 * @property mixed $name
 * @property mixed $state
 * @property mixed $opened_time
 * @property mixed $closed_time
 * @property mixed $created_time
 */
class PosSession extends ActiveRecord
{
    public static function tableName(): string { return 'pos_sessions'; }

    public function rules(): array
    {
        return [
            [['uuid'], 'string'],
            [['name'], 'string'],
            [['state'], 'string'],
            [['opened_time'], 'integer'],
            [['closed_time'], 'integer'],
            [['created_time'], 'integer'],
        ];
    }
}
