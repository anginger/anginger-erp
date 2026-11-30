<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\modules\hr\controllers;

use anginger\controllers\ResourceController;
use anginger\models\HrEmployee;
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
        return HrEmployee::class;
    }

    protected function pkParam(): string
    {
        return 'uuid';
    }

    protected function requiredCreateFields(): array
    {
        return ['display_name'];
    }

    protected function requiredUpdateFields(): array
    {
        return ['uuid', 'display_name'];
    }

    protected function fillCreate(array $form): ActiveRecord
    {
        $m = new HrEmployee();
        $m->uuid = self::uuidV7();
                $m->created_time = time();

        $this->fillUpdate($m, $form);
        return $m;
    }

    protected function fillUpdate(ActiveRecord $model, array $form): void
    {
        /** @var HrEmployee $model */
                if (array_key_exists('display_name', $form)) { $model->display_name = is_scalar($form['display_name']) ? (string)$form['display_name'] : null; }
                if (array_key_exists('department', $form)) { $model->department = is_scalar($form['department']) ? (string)$form['department'] : null; }
                if (array_key_exists('job_title', $form)) { $model->job_title = is_scalar($form['job_title']) ? (string)$form['job_title'] : null; }
                if (array_key_exists('work_email', $form)) { $model->work_email = is_scalar($form['work_email']) ? (string)$form['work_email'] : null; }
                if (array_key_exists('work_phone', $form)) { $model->work_phone = is_scalar($form['work_phone']) ? (string)$form['work_phone'] : null; }
                if (array_key_exists('user_uuid', $form)) { $model->user_uuid = is_scalar($form['user_uuid']) ? (string)$form['user_uuid'] : null; }
                if (array_key_exists('note', $form)) { $model->note = is_scalar($form['note']) ? (string)$form['note'] : null; }
                if (array_key_exists('active', $form)) { $model->active = intval($form['active']); }
    }
}
