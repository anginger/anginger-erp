<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\modules\lunch\controllers;

use anginger\controllers\ResourceController;
use anginger\models\LunchOrder;
use yii\db\ActiveRecord;
use anginger\models\User;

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
        return LunchOrder::class;
    }

    protected function pkParam(): string
    {
        return '_id';
    }

    protected function requiredCreateFields(): array
    {
        return ['product_uuid', 'qty', 'price'];
    }

    protected function requiredUpdateFields(): array
    {
        return ['_id', 'product_uuid', 'qty', 'price'];
    }

    protected function fillCreate(array $form): ActiveRecord
    {
        $m = new LunchOrder();
        $m->created_time = time();
        if (empty($form['display_name']) && !empty($form['product_uuid'])) {
            $prod = \anginger\models\Product::findOne(['uuid' => (string)$form['product_uuid']]);
            $m->display_name = $prod?->display_name ?? '午餐';
        }
        if (empty($form['user_uuid'])) {
            $identity = \Yii::$app->user->identity;
            $m->user_uuid = $identity instanceof \anginger\models\User ? $identity->uuid : '';
        }
        $this->fillUpdate($m, $form);
        return $m;
    }

    protected function fillUpdate(ActiveRecord $model, array $form): void
    {
        /** @var LunchOrder $model */
                if (array_key_exists('user_uuid', $form)) { $model->user_uuid = is_scalar($form['user_uuid']) ? (string)$form['user_uuid'] : null; }
                if (array_key_exists('product_uuid', $form)) { $model->product_uuid = is_scalar($form['product_uuid']) ? (string)$form['product_uuid'] : null; }
                if (array_key_exists('display_name', $form)) { $model->display_name = is_scalar($form['display_name']) ? (string)$form['display_name'] : null; }
                if (array_key_exists('qty', $form)) { $model->qty = (float)$form['qty']; }
                if (array_key_exists('price', $form)) { $model->price = intval($form['price']); }
                if (array_key_exists('order_date', $form)) { $model->order_date = intval($form['order_date']); }
    }
}
