<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\models;

use yii\db\ActiveRecord;

/**
 * @property string $uuid
 * @property mixed $display_name
 * @property mixed $department
 * @property mixed $job_title
 * @property mixed $work_email
 * @property mixed $work_phone
 * @property mixed $user_uuid
 * @property mixed $note
 * @property mixed $active
 * @property int $created_time
 */
class HrEmployee extends ActiveRecord
{
    public static function tableName(): string { return 'hr_employees'; }

    public function rules(): array
    {
        return [
            [['uuid'], 'required'],
            [['display_name'], 'required'],
            [['display_name'], 'string'],
            [['department'], 'string'],
            [['job_title'], 'string'],
            [['work_email'], 'string'],
            [['work_phone'], 'string'],
            [['user_uuid'], 'string'],
            [['note'], 'string'],
            [['active'], 'boolean'],
        ];
    }
}
