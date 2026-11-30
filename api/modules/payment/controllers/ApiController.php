<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\modules\payment\controllers;

use anginger\controllers\ResourceController;
use anginger\models\Payment;
use yii\db\ActiveRecord;
use yii\filters\VerbFilter;
use yii\web\Response;
use Yii;
use anginger\models\AccountMove;

class ApiController extends ResourceController
{
    public function beforeAction($action): bool
    {
        if (!parent::beforeAction($action)) {
            return false;
        }
        return $this->requireAdmin();
    }

    protected function listOrder(): array
    {
        return ['created_time' => SORT_DESC];
    }

    protected function modelClass(): string
    {
        return Payment::class;
    }

    protected function pkParam(): string
    {
        return 'uuid';
    }

    protected function requiredCreateFields(): array
    {
        return ['invoice_uuid', 'partner_uuid', 'amount'];
    }

    protected function requiredUpdateFields(): array
    {
        return ['uuid', 'invoice_uuid', 'partner_uuid', 'amount'];
    }

    protected function fillCreate(array $form): ActiveRecord
    {
        $m = new Payment();
        $m->uuid = self::uuidV7();
                $m->created_time = time();

        $this->fillUpdate($m, $form);
        return $m;
    }

    protected function fillUpdate(ActiveRecord $model, array $form): void
    {
        /** @var Payment $model */
                if (array_key_exists('invoice_uuid', $form)) { $model->invoice_uuid = is_scalar($form['invoice_uuid']) ? (string)$form['invoice_uuid'] : null; }
                if (array_key_exists('partner_uuid', $form)) { $model->partner_uuid = is_scalar($form['partner_uuid']) ? (string)$form['partner_uuid'] : null; }
                if (array_key_exists('amount', $form)) { $model->amount = intval($form['amount']); }
                if (array_key_exists('method', $form)) { $model->method = is_scalar($form['method']) ? (string)$form['method'] : null; }
                if (array_key_exists('state', $form)) { $model->state = is_scalar($form['state']) ? (string)$form['state'] : null; }
                if (array_key_exists('pay_date', $form)) { $model->pay_date = intval($form['pay_date']); }
                if (array_key_exists('note', $form)) { $model->note = is_scalar($form['note']) ? (string)$form['note'] : null; }
    }

    public function behaviors(): array
    {
        return array_merge(parent::behaviors(), [
            'verbs' => ['class' => VerbFilter::class, 'actions' => ['post' => ['POST']]],
        ]);
    }

    public function actionPost(): Response
    {
        $f = Yii::$app->request->getBodyParams();
        $p = \anginger\models\Payment::findOne(['uuid' => (string)($f['uuid'] ?? '')]);
        if ($p === null) { Yii::$app->response->setStatusCode(404); return $this->asJson(['message' => 'not found']); }
        if ($p->state !== 'draft') { Yii::$app->response->setStatusCode(409); return $this->asJson(['message' => 'already posted']); }
        $tx = Yii::$app->db->beginTransaction();
        try {
            $p->state = 'posted';
            $p->save(false);
            $inv = AccountMove::findOne(['uuid' => $p->invoice_uuid]);
            if ($inv !== null) {
                $paid = (int)Yii::$app->db->createCommand('SELECT COALESCE(SUM(amount),0) FROM {{payments}} WHERE invoice_uuid=:i AND state=:s')
                    ->bindValues([':i' => $inv->uuid, ':s' => 'posted'])->queryScalar();
                $inv->payment_state = $paid >= $inv->amount_total ? 'paid' : 'not_paid';
                $inv->save(false);
            }
            $tx->commit();
            return $this->asJson($p);
        } catch (\Throwable $e) {
            $tx->rollBack();
            Yii::$app->response->setStatusCode(500);
            return $this->asJson(['message' => 'post failed']);
        }
    }

}
