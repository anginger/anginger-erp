<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\modules\quality\controllers;

use anginger\controllers\ResourceController;
use anginger\models\QualityCheck;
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
        return QualityCheck::class;
    }

    protected function pkParam(): string
    {
        return 'uuid';
    }

    protected function requiredCreateFields(): array
    {
        return ['product_uuid', 'display_name'];
    }

    protected function requiredUpdateFields(): array
    {
        return ['uuid', 'product_uuid', 'display_name'];
    }

    protected function fillCreate(array $form): ActiveRecord
    {
        $m = new QualityCheck();
        $m->uuid = self::uuidV7();
                $m->created_time = time();

        $this->fillUpdate($m, $form);
        return $m;
    }

    protected function fillUpdate(ActiveRecord $model, array $form): void
    {
        /** @var QualityCheck $model */
                if (array_key_exists('picking_uuid', $form)) { $model->picking_uuid = is_scalar($form['picking_uuid']) ? (string)$form['picking_uuid'] : null; }
                if (array_key_exists('product_uuid', $form)) { $model->product_uuid = is_scalar($form['product_uuid']) ? (string)$form['product_uuid'] : null; }
                if (array_key_exists('display_name', $form)) { $model->display_name = is_scalar($form['display_name']) ? (string)$form['display_name'] : null; }
                if (array_key_exists('result', $form)) { $model->result = is_scalar($form['result']) ? (string)$form['result'] : null; }
                if (array_key_exists('note', $form)) { $model->note = is_scalar($form['note']) ? (string)$form['note'] : null; }
    }
}
