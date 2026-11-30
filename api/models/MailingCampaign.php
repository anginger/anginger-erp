<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\models;

use yii\db\ActiveRecord;

/**
 * @property mixed $uuid
 * @property mixed $display_name
 * @property mixed $subject
 * @property mixed $body
 * @property mixed $state
 * @property mixed $sent_count
 * @property mixed $created_time
 */
class MailingCampaign extends ActiveRecord
{
    public static function tableName(): string { return 'mailing_campaigns'; }

    public function rules(): array
    {
        return [
            [['uuid'], 'string'],
            [['display_name'], 'string'],
            [['subject'], 'string'],
            [['body'], 'string'],
            [['state'], 'string'],
            [['sent_count'], 'integer'],
            [['created_time'], 'integer'],
        ];
    }
}
