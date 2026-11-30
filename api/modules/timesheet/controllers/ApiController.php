<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\modules\timesheet\controllers;

use anginger\controllers\ResourceController;
use anginger\models\Timesheet;
use yii\db\ActiveRecord;

class ApiController extends ResourceController
{
    public function beforeAction($action): bool
    {
        if (!parent::beforeAction($action)) {
            return false;
        }
        return $this->requireAdmin();
    }

    protected function modelClass(): string
    {
        return Timesheet::class;
    }

    protected function pkParam(): string
    {
        return 'uuid';
    }

    protected function requiredCreateFields(): array
    {
        return ['task_uuid', 'employee_uuid', 'hours'];
    }

    protected function requiredUpdateFields(): array
    {
        return ['uuid', 'task_uuid', 'employee_uuid', 'hours'];
    }

    protected function fillCreate(array $form): ActiveRecord
    {
        $m = new Timesheet();
        $m->uuid = self::uuidV7();
                $m->created_time = time();

        $this->fillUpdate($m, $form);
        return $m;
    }

    protected function fillUpdate(ActiveRecord $model, array $form): void
    {
        /** @var Timesheet $model */
                if (array_key_exists('task_uuid', $form)) { $model->task_uuid = is_scalar($form['task_uuid']) ? (string)$form['task_uuid'] : null; }
                if (array_key_exists('employee_uuid', $form)) { $model->employee_uuid = is_scalar($form['employee_uuid']) ? (string)$form['employee_uuid'] : null; }
                if (array_key_exists('display_name', $form)) { $model->display_name = is_scalar($form['display_name']) ? (string)$form['display_name'] : null; }
                if (array_key_exists('hours', $form)) { $model->hours = (float)$form['hours']; }
                if (array_key_exists('work_date', $form)) { $model->work_date = intval($form['work_date']); }
    }
}
