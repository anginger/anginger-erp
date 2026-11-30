<?php
/**
 * Copyright 2026 Anginger Platform
 *
 * Licensed under the Apache License, Version 2.0 (the "License");
 * you may not use this file except in compliance with the License.
 * You may obtain a copy of the License at
 *
 *     http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 */

use yii\db\Migration;

/**
 * P0 transactional core schema:
 * partners, CRM leads, sale orders, purchase orders,
 * stock locations/pickings/moves, invoices (Taiwan e-invoice fields),
 * plus product extensions (default_code, category, uom, type).
 */
class m260301_000003_erp_p0_core extends Migration
{
    public function safeUp()
    {
        // --- Partners (customers & suppliers) ---
        $this->createTable('partners', [
            'uuid' => 'VARCHAR(36) NOT NULL PRIMARY KEY',
            'display_name' => $this->string(128)->notNull(),
            'is_company' => $this->boolean()->notNull()->defaultValue(1),
            'customer_rank' => $this->integer()->notNull()->defaultValue(0),
            'supplier_rank' => $this->integer()->notNull()->defaultValue(0),
            'vat' => $this->string(20)->notNull()->defaultValue(''),        // 台灣統一編號
            'email' => $this->string(320)->notNull()->defaultValue(''),
            'phone' => $this->string(50)->notNull()->defaultValue(''),
            'mobile' => $this->string(50)->notNull()->defaultValue(''),
            'website' => $this->string(255)->notNull()->defaultValue(''),
            'street' => $this->string(255)->notNull()->defaultValue(''),
            'city' => $this->string(64)->notNull()->defaultValue(''),
            'zip' => $this->string(20)->notNull()->defaultValue(''),
            'country' => $this->string(64)->notNull()->defaultValue('臺灣'),
            'tags' => $this->text()->notNull()->defaultValue(''),           // CSV of tag names
            'bank_account' => $this->string(64)->notNull()->defaultValue(''),
            'note' => $this->text()->notNull()->defaultValue(''),
            'active' => $this->boolean()->notNull()->defaultValue(1),
            'created_time' => $this->bigInteger()->unsigned()->notNull(),
        ]);
        $this->createIndex('idx_partners_name', 'partners', 'display_name');

        // --- Product extensions (categories & units of measure) ---
        $this->createTable('product_categories', [
            '_id' => $this->primaryKey(),
            'display_name' => $this->string(64)->notNull()->unique(),
        ]);
        $this->createTable('uoms', [
            '_id' => $this->primaryKey(),
            'name' => $this->string(32)->notNull()->unique(),
            'factor' => $this->decimal(12, 6)->notNull()->defaultValue(1),
        ]);
        $this->batchInsert('uoms', ['name', 'factor'], [
            ['個', 1], ['打', 12], ['箱', 24], ['公斤', 1], ['公升', 1], ['式', 1],
        ]);
        $this->batchInsert('product_categories', ['display_name'], [
            ['未分類'],
        ]);
        $this->addColumn('products', 'default_code', $this->string(64)->notNull()->defaultValue(''));
        $this->addColumn('products', 'category_id', $this->integer()->null());
        $this->addColumn('products', 'uom_id', $this->integer()->null());
        $this->addColumn('products', 'type', "VARCHAR(16) NOT NULL DEFAULT 'product'"); // product|service
        $this->addColumn('products', 'active', $this->boolean()->notNull()->defaultValue(1));
        $this->createIndex('idx_products_default_code', 'products', 'default_code');

        // --- CRM leads ---
        $this->createTable('crm_leads', [
            'uuid' => 'VARCHAR(36) NOT NULL PRIMARY KEY',
            'display_name' => $this->string(128)->notNull(),
            'partner_uuid' => $this->string(36)->null(),
            'stage' => "VARCHAR(16) NOT NULL DEFAULT 'new'",                 // new|qualified|proposition|won|lost
            'probability' => $this->integer()->notNull()->defaultValue(10),
            'expected_revenue' => $this->integer()->notNull()->defaultValue(0),
            'user_uuid' => $this->string(36)->null(),                          //負責人 (salesperson)
            'next_action' => $this->string(255)->notNull()->defaultValue(''),
            'description' => $this->text()->notNull()->defaultValue(''),
            'active' => $this->boolean()->notNull()->defaultValue(1),
            'created_time' => $this->bigInteger()->unsigned()->notNull(),
        ]);
        $this->createIndex('idx_crm_leads_stage', 'crm_leads', 'stage');

        // --- Sales orders & lines ---
        $this->createTable('sale_orders', [
            'uuid' => 'VARCHAR(36) NOT NULL PRIMARY KEY',
            'name' => $this->string(32)->notNull()->unique(),                 // SO001…
            'partner_uuid' => $this->string(36)->notNull(),
            'state' => "VARCHAR(16) NOT NULL DEFAULT 'draft'",                 // draft|sent|sale|done|cancel
            'order_date' => $this->bigInteger()->unsigned()->notNull(),
            'amount_untaxed' => $this->integer()->notNull()->defaultValue(0),
            'amount_tax' => $this->integer()->notNull()->defaultValue(0),
            'amount_total' => $this->integer()->notNull()->defaultValue(0),
            'picking_uuid' => $this->string(36)->null(),
            'invoice_uuid' => $this->string(36)->null(),
            'note' => $this->text()->notNull()->defaultValue(''),
            'created_time' => $this->bigInteger()->unsigned()->notNull(),
        ]);
        $this->createTable('sale_order_lines', [
            '_id' => $this->primaryKey(),
            'order_uuid' => $this->string(36)->notNull(),
            'product_uuid' => $this->string(36)->notNull(),
            'display_name' => $this->string(128)->notNull(),
            'qty' => $this->decimal(12, 4)->notNull()->defaultValue(1),
            'price_unit' => $this->integer()->notNull()->defaultValue(0),
            'tax_rate' => $this->integer()->notNull()->defaultValue(5),       // 台灣營業稅 5%
            'price_subtotal' => $this->integer()->notNull()->defaultValue(0), // 未稅
        ]);
        $this->createIndex('idx_sol_order', 'sale_order_lines', 'order_uuid');

        // --- Purchase orders & lines ---
        $this->createTable('purchase_orders', [
            'uuid' => 'VARCHAR(36) NOT NULL PRIMARY KEY',
            'name' => $this->string(32)->notNull()->unique(),                 // PO001…
            'partner_uuid' => $this->string(36)->notNull(),
            'state' => "VARCHAR(16) NOT NULL DEFAULT 'draft'",                 // draft|sent|purchase|done|cancel
            'order_date' => $this->bigInteger()->unsigned()->notNull(),
            'amount_untaxed' => $this->integer()->notNull()->defaultValue(0),
            'amount_tax' => $this->integer()->notNull()->defaultValue(0),
            'amount_total' => $this->integer()->notNull()->defaultValue(0),
            'picking_uuid' => $this->string(36)->null(),
            'note' => $this->text()->notNull()->defaultValue(''),
            'created_time' => $this->bigInteger()->unsigned()->notNull(),
        ]);
        $this->createTable('purchase_order_lines', [
            '_id' => $this->primaryKey(),
            'order_uuid' => $this->string(36)->notNull(),
            'product_uuid' => $this->string(36)->notNull(),
            'display_name' => $this->string(128)->notNull(),
            'qty' => $this->decimal(12, 4)->notNull()->defaultValue(1),
            'price_unit' => $this->integer()->notNull()->defaultValue(0),
            'tax_rate' => $this->integer()->notNull()->defaultValue(5),
            'price_subtotal' => $this->integer()->notNull()->defaultValue(0),
        ]);
        $this->createIndex('idx_pol_order', 'purchase_order_lines', 'order_uuid');

        // --- Stock locations, pickings & moves ---
        $this->createTable('stock_locations', [
            '_id' => $this->primaryKey(),
            'display_name' => $this->string(64)->notNull()->unique(),
            'type' => "VARCHAR(16) NOT NULL DEFAULT 'internal'",              // internal|customer|supplier|inventory
            'active' => $this->boolean()->notNull()->defaultValue(1),
        ]);
        $this->batchInsert('stock_locations', ['display_name', 'type'], [
            ['WH/Stock', 'internal'],
            ['客戶', 'customer'],
            ['供應商', 'supplier'],
            ['盤點調整', 'inventory'],
        ]);
        $this->createTable('stock_pickings', [
            'uuid' => 'VARCHAR(36) NOT NULL PRIMARY KEY',
            'name' => $this->string(32)->notNull()->unique(),                 // WH/IN/0001…
            'type' => "VARCHAR(16) NOT NULL DEFAULT 'internal'",              // incoming|outgoing|internal
            'state' => "VARCHAR(16) NOT NULL DEFAULT 'draft'",                 // draft|waiting|confirmed|assigned|done|cancel
            'partner_uuid' => $this->string(36)->null(),
            'sale_uuid' => $this->string(36)->null(),
            'purchase_uuid' => $this->string(36)->null(),
            'location_src_id' => $this->integer()->null(),
            'location_dest_id' => $this->integer()->null(),
            'scheduled_date' => $this->bigInteger()->unsigned()->notNull(),
            'created_time' => $this->bigInteger()->unsigned()->notNull(),
        ]);
        $this->createTable('stock_moves', [
            '_id' => $this->primaryKey(),
            'picking_uuid' => $this->string(36)->notNull(),
            'product_uuid' => $this->string(36)->notNull(),
            'display_name' => $this->string(128)->notNull(),
            'qty' => $this->decimal(12, 4)->notNull()->defaultValue(0),
            'qty_done' => $this->decimal(12, 4)->notNull()->defaultValue(0),
            'state' => "VARCHAR(16) NOT NULL DEFAULT 'draft'",
            'location_src_id' => $this->integer()->null(),
            'location_dest_id' => $this->integer()->null(),
        ]);
        $this->createIndex('idx_sm_picking', 'stock_moves', 'picking_uuid');

        // --- Accounting invoices & lines (Taiwan e-invoice fields) ---
        $this->createTable('account_moves', [
            'uuid' => 'VARCHAR(36) NOT NULL PRIMARY KEY',
            'name' => $this->string(32)->notNull()->unique(),                 // INV/2026/0001…
            'type' => "VARCHAR(16) NOT NULL DEFAULT 'out_invoice'",           // out_invoice|out_refund|in_invoice|in_refund
            'state' => "VARCHAR(16) NOT NULL DEFAULT 'draft'",                 // draft|posted|cancel
            'partner_uuid' => $this->string(36)->notNull(),
            'sale_uuid' => $this->string(36)->null(),
            'purchase_uuid' => $this->string(36)->null(),
            'invoice_date' => $this->bigInteger()->unsigned()->notNull(),
            'amount_untaxed' => $this->integer()->notNull()->defaultValue(0),
            'amount_tax' => $this->integer()->notNull()->defaultValue(0),
            'amount_total' => $this->integer()->notNull()->defaultValue(0),
            'payment_state' => "VARCHAR(16) NOT NULL DEFAULT 'not_paid'",      // not_paid|paid|cancel
            // 台灣電子發票欄位
            'tw_invoice_number' => $this->string(10)->notNull()->defaultValue(''),  // 字軌+8碼
            'tw_carrier' => $this->string(64)->notNull()->defaultValue(''),         //載具
            'tw_tax_id' => $this->string(20)->notNull()->defaultValue(''),           //統編
            'note' => $this->text()->notNull()->defaultValue(''),
            'created_time' => $this->bigInteger()->unsigned()->notNull(),
        ]);
        $this->createTable('account_move_lines', [
            '_id' => $this->primaryKey(),
            'move_uuid' => $this->string(36)->notNull(),
            'product_uuid' => $this->string(36)->null(),
            'display_name' => $this->string(128)->notNull(),
            'qty' => $this->decimal(12, 4)->notNull()->defaultValue(1),
            'price_unit' => $this->integer()->notNull()->defaultValue(0),
            'tax_rate' => $this->integer()->notNull()->defaultValue(5),
            'price_subtotal' => $this->integer()->notNull()->defaultValue(0),
        ]);
        $this->createIndex('idx_aml_move', 'account_move_lines', 'move_uuid');
    }

    public function safeDown()
    {
        foreach (['account_move_lines', 'account_moves', 'stock_moves', 'stock_pickings', 'stock_locations',
                  'purchase_order_lines', 'purchase_orders', 'sale_order_lines', 'sale_orders',
                  'crm_leads', 'uoms', 'product_categories', 'partners'] as $table) {
            $this->dropTable($table);
        }
        foreach (['default_code', 'category_id', 'uom_id', 'type', 'active'] as $col) {
            $this->dropColumn('products', $col);
        }
    }
}
