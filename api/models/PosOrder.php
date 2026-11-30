<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. */
namespace anginger\models;

use yii\db\ActiveRecord;

/**
 * @property mixed $uuid
 * @property mixed $session_uuid
 * @property mixed $name
 * @property mixed $partner_uuid
 * @property mixed $state
 * @property mixed $amount_untaxed
 * @property mixed $amount_tax
 * @property mixed $amount_total
 * @property mixed $picking_uuid
 * @property mixed $invoice_uuid
 * @property mixed $created_time
 */
class PosOrder extends ActiveRecord
{
    public static function tableName(): string { return 'pos_orders'; }

    public function rules(): array
    {
        return [
            [['uuid'], 'string'],
            [['session_uuid'], 'string'],
            [['name'], 'string'],
            [['partner_uuid'], 'string'],
            [['state'], 'string'],
            [['amount_untaxed'], 'integer'],
            [['amount_tax'], 'integer'],
            [['amount_total'], 'integer'],
            [['picking_uuid'], 'string'],
            [['invoice_uuid'], 'string'],
            [['created_time'], 'integer'],
        ];
    }
}
