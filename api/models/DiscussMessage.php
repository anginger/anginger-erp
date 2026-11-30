<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\models;

use yii\db\ActiveRecord;

/**
 * @property mixed $_id
 * @property mixed $channel_id
 * @property mixed $user_uuid
 * @property mixed $body
 * @property mixed $created_time
 */
class DiscussMessage extends ActiveRecord
{
    public static function tableName(): string { return 'discuss_messages'; }

    public function rules(): array
    {
        return [
            [['_id'], 'integer'],
            [['channel_id'], 'integer'],
            [['user_uuid'], 'string'],
            [['body'], 'string'],
            [['created_time'], 'integer'],
        ];
    }
}
