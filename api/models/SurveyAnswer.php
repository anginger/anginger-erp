<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\models;

use yii\db\ActiveRecord;

/**
 * @property mixed $_id
 * @property mixed $survey_uuid
 * @property mixed $partner_uuid
 * @property mixed $answers
 * @property mixed $created_time
 */
class SurveyAnswer extends ActiveRecord
{
    public static function tableName(): string { return 'survey_answers'; }

    public function rules(): array
    {
        return [
            [['_id'], 'integer'],
            [['survey_uuid'], 'string'],
            [['partner_uuid'], 'string'],
            [['answers'], 'string'],
            [['created_time'], 'integer'],
        ];
    }
}
