<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\models;

use yii\db\ActiveRecord;

/**
 * @property int $_id
 * @property mixed $display_name
 * @property mixed $department
 * @property mixed $seats
 * @property mixed $state
 * @property mixed $description
 * @property int $created_time
 */
class RecruitJob extends ActiveRecord
{
    public static function tableName(): string { return 'recruit_jobs'; }

    public function rules(): array
    {
        return [
            [['display_name'], 'required'],
            [['display_name'], 'string'],
            [['department'], 'string'],
            [['seats'], 'integer'],
            [['state'], 'string'],
            [['description'], 'string'],
        ];
    }
}
