<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\models;

use yii\db\ActiveRecord;

/**
 * @property string $uuid
 * @property mixed $task_uuid
 * @property mixed $employee_uuid
 * @property mixed $display_name
 * @property mixed $hours
 * @property mixed $work_date
 * @property int $created_time
 */
class Timesheet extends ActiveRecord
{
    public static function tableName(): string { return 'timesheets'; }

    public function rules(): array
    {
        return [
            [['uuid'], 'required'],
            [['task_uuid'], 'required'],
            [['employee_uuid'], 'required'],
            [['hours'], 'required'],
            [['task_uuid'], 'string'],
            [['employee_uuid'], 'string'],
            [['display_name'], 'string'],
            [['hours'], 'number'],
            [['work_date'], 'integer'],
        ];
    }
}
