<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\modules\marketing\controllers;

use anginger\controllers\ResourceController;
use anginger\models\MarketingCampaign;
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
        return MarketingCampaign::class;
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
        $m = new MarketingCampaign();
        $m->uuid = self::uuidV7();
                $m->created_time = time();

        $this->fillUpdate($m, $form);
        return $m;
    }

    protected function fillUpdate(ActiveRecord $model, array $form): void
    {
        /** @var MarketingCampaign $model */
                if (array_key_exists('display_name', $form)) { $model->display_name = is_scalar($form['display_name']) ? (string)$form['display_name'] : null; }
                if (array_key_exists('channel', $form)) { $model->channel = is_scalar($form['channel']) ? (string)$form['channel'] : null; }
                if (array_key_exists('budget', $form)) { $model->budget = intval($form['budget']); }
                if (array_key_exists('state', $form)) { $model->state = is_scalar($form['state']) ? (string)$form['state'] : null; }
                if (array_key_exists('description', $form)) { $model->description = is_scalar($form['description']) ? (string)$form['description'] : null; }
    }
}
