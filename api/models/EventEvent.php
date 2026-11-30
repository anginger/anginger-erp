<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\models;

use yii\db\ActiveRecord;

/**
 * @property string $uuid
 * @property mixed $display_name
 * @property mixed $date_begin
 * @property mixed $date_end
 * @property mixed $seats_max
 * @property mixed $location
 * @property mixed $state
 * @property mixed $description
 * @property int $created_time
 */
class EventEvent extends ActiveRecord
{
    public static function tableName(): string { return 'event_events'; }

    public function rules(): array
    {
        return [
            [['uuid'], 'required'],
            [['display_name'], 'required'],
            [['date_begin'], 'required'],
            [['date_end'], 'required'],
            [['display_name'], 'string'],
            [['date_begin'], 'integer'],
            [['date_end'], 'integer'],
            [['seats_max'], 'integer'],
            [['location'], 'string'],
            [['state'], 'string'],
            [['description'], 'string'],
        ];
    }
}
