<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\modules\applicant\controllers;

use anginger\controllers\ResourceController;
use anginger\models\RecruitApplicant;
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
        return RecruitApplicant::class;
    }

    protected function pkParam(): string
    {
        return '_id';
    }

    protected function requiredCreateFields(): array
    {
        return ['job_id', 'display_name'];
    }

    protected function requiredUpdateFields(): array
    {
        return ['_id', 'job_id', 'display_name'];
    }

    protected function fillCreate(array $form): ActiveRecord
    {
        $m = new RecruitApplicant();
        $m->created_time = time();
        
        $this->fillUpdate($m, $form);
        return $m;
    }

    protected function fillUpdate(ActiveRecord $model, array $form): void
    {
        /** @var RecruitApplicant $model */
                if (array_key_exists('job_id', $form)) { $model->job_id = intval($form['job_id']); }
                if (array_key_exists('display_name', $form)) { $model->display_name = is_scalar($form['display_name']) ? (string)$form['display_name'] : null; }
                if (array_key_exists('email', $form)) { $model->email = is_scalar($form['email']) ? (string)$form['email'] : null; }
                if (array_key_exists('phone', $form)) { $model->phone = is_scalar($form['phone']) ? (string)$form['phone'] : null; }
                if (array_key_exists('partner_uuid', $form)) { $model->partner_uuid = is_scalar($form['partner_uuid']) ? (string)$form['partner_uuid'] : null; }
                if (array_key_exists('stage', $form)) { $model->stage = is_scalar($form['stage']) ? (string)$form['stage'] : null; }
                if (array_key_exists('resume_note', $form)) { $model->resume_note = is_scalar($form['resume_note']) ? (string)$form['resume_note'] : null; }
    }
}
