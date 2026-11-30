<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\modules\recruit\controllers;

use anginger\controllers\ResourceController;
use anginger\models\RecruitJob;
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
        return RecruitJob::class;
    }

    protected function pkParam(): string
    {
        return '_id';
    }

    protected function requiredCreateFields(): array
    {
        return ['display_name'];
    }

    protected function requiredUpdateFields(): array
    {
        return ['_id', 'display_name'];
    }

    protected function fillCreate(array $form): ActiveRecord
    {
        $m = new RecruitJob();
        
        $this->fillUpdate($m, $form);
        return $m;
    }

    protected function fillUpdate(ActiveRecord $model, array $form): void
    {
        /** @var RecruitJob $model */
                if (array_key_exists('display_name', $form)) { $model->display_name = is_scalar($form['display_name']) ? (string)$form['display_name'] : null; }
                if (array_key_exists('department', $form)) { $model->department = is_scalar($form['department']) ? (string)$form['department'] : null; }
                if (array_key_exists('seats', $form)) { $model->seats = intval($form['seats']); }
                if (array_key_exists('state', $form)) { $model->state = is_scalar($form['state']) ? (string)$form['state'] : null; }
                if (array_key_exists('description', $form)) { $model->description = is_scalar($form['description']) ? (string)$form['description'] : null; }
    }
}
