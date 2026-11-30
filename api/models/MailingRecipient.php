<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\models;

use yii\db\ActiveRecord;

/**
 * @property mixed $_id
 * @property mixed $campaign_uuid
 * @property mixed $partner_uuid
 * @property mixed $email
 * @property mixed $state
 */
class MailingRecipient extends ActiveRecord
{
    public static function tableName(): string { return 'mailing_recipients'; }

    public function rules(): array
    {
        return [
            [['_id'], 'integer'],
            [['campaign_uuid'], 'string'],
            [['partner_uuid'], 'string'],
            [['email'], 'string'],
            [['state'], 'string'],
        ];
    }
}
