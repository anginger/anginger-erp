<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\models;

use yii\db\ActiveRecord;

/**
 * @property string $uuid
 * @property mixed $employee_uuid
 * @property mixed $display_name
 * @property mixed $amount
 * @property mixed $tax
 * @property mixed $expense_date
 * @property mixed $state
 * @property mixed $note
 * @property int $created_time
 */
class HrExpense extends ActiveRecord
{
    public static function tableName(): string { return 'hr_expenses'; }

    public function rules(): array
    {
        return [
            [['uuid'], 'required'],
            [['employee_uuid'], 'required'],
            [['display_name'], 'required'],
            [['amount'], 'required'],
            [['employee_uuid'], 'string'],
            [['display_name'], 'string'],
            [['amount'], 'integer'],
            [['tax'], 'integer'],
            [['expense_date'], 'integer'],
            [['state'], 'string'],
            [['note'], 'string'],
        ];
    }
}
