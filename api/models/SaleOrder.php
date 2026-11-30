<?php
/** Copyright 2026 Anginger Platform — Apache-2.0. Sale order model. */
namespace anginger\models;

use yii\db\ActiveRecord;

/**
 * @property string $uuid
 * @property string $name
 * @property string $partner_uuid
 * @property string $state
 * @property int $order_date
 * @property int $amount_untaxed
 * @property int $amount_tax
 * @property int $amount_total
 * @property string|null $picking_uuid
 * @property string|null $invoice_uuid
 * @property string $note
 * @property int $created_time
 */
class SaleOrder extends ActiveRecord
{
    public static function tableName(): string { return 'sale_orders'; }

    public const STATES = ['draft' => '報價單', 'sent' => '已寄送', 'sale' => '銷售訂單', 'done' => '完成', 'cancel' => '已取消'];

    public function rules(): array
    {
        return [
            [['uuid', 'name', 'partner_uuid'], 'required'],
            [['uuid', 'partner_uuid', 'picking_uuid', 'invoice_uuid'], 'string', 'max' => 36],
            [['name'], 'string', 'max' => 32],
            [['state'], 'in', 'range' => array_keys(self::STATES)],
            [['order_date', 'amount_untaxed', 'amount_tax', 'amount_total', 'created_time'], 'integer'],
            [['note'], 'string'],
        ];
    }

    public function getLines()
    {
        return $this->hasMany(SaleOrderLine::class, ['order_uuid' => 'uuid']);
    }
}
