<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\models;

use yii\db\ActiveRecord;

/**
 * @property mixed $_id
 * @property mixed $job_id
 * @property mixed $display_name
 * @property mixed $email
 * @property mixed $phone
 * @property mixed $partner_uuid
 * @property mixed $stage
 * @property mixed $resume_note
 * @property mixed $created_time
 */
class RecruitApplicant extends ActiveRecord
{
    public static function tableName(): string { return 'recruit_applicants'; }

    public function rules(): array
    {
        return [
            [['_id'], 'integer'],
            [['job_id'], 'integer'],
            [['display_name'], 'string'],
            [['email'], 'string'],
            [['phone'], 'string'],
            [['partner_uuid'], 'string'],
            [['stage'], 'string'],
            [['resume_note'], 'string'],
            [['created_time'], 'integer'],
        ];
    }
}
