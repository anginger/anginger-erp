<?php
/**
 * Copyright 2026 Anginger Platform — Apache-2.0.
 * JSON API for business partners, mounted under /api/partner.
 */

namespace anginger\modules\partner\controllers;

use anginger\controllers\ResourceController;
use anginger\models\Partner;
use yii\db\ActiveRecord;
use Yii;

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
        return Partner::class;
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
        $partner = new Partner();
        $partner->uuid = self::uuidV7();
        $partner->created_time = time();
        $this->fillUpdate($partner, $form);
        return $partner;
    }

    protected function fillUpdate(ActiveRecord $model, array $form): void
    {
        /** @var Partner $model */
        $fields = ['display_name', 'is_company', 'customer_rank', 'supplier_rank', 'vat', 'email',
            'phone', 'mobile', 'website', 'street', 'city', 'zip', 'country', 'tags', 'bank_account', 'note', 'active'];
        foreach ($fields as $f) {
            if (array_key_exists($f, $form)) {
                $model->$f = is_scalar($form[$f]) ? (string)$form[$f] : $form[$f];
            }
        }
        if (array_key_exists('is_company', $form)) {
            $model->is_company = intval($form['is_company']);
        }
        if (array_key_exists('customer_rank', $form)) {
            $model->customer_rank = intval($form['customer_rank']);
        }
        if (array_key_exists('supplier_rank', $form)) {
            $model->supplier_rank = intval($form['supplier_rank']);
        }
        if (array_key_exists('active', $form)) {
            $model->active = intval($form['active']);
        }
    }
}
