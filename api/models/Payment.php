<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\models;

use yii\db\ActiveRecord;

/**
 * @property string $uuid
 * @property mixed $invoice_uuid
 * @property mixed $partner_uuid
 * @property mixed $amount
 * @property mixed $method
 * @property mixed $state
 * @property mixed $pay_date
 * @property mixed $note
 * @property int $created_time
 */
class Payment extends ActiveRecord
{
    public static function tableName(): string { return 'payments'; }

    public function rules(): array
    {
        return [
            [['uuid'], 'required'],
            [['invoice_uuid'], 'required'],
            [['partner_uuid'], 'required'],
            [['amount'], 'required'],
            [['invoice_uuid'], 'string'],
            [['partner_uuid'], 'string'],
            [['amount'], 'integer'],
            [['method'], 'string'],
            [['state'], 'string'],
            [['pay_date'], 'integer'],
            [['note'], 'string'],
        ];
    }
}
