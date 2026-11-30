<?php
/**
 * Copyright 2026 Anginger Platform — Apache-2.0.
 * JSON API for invoices (Taiwan e-invoice fields), mounted under /api/account.
 *
 * Extra actions:
 *   POST /api/account/post   {uuid} -> post (過帳) a draft invoice
 *   POST /api/account/cancel {uuid}
 */

namespace anginger\modules\account\controllers;

use anginger\controllers\ResourceController;
use anginger\models\AccountMove;
use anginger\models\AccountMoveLine;
use yii\db\ActiveRecord;
use yii\filters\VerbFilter;
use yii\web\Response;
use Yii;

class ApiController extends ResourceController
{
    public function behaviors(): array
    {
        return array_merge(parent::behaviors(), [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'post' => ['POST'],
                    'cancel' => ['POST'],
                ],
            ],
        ]);
    }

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
        return AccountMove::class;
    }

    protected function pkParam(): string
    {
        return 'uuid';
    }

    protected function requiredCreateFields(): array
    {
        return ['partner_uuid'];
    }

    protected function requiredUpdateFields(): array
    {
        return ['uuid', 'partner_uuid'];
    }

    protected function fillCreate(array $form): ActiveRecord
    {
        $move = new AccountMove();
        $move->uuid = self::uuidV7();
        $move->type = 'out_invoice';
        $move->state = 'draft';
        $move->payment_state = 'not_paid';
        $move->invoice_date = time();
        $move->created_time = time();
        $move->name = $this->nextName('INV/' . date('Y') . '/');
        $this->fillUpdate($move, $form);
        return $move;
    }

    protected function fillUpdate(ActiveRecord $model, array $form): void
    {
        /** @var AccountMove $model */
        foreach (['type', 'partner_uuid', 'sale_uuid', 'purchase_uuid', 'tw_invoice_number', 'tw_carrier', 'tw_tax_id', 'note'] as $f) {
            if (array_key_exists($f, $form)) {
                $model->$f = is_scalar($form[$f]) ? (string)$form[$f] : null;
            }
        }
    }

    /** GET /api/account/all — invoices with lines. */
    public function actionAll(): Response
    {
        $out = [];
        foreach (AccountMove::find()->orderBy(['created_time' => SORT_DESC])->all() as $m) {
            $out[] = $this->serialize($m);
        }
        return $this->asJson($out);
    }

    /** POST /api/account/post {uuid} — post the invoice (過帳). */
    public function actionPost(): Response
    {
        $form = Yii::$app->request->getBodyParams();
        $uuid = $form['uuid'] ?? null;
        $move = is_scalar($uuid) ? AccountMove::findOne(['uuid' => (string)$uuid]) : null;
        if ($move === null) {
            Yii::$app->response->setStatusCode(404);
            return $this->asJson(['message' => 'not found']);
        }
        if ($move->state !== 'draft') {
            Yii::$app->response->setStatusCode(409);
            return $this->asJson(['message' => 'only draft invoices can be posted']);
        }
        $move->state = 'posted';
        $move->save(false);
        return $this->asJson($this->serialize($move));
    }

    /** POST /api/account/cancel {uuid} */
    public function actionCancel(): Response
    {
        $form = Yii::$app->request->getBodyParams();
        $uuid = $form['uuid'] ?? null;
        $move = is_scalar($uuid) ? AccountMove::findOne(['uuid' => (string)$uuid]) : null;
        if ($move === null) {
            Yii::$app->response->setStatusCode(404);
            return $this->asJson(['message' => 'not found']);
        }
        if ($move->state === 'posted') {
            Yii::$app->response->setStatusCode(409);
            return $this->asJson(['message' => 'posted invoices cannot be cancelled']);
        }
        $move->state = 'cancel';
        $move->payment_state = 'cancel';
        $move->save(false);
        return $this->asJson($this->serialize($move));
    }

    private function serialize(AccountMove $move): array
    {
        $lines = [];
        foreach (AccountMoveLine::find()->where(['move_uuid' => $move->uuid])->all() as $l) {
            $lines[] = $l->toArray();
        }
        return array_merge($move->toArray(), [
            'state_label' => AccountMove::STATES[$move->state] ?? $move->state,
            'type_label' => AccountMove::TYPES[$move->type] ?? $move->type,
            'lines' => $lines,
        ]);
    }

    private function nextName(string $prefix): string
    {
        $last = Yii::$app->db->createCommand(
            "SELECT name FROM {{account_moves}} WHERE name LIKE :p ORDER BY name DESC LIMIT 1"
        )->bindValue(':p', $prefix . '%')->queryScalar();
        $n = 1;
        if (is_string($last)) {
            $n = (int)substr($last, strlen($prefix)) + 1;
        }
        return $prefix . str_pad((string)$n, 4, '0', STR_PAD_LEFT);
    }
}
