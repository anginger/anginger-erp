<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\modules\survey\controllers;

use anginger\controllers\ResourceController;
use anginger\models\Survey;
use yii\db\ActiveRecord;
use yii\filters\VerbFilter;
use yii\web\Response;
use Yii;
use anginger\models\SurveyQuestion;
use anginger\models\SurveyAnswer;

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
        return Survey::class;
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
        $m = new Survey();
        $m->uuid = self::uuidV7();
                $m->created_time = time();

        $this->fillUpdate($m, $form);
        return $m;
    }

    protected function fillUpdate(ActiveRecord $model, array $form): void
    {
        /** @var Survey $model */
                if (array_key_exists('display_name', $form)) { $model->display_name = is_scalar($form['display_name']) ? (string)$form['display_name'] : null; }
                if (array_key_exists('state', $form)) { $model->state = is_scalar($form['state']) ? (string)$form['state'] : null; }
                if (array_key_exists('description', $form)) { $model->description = is_scalar($form['description']) ? (string)$form['description'] : null; }
    }

    public function behaviors(): array
    {
        return array_merge(parent::behaviors(), [
            'verbs' => ['class' => VerbFilter::class, 'actions' => ['questions' => ['GET', 'POST'], 'answer' => ['POST'], 'answers' => ['GET']]],
        ]);
    }

    public function actionQuestions(): Response
    {
        $r = Yii::$app->request;
        if ($r->method === 'GET') {
            $sid = (string)$r->getQueryParam('survey_uuid', '');
            return $this->asJson(SurveyQuestion::find()->where(['survey_uuid' => $sid])->all());
        }
        $f = $r->getBodyParams();
        $q = new SurveyQuestion();
        $q->survey_uuid = (string)($f['survey_uuid'] ?? '');
        $q->display_name = (string)($f['display_name'] ?? '');
        $q->q_type = (string)($f['q_type'] ?? 'text');
        $q->options = (string)($f['options'] ?? '');
        if (!$q->save()) { Yii::$app->response->setStatusCode(400); return $this->asJson(['message' => 'validation failed']); }
        Yii::$app->response->setStatusCode(201);
        return $this->asJson($q);
    }

    public function actionAnswer(): Response
    {
        $f = Yii::$app->request->getBodyParams();
        $a = new SurveyAnswer();
        $a->survey_uuid = (string)($f['survey_uuid'] ?? '');
        $a->partner_uuid = !empty($f['partner_uuid']) ? (string)$f['partner_uuid'] : null;
        $a->answers = json_encode($f['answers'] ?? []);
        $a->created_time = time();
        if (!$a->save()) { Yii::$app->response->setStatusCode(400); return $this->asJson(['message' => 'validation failed']); }
        Yii::$app->response->setStatusCode(201);
        return $this->asJson($a);
    }

    public function actionAnswers(): Response
    {
        $sid = (string)Yii::$app->request->getQueryParam('survey_uuid', '');
        return $this->asJson(SurveyAnswer::find()->where(['survey_uuid' => $sid])->all());
    }

}
