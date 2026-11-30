<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\modules\project\controllers;

use anginger\controllers\ResourceController;
use anginger\models\ProjectTask;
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
        return ProjectTask::class;
    }

    protected function pkParam(): string
    {
        return 'uuid';
    }

    protected function requiredCreateFields(): array
    {
        return ['project_uuid', 'display_name'];
    }

    protected function requiredUpdateFields(): array
    {
        return ['uuid', 'project_uuid', 'display_name'];
    }

    protected function fillCreate(array $form): ActiveRecord
    {
        $m = new ProjectTask();
        $m->uuid = self::uuidV7();
                $m->created_time = time();

        $this->fillUpdate($m, $form);
        return $m;
    }

    protected function fillUpdate(ActiveRecord $model, array $form): void
    {
        /** @var ProjectTask $model */
                if (array_key_exists('project_uuid', $form)) { $model->project_uuid = is_scalar($form['project_uuid']) ? (string)$form['project_uuid'] : null; }
                if (array_key_exists('display_name', $form)) { $model->display_name = is_scalar($form['display_name']) ? (string)$form['display_name'] : null; }
                if (array_key_exists('stage', $form)) { $model->stage = is_scalar($form['stage']) ? (string)$form['stage'] : null; }
                if (array_key_exists('assignee_uuid', $form)) { $model->assignee_uuid = is_scalar($form['assignee_uuid']) ? (string)$form['assignee_uuid'] : null; }
                if (array_key_exists('priority', $form)) { $model->priority = is_scalar($form['priority']) ? (string)$form['priority'] : null; }
                if (array_key_exists('planned_hours', $form)) { $model->planned_hours = (float)$form['planned_hours']; }
                if (array_key_exists('effective_hours', $form)) { $model->effective_hours = (float)$form['effective_hours']; }
                if (array_key_exists('deadline', $form)) { $model->deadline = intval($form['deadline']); }
                if (array_key_exists('description', $form)) { $model->description = is_scalar($form['description']) ? (string)$form['description'] : null; }
    }
}
