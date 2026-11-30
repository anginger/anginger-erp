<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\modules\delivery\controllers;

use anginger\controllers\ResourceController;
use anginger\models\DeliveryCarrier;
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
        return DeliveryCarrier::class;
    }

    protected function pkParam(): string
    {
        return '_id';
    }

    protected function requiredCreateFields(): array
    {
        return ['display_name', 'price'];
    }

    protected function requiredUpdateFields(): array
    {
        return ['_id', 'display_name', 'price'];
    }

    protected function fillCreate(array $form): ActiveRecord
    {
        $m = new DeliveryCarrier();
        
        $this->fillUpdate($m, $form);
        return $m;
    }

    protected function fillUpdate(ActiveRecord $model, array $form): void
    {
        /** @var DeliveryCarrier $model */
                if (array_key_exists('display_name', $form)) { $model->display_name = is_scalar($form['display_name']) ? (string)$form['display_name'] : null; }
                if (array_key_exists('price', $form)) { $model->price = intval($form['price']); }
    }
}
