<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\models;

use yii\db\ActiveRecord;

/**
 * @property string $uuid
 * @property mixed $display_name
 * @property mixed $start_time
 * @property mixed $end_time
 * @property mixed $all_day
 * @property mixed $location
 * @property mixed $description
 * @property int $created_time
 */
class CalendarEvent extends ActiveRecord
{
    public static function tableName(): string { return 'calendar_events'; }

    public function rules(): array
    {
        return [
            [['uuid'], 'required'],
            [['display_name'], 'required'],
            [['start_time'], 'required'],
            [['end_time'], 'required'],
            [['display_name'], 'string'],
            [['start_time'], 'integer'],
            [['end_time'], 'integer'],
            [['all_day'], 'boolean'],
            [['location'], 'string'],
            [['description'], 'string'],
        ];
    }
}
