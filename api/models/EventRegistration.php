<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\models;

use yii\db\ActiveRecord;

/**
 * @property mixed $event_uuid
 * @property mixed $partner_uuid
 * @property mixed $_id
 * @property mixed $display_name
 * @property mixed $email
 * @property mixed $phone
 * @property mixed $state
 * @property mixed $created_time
 */
class EventRegistration extends ActiveRecord
{
    public static function tableName(): string { return 'event_registrations'; }

    public function rules(): array
    {
        return [
            [['event_uuid'], 'string'],
            [['partner_uuid'], 'string'],
            [['_id'], 'integer'],
            [['display_name'], 'string'],
            [['email'], 'string'],
            [['phone'], 'string'],
            [['state'], 'string'],
            [['created_time'], 'integer'],
        ];
    }
}
