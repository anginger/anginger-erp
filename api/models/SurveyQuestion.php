<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\models;

use yii\db\ActiveRecord;

/**
 * @property mixed $_id
 * @property mixed $survey_uuid
 * @property mixed $display_name
 * @property mixed $q_type
 * @property mixed $options
 */
class SurveyQuestion extends ActiveRecord
{
    public static function tableName(): string { return 'survey_questions'; }

    public function rules(): array
    {
        return [
            [['_id'], 'integer'],
            [['survey_uuid'], 'string'],
            [['display_name'], 'string'],
            [['q_type'], 'string'],
            [['options'], 'string'],
        ];
    }
}
