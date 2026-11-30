<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\models;

use yii\db\ActiveRecord;

/**
 * @property string $uuid
 * @property mixed $employee_uuid
 * @property mixed $leave_type
 * @property mixed $start_time
 * @property mixed $end_time
 * @property mixed $days
 * @property mixed $state
 * @property mixed $reason
 * @property int $created_time
 */
class HrLeave extends ActiveRecord
{
    public static function tableName(): string { return 'hr_leaves'; }

    public function rules(): array
    {
        return [
            [['uuid'], 'required'],
            [['employee_uuid'], 'required'],
            [['leave_type'], 'required'],
            [['employee_uuid'], 'string'],
            [['leave_type'], 'string'],
            [['start_time'], 'integer'],
            [['end_time'], 'integer'],
            [['days'], 'number'],
            [['state'], 'string'],
            [['reason'], 'string'],
        ];
    }
}
