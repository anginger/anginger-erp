<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\modules\expense\controllers;

use anginger\controllers\ResourceController;
use anginger\models\HrExpense;
use yii\db\ActiveRecord;
use yii\filters\VerbFilter;
use yii\web\Response;
use Yii;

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
        return HrExpense::class;
    }

    protected function pkParam(): string
    {
        return 'uuid';
    }

    protected function requiredCreateFields(): array
    {
        return ['employee_uuid', 'display_name', 'amount'];
    }

    protected function requiredUpdateFields(): array
    {
        return ['uuid', 'employee_uuid', 'display_name', 'amount'];
    }

    protected function fillCreate(array $form): ActiveRecord
    {
        $m = new HrExpense();
        $m->uuid = self::uuidV7();
                $m->created_time = time();

        $this->fillUpdate($m, $form);
        return $m;
    }

    protected function fillUpdate(ActiveRecord $model, array $form): void
    {
        /** @var HrExpense $model */
                if (array_key_exists('employee_uuid', $form)) { $model->employee_uuid = is_scalar($form['employee_uuid']) ? (string)$form['employee_uuid'] : null; }
                if (array_key_exists('display_name', $form)) { $model->display_name = is_scalar($form['display_name']) ? (string)$form['display_name'] : null; }
                if (array_key_exists('amount', $form)) { $model->amount = intval($form['amount']); }
                if (array_key_exists('tax', $form)) { $model->tax = intval($form['tax']); }
                if (array_key_exists('expense_date', $form)) { $model->expense_date = intval($form['expense_date']); }
                if (array_key_exists('state', $form)) { $model->state = is_scalar($form['state']) ? (string)$form['state'] : null; }
                if (array_key_exists('note', $form)) { $model->note = is_scalar($form['note']) ? (string)$form['note'] : null; }
    }

    public function behaviors(): array
    {
        return array_merge(parent::behaviors(), [
            'verbs' => ['class' => VerbFilter::class, 'actions' => ['submit' => ['POST'], 'approve' => ['POST'], 'refuse' => ['POST']]],
        ]);
    }

    private function setState(string $uuid, string $state): Response
    {
        $m = \anginger\models\HrExpense::findOne(['uuid' => $uuid]);
        if ($m === null) { Yii::$app->response->setStatusCode(404); return $this->asJson(['message' => 'not found']); }
        $allowed = ['draft' => ['submitted'], 'submitted' => ['approved', 'refused']];
        if (!in_array($state, $allowed[$m->state] ?? [], true)) { Yii::$app->response->setStatusCode(409); return $this->asJson(['message' => 'state locked']); }
        $m->state = $state;
        $m->save(false);
        return $this->asJson($m);
    }

    public function actionSubmit(): Response { $f = Yii::$app->request->getBodyParams(); return $this->setState((string)($f['uuid'] ?? ''), 'submitted'); }
    public function actionApprove(): Response { $f = Yii::$app->request->getBodyParams(); return $this->setState((string)($f['uuid'] ?? ''), 'approved'); }
    public function actionRefuse(): Response { $f = Yii::$app->request->getBodyParams(); return $this->setState((string)($f['uuid'] ?? ''), 'refused'); }

}
