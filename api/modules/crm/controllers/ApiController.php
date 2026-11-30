<?php
/**
 * Copyright 2026 Anginger Platform — Apache-2.0.
 * JSON API for CRM leads, mounted under /api/crm.
 */

namespace anginger\modules\crm\controllers;

use anginger\controllers\ResourceController;
use anginger\models\CrmLead;
use yii\db\ActiveRecord;

class ApiController extends ResourceController
{
    public function beforeAction($action): bool
    {
        if (!parent::beforeAction($action)) {
            return false;
        }
        if (!$this->requireAdmin()) {
            return false;
        }
        return true;
    }

    protected function modelClass(): string
    {
        return CrmLead::class;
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
        $lead = new CrmLead();
        $lead->uuid = self::uuidV7();
        $lead->created_time = time();
        $lead->stage = 'new';
        $lead->probability = 10;
        $lead->expected_revenue = 0;
        $lead->active = 1;
        $this->fillUpdate($lead, $form);
        return $lead;
    }

    protected function fillUpdate(ActiveRecord $model, array $form): void
    {
        /** @var CrmLead $model */
        $str = ['display_name', 'partner_uuid', 'stage', 'user_uuid', 'next_action', 'description'];
        foreach ($str as $f) {
            if (array_key_exists($f, $form)) {
                $model->$f = is_scalar($form[$f]) ? (string)$form[$f] : null;
            }
        }
        foreach (['probability', 'expected_revenue', 'active'] as $f) {
            if (array_key_exists($f, $form)) {
                $model->$f = intval($form[$f]);
            }
        }
    }
}
