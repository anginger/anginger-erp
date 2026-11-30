<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\modules\event\controllers;

use anginger\controllers\ResourceController;
use anginger\models\EventEvent;
use yii\db\ActiveRecord;
use yii\filters\VerbFilter;
use yii\web\Response;
use Yii;
use anginger\models\EventRegistration;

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
        return EventEvent::class;
    }

    protected function pkParam(): string
    {
        return 'uuid';
    }

    protected function requiredCreateFields(): array
    {
        return ['display_name', 'date_begin', 'date_end'];
    }

    protected function requiredUpdateFields(): array
    {
        return ['uuid', 'display_name', 'date_begin', 'date_end'];
    }

    protected function fillCreate(array $form): ActiveRecord
    {
        $m = new EventEvent();
        $m->uuid = self::uuidV7();
                $m->created_time = time();

        $this->fillUpdate($m, $form);
        return $m;
    }

    protected function fillUpdate(ActiveRecord $model, array $form): void
    {
        /** @var EventEvent $model */
                if (array_key_exists('display_name', $form)) { $model->display_name = is_scalar($form['display_name']) ? (string)$form['display_name'] : null; }
                if (array_key_exists('date_begin', $form)) { $model->date_begin = intval($form['date_begin']); }
                if (array_key_exists('date_end', $form)) { $model->date_end = intval($form['date_end']); }
                if (array_key_exists('seats_max', $form)) { $model->seats_max = intval($form['seats_max']); }
                if (array_key_exists('location', $form)) { $model->location = is_scalar($form['location']) ? (string)$form['location'] : null; }
                if (array_key_exists('state', $form)) { $model->state = is_scalar($form['state']) ? (string)$form['state'] : null; }
                if (array_key_exists('description', $form)) { $model->description = is_scalar($form['description']) ? (string)$form['description'] : null; }
    }

    public function behaviors(): array
    {
        return array_merge(parent::behaviors(), [
            'verbs' => ['class' => VerbFilter::class, 'actions' => ['register' => ['POST'], 'registrations' => ['GET']]],
        ]);
    }

    public function actionRegister(): Response
    {
        $f = Yii::$app->request->getBodyParams();
        $ev = \anginger\models\EventEvent::findOne(['uuid' => (string)($f['event_uuid'] ?? '')]);
        if ($ev === null) { Yii::$app->response->setStatusCode(404); return $this->asJson(['message' => 'not found']); }
        if ($ev->seats_max > 0 && $ev->seats_taken >= $ev->seats_max) { Yii::$app->response->setStatusCode(409); return $this->asJson(['message' => 'seats full']); }
        $tx = Yii::$app->db->beginTransaction();
        try {
            $r = new EventRegistration();
            $r->event_uuid = $ev->uuid;
            $r->partner_uuid = !empty($f['partner_uuid']) ? (string)$f['partner_uuid'] : null;
            $r->display_name = (string)($f['display_name'] ?? '');
            $r->email = (string)($f['email'] ?? '');
            $r->phone = (string)($f['phone'] ?? '');
            $r->state = 'confirm';
            $r->created_time = time();
            $r->save(false);
            $ev->seats_taken = $ev->seats_taken + 1;
            $ev->save(false);
            $tx->commit();
            Yii::$app->response->setStatusCode(201);
            return $this->asJson($r);
        } catch (\Throwable $e) {
            $tx->rollBack();
            Yii::$app->response->setStatusCode(500);
            return $this->asJson(['message' => 'register failed']);
        }
    }

    public function actionRegistrations(): Response
    {
        $ev = (string)Yii::$app->request->getQueryParam('event_uuid', '');
        return $this->asJson(EventRegistration::find()->where(['event_uuid' => $ev])->all());
    }

}
