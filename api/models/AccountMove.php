<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. Invoice / journal entry model. */
namespace anginger\models;

use yii\db\ActiveRecord;

/**
 * @property string $uuid
 * @property string $name
 * @property string $type
 * @property string $state
 * @property string $partner_uuid
 * @property string|null $sale_uuid
 * @property string|null $purchase_uuid
 * @property int $invoice_date
 * @property int $amount_untaxed
 * @property int $amount_tax
 * @property int $amount_total
 * @property string $payment_state
 * @property string $tw_invoice_number
 * @property string $tw_carrier
 * @property string $tw_tax_id
 * @property string $note
 * @property int $created_time
 */
class AccountMove extends ActiveRecord
{
    public static function tableName(): string { return 'account_moves'; }

    public const TYPES = ['out_invoice' => '客戶發票', 'out_refund' => '客戶折讓', 'in_invoice' => '供應商賬單', 'in_refund' => '供應商折讓'];
    public const STATES = ['draft' => '草稿', 'posted' => '已過帳', 'cancel' => '已作廢'];

    public function rules(): array
    {
        return [
            [['uuid', 'name', 'partner_uuid'], 'required'],
            [['uuid', 'partner_uuid', 'sale_uuid', 'purchase_uuid'], 'string', 'max' => 36],
            [['name'], 'string', 'max' => 32],
            [['type'], 'in', 'range' => array_keys(self::TYPES)],
            [['state'], 'in', 'range' => array_keys(self::STATES)],
            [['payment_state'], 'in', 'range' => ['not_paid', 'paid', 'cancel']],
            [['invoice_date', 'amount_untaxed', 'amount_tax', 'amount_total', 'created_time'], 'integer'],
            [['tw_invoice_number'], 'string', 'max' => 10],
            [['tw_carrier'], 'string', 'max' => 64],
            [['tw_tax_id'], 'string', 'max' => 20],
            [['note'], 'string'],
        ];
    }

    public function getLines()
    {
        return $this->hasMany(AccountMoveLine::class, ['move_uuid' => 'uuid']);
    }
}
