<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\modules\maintenance\controllers;

use anginger\controllers\ResourceController;
use anginger\models\MaintenanceRequest;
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
        return MaintenanceRequest::class;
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
        $m = new MaintenanceRequest();
        $m->uuid = self::uuidV7();
                $m->created_time = time();

        $this->fillUpdate($m, $form);
        return $m;
    }

    protected function fillUpdate(ActiveRecord $model, array $form): void
    {
        /** @var MaintenanceRequest $model */
                if (array_key_exists('display_name', $form)) { $model->display_name = is_scalar($form['display_name']) ? (string)$form['display_name'] : null; }
                if (array_key_exists('equipment', $form)) { $model->equipment = is_scalar($form['equipment']) ? (string)$form['equipment'] : null; }
                if (array_key_exists('partner_uuid', $form)) { $model->partner_uuid = is_scalar($form['partner_uuid']) ? (string)$form['partner_uuid'] : null; }
                if (array_key_exists('priority', $form)) { $model->priority = is_scalar($form['priority']) ? (string)$form['priority'] : null; }
                if (array_key_exists('assignee_uuid', $form)) { $model->assignee_uuid = is_scalar($form['assignee_uuid']) ? (string)$form['assignee_uuid'] : null; }
                if (array_key_exists('state', $form)) { $model->state = is_scalar($form['state']) ? (string)$form['state'] : null; }
                if (array_key_exists('description', $form)) { $model->description = is_scalar($form['description']) ? (string)$form['description'] : null; }
    }
}
