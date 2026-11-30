<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\modules\leave\controllers;

use anginger\controllers\ResourceController;
use anginger\models\HrLeave;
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

    protected function listOrder(): array
    {
        return ['created_time' => SORT_DESC];
    }

    protected function modelClass(): string
    {
        return HrLeave::class;
    }

    protected function pkParam(): string
    {
        return 'uuid';
    }

    protected function requiredCreateFields(): array
    {
        return ['employee_uuid', 'leave_type'];
    }

    protected function requiredUpdateFields(): array
    {
        return ['uuid', 'employee_uuid', 'leave_type'];
    }

    protected function fillCreate(array $form): ActiveRecord
    {
        $m = new HrLeave();
        $m->uuid = self::uuidV7();
                $m->created_time = time();

        $this->fillUpdate($m, $form);
        return $m;
    }

    protected function fillUpdate(ActiveRecord $model, array $form): void
    {
        /** @var HrLeave $model */
                if (array_key_exists('employee_uuid', $form)) { $model->employee_uuid = is_scalar($form['employee_uuid']) ? (string)$form['employee_uuid'] : null; }
                if (array_key_exists('leave_type', $form)) { $model->leave_type = is_scalar($form['leave_type']) ? (string)$form['leave_type'] : null; }
                if (array_key_exists('start_time', $form)) { $model->start_time = intval($form['start_time']); }
                if (array_key_exists('end_time', $form)) { $model->end_time = intval($form['end_time']); }
                if (array_key_exists('days', $form)) { $model->days = (float)$form['days']; }
                if (array_key_exists('state', $form)) { $model->state = is_scalar($form['state']) ? (string)$form['state'] : null; }
                if (array_key_exists('reason', $form)) { $model->reason = is_scalar($form['reason']) ? (string)$form['reason'] : null; }
    }

    public function behaviors(): array
    {
        return array_merge(parent::behaviors(), [
            'verbs' => ['class' => VerbFilter::class, 'actions' => ['approve' => ['POST'], 'refuse' => ['POST']]],
        ]);
    }

    private function setState(string $uuid, string $state): Response
    {
        $m = \anginger\models\HrLeave::findOne(['uuid' => $uuid]);
        if ($m === null) { Yii::$app->response->setStatusCode(404); return $this->asJson(['message' => 'not found']); }
        if (!in_array($m->state, ['draft', 'confirm'], true)) { Yii::$app->response->setStatusCode(409); return $this->asJson(['message' => 'state locked']); }
        $m->state = $state;
        $m->save(false);
        return $this->asJson($m);
    }

    public function actionApprove(): Response
    {
        $f = Yii::$app->request->getBodyParams();
        return $this->setState((string)($f['uuid'] ?? ''), 'approved');
    }

    public function actionRefuse(): Response
    {
        $f = Yii::$app->request->getBodyParams();
        return $this->setState((string)($f['uuid'] ?? ''), 'refused');
    }

}
