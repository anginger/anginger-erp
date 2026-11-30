<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\models;

use yii\db\ActiveRecord;

/**
 * @property mixed $uuid
 * @property mixed $display_name
 * @property mixed $channel
 * @property mixed $budget
 * @property mixed $state
 * @property mixed $description
 * @property mixed $created_time
 */
class MarketingCampaign extends ActiveRecord
{
    public static function tableName(): string { return 'marketing_campaigns'; }

    public function rules(): array
    {
        return [
            [['uuid'], 'string'],
            [['display_name'], 'string'],
            [['channel'], 'string'],
            [['budget'], 'integer'],
            [['state'], 'string'],
            [['description'], 'string'],
            [['created_time'], 'integer'],
        ];
    }
}
