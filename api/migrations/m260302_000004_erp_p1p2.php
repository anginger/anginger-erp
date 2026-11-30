<?php
/** Copyright 2026 Anginger Platform — Apache-2.0.
 * ERP P1/P2 business modules schema:
 * HR/leave/expense, project+tasks+timesheet, discuss, calendar, event,
 * survey, lunch, maintenance, POS, MRP, payment, delivery, quality.
 */
use yii\db\Migration;

class m260302_000004_erp_p1p2 extends Migration
{
    public function safeUp()
    {
        $uuid = fn() => 'VARCHAR(36) NOT NULL PRIMARY KEY';
        $ts = fn() => $this->bigInteger()->unsigned()->notNull();

        // HR
        $this->createTable('hr_employees', [
            'uuid' => $uuid(), 'display_name' => $this->string(128)->notNull(),
            'department' => $this->string(64)->notNull()->defaultValue(''),
            'job_title' => $this->string(64)->notNull()->defaultValue(''),
            'work_email' => $this->string(320)->notNull()->defaultValue(''),
            'work_phone' => $this->string(50)->notNull()->defaultValue(''),
            'user_uuid' => $this->string(36)->null(),
            'note' => $this->text()->notNull()->defaultValue(''),
            'active' => $this->boolean()->notNull()->defaultValue(1),
            'created_time' => $ts(),
        ]);
        $this->createTable('hr_leaves', [
            'uuid' => $uuid(), 'employee_uuid' => $this->string(36)->notNull(),
            'leave_type' => $this->string(16)->notNull()->defaultValue('annual'),
            'start_time' => $ts(), 'end_time' => $ts(), 'days' => $this->decimal(6, 2)->notNull()->defaultValue(1),
            'state' => "VARCHAR(16) NOT NULL DEFAULT 'draft'", // draft|confirm|approved|refused|cancel
            'reason' => $this->text()->notNull()->defaultValue(''), 'created_time' => $ts(),
        ]);
        $this->createTable('hr_expenses', [
            'uuid' => $uuid(), 'employee_uuid' => $this->string(36)->notNull(),
            'display_name' => $this->string(128)->notNull(),
            'amount' => $this->integer()->notNull()->defaultValue(0),
            'tax' => $this->integer()->notNull()->defaultValue(0),
            'expense_date' => $ts(),
            'state' => "VARCHAR(16) NOT NULL DEFAULT 'draft'", // draft|submitted|approved|refused
            'note' => $this->text()->notNull()->defaultValue(''), 'created_time' => $ts(),
        ]);

        // Project / tasks / timesheet
        $this->createTable('project_projects', [
            'uuid' => $uuid(), 'display_name' => $this->string(128)->notNull(),
            'partner_uuid' => $this->string(36)->null(),
            'state' => "VARCHAR(16) NOT NULL DEFAULT 'open'", // open|done|cancel
            'deadline' => $this->bigInteger()->unsigned()->null(),
            'description' => $this->text()->notNull()->defaultValue(''), 'created_time' => $ts(),
        ]);
        $this->createTable('project_tasks', [
            'uuid' => $uuid(), 'project_uuid' => $this->string(36)->notNull(),
            'display_name' => $this->string(128)->notNull(),
            'stage' => "VARCHAR(16) NOT NULL DEFAULT 'todo'", // todo|doing|done|cancel
            'assignee_uuid' => $this->string(36)->null(),
            'priority' => "VARCHAR(8) NOT NULL DEFAULT 'normal'", // low|normal|high
            'planned_hours' => $this->decimal(8, 2)->notNull()->defaultValue(0),
            'effective_hours' => $this->decimal(8, 2)->notNull()->defaultValue(0),
            'deadline' => $this->bigInteger()->unsigned()->null(),
            'description' => $this->text()->notNull()->defaultValue(''), 'created_time' => $ts(),
        ]);
        $this->createIndex('idx_pt_project', 'project_tasks', 'project_uuid');
        $this->createTable('timesheets', [
            'uuid' => $uuid(), 'task_uuid' => $this->string(36)->notNull(),
            'employee_uuid' => $this->string(36)->notNull(),
            'display_name' => $this->string(128)->notNull(),
            'hours' => $this->decimal(8, 2)->notNull()->defaultValue(0),
            'work_date' => $ts(), 'created_time' => $ts(),
        ]);
        $this->createIndex('idx_ts_task', 'timesheets', 'task_uuid');

        // Discuss
        $this->createTable('discuss_channels', [
            '_id' => $this->primaryKey(), 'display_name' => $this->string(64)->notNull()->unique(),
            'description' => $this->text()->notNull()->defaultValue(''),
        ]);
        $this->createTable('discuss_messages', [
            '_id' => $this->primaryKey(), 'channel_id' => $this->integer()->notNull(),
            'user_uuid' => $this->string(36)->notNull(),
            'body' => $this->text()->notNull(), 'created_time' => $ts(),
        ]);
        $this->createIndex('idx_dm_channel', 'discuss_messages', 'channel_id');

        // Calendar
        $this->createTable('calendar_events', [
            'uuid' => $uuid(), 'display_name' => $this->string(128)->notNull(),
            'start_time' => $ts(), 'end_time' => $ts(),
            'all_day' => $this->boolean()->notNull()->defaultValue(0),
            'location' => $this->string(255)->notNull()->defaultValue(''),
            'description' => $this->text()->notNull()->defaultValue(''), 'created_time' => $ts(),
        ]);

        // Events
        $this->createTable('event_events', [
            'uuid' => $uuid(), 'display_name' => $this->string(128)->notNull(),
            'date_begin' => $ts(), 'date_end' => $ts(),
            'seats_max' => $this->integer()->notNull()->defaultValue(0),
            'seats_taken' => $this->integer()->notNull()->defaultValue(0),
            'location' => $this->string(255)->notNull()->defaultValue(''),
            'state' => "VARCHAR(16) NOT NULL DEFAULT 'draft'", // draft|confirm|done
            'description' => $this->text()->notNull()->defaultValue(''), 'created_time' => $ts(),
        ]);
        $this->createTable('event_registrations', [
            '_id' => $this->primaryKey(), 'event_uuid' => $this->string(36)->notNull(),
            'partner_uuid' => $this->string(36)->null(),
            'display_name' => $this->string(128)->notNull(),
            'email' => $this->string(320)->notNull()->defaultValue(''),
            'phone' => $this->string(50)->notNull()->defaultValue(''),
            'state' => "VARCHAR(16) NOT NULL DEFAULT 'draft'", // draft|confirm|cancel
            'created_time' => $ts(),
        ]);
        $this->createIndex('idx_er_event', 'event_registrations', 'event_uuid');

        // Survey
        $this->createTable('surveys', [
            'uuid' => $uuid(), 'display_name' => $this->string(128)->notNull(),
            'state' => "VARCHAR(16) NOT NULL DEFAULT 'draft'", // draft|open|closed
            'description' => $this->text()->notNull()->defaultValue(''), 'created_time' => $ts(),
        ]);
        $this->createTable('survey_questions', [
            '_id' => $this->primaryKey(), 'survey_uuid' => $this->string(36)->notNull(),
            'display_name' => $this->string(255)->notNull(),
            'q_type' => "VARCHAR(16) NOT NULL DEFAULT 'text'", // text|choice
            'options' => $this->text()->notNull()->defaultValue(''),
        ]);
        $this->createTable('survey_answers', [
            '_id' => $this->primaryKey(), 'survey_uuid' => $this->string(36)->notNull(),
            'partner_uuid' => $this->string(36)->null(),
            'answers' => $this->text()->notNull()->defaultValue(''), // JSON {qid: answer}
            'created_time' => $ts(),
        ]);

        // Lunch
        $this->createTable('lunch_orders', [
            '_id' => $this->primaryKey(), 'user_uuid' => $this->string(36)->notNull(),
            'product_uuid' => $this->string(36)->notNull(),
            'display_name' => $this->string(128)->notNull(),
            'qty' => $this->decimal(8, 2)->notNull()->defaultValue(1),
            'price' => $this->integer()->notNull()->defaultValue(0),
            'order_date' => $ts(), 'created_time' => $ts(),
        ]);

        // Maintenance
        $this->createTable('maintenance_requests', [
            'uuid' => $uuid(), 'display_name' => $this->string(128)->notNull(),
            'equipment' => $this->string(128)->notNull()->defaultValue(''),
            'partner_uuid' => $this->string(36)->null(),
            'priority' => "VARCHAR(8) NOT NULL DEFAULT 'normal'",
            'assignee_uuid' => $this->string(36)->null(),
            'state' => "VARCHAR(16) NOT NULL DEFAULT 'new'", // new|working|done|cancel
            'description' => $this->text()->notNull()->defaultValue(''), 'created_time' => $ts(),
        ]);

        // POS
        $this->createTable('pos_sessions', [
            'uuid' => $uuid(), 'name' => $this->string(32)->notNull()->unique(),
            'state' => "VARCHAR(16) NOT NULL DEFAULT 'opening'", // opening|open|closed
            'opened_time' => $ts(), 'closed_time' => $this->bigInteger()->unsigned()->null(),
            'created_time' => $ts(),
        ]);
        $this->createTable('pos_orders', [
            'uuid' => $uuid(), 'session_uuid' => $this->string(36)->notNull(),
            'name' => $this->string(32)->notNull()->unique(),
            'partner_uuid' => $this->string(36)->null(),
            'state' => "VARCHAR(16) NOT NULL DEFAULT 'draft'", // draft|paid|cancel
            'amount_untaxed' => $this->integer()->notNull()->defaultValue(0),
            'amount_tax' => $this->integer()->notNull()->defaultValue(0),
            'amount_total' => $this->integer()->notNull()->defaultValue(0),
            'picking_uuid' => $this->string(36)->null(),
            'invoice_uuid' => $this->string(36)->null(),
            'created_time' => $ts(),
        ]);
        $this->createTable('pos_order_lines', [
            '_id' => $this->primaryKey(), 'order_uuid' => $this->string(36)->notNull(),
            'product_uuid' => $this->string(36)->notNull(),
            'display_name' => $this->string(128)->notNull(),
            'qty' => $this->decimal(10, 4)->notNull()->defaultValue(1),
            'price_unit' => $this->integer()->notNull()->defaultValue(0),
            'price_subtotal' => $this->integer()->notNull()->defaultValue(0),
        ]);
        $this->createIndex('idx_posol_order', 'pos_order_lines', 'order_uuid');

        // MRP
        $this->createTable('mrp_boms', [
            'uuid' => $uuid(), 'display_name' => $this->string(128)->notNull(),
            'product_uuid' => $this->string(36)->notNull(),
            'qty' => $this->decimal(10, 4)->notNull()->defaultValue(1),
            'state' => "VARCHAR(16) NOT NULL DEFAULT 'draft'", // draft|active
            'created_time' => $ts(),
        ]);
        $this->createTable('mrp_bom_lines', [
            '_id' => $this->primaryKey(), 'bom_uuid' => $this->string(36)->notNull(),
            'product_uuid' => $this->string(36)->notNull(),
            'display_name' => $this->string(128)->notNull(),
            'qty' => $this->decimal(10, 4)->notNull()->defaultValue(1),
        ]);
        $this->createIndex('idx_mbl_bom', 'mrp_bom_lines', 'bom_uuid');
        $this->createTable('mrp_work_orders', [
            'uuid' => $uuid(), 'bom_uuid' => $this->string(36)->notNull(),
            'product_uuid' => $this->string(36)->notNull(),
            'display_name' => $this->string(128)->notNull(),
            'qty' => $this->decimal(10, 4)->notNull()->defaultValue(1),
            'state' => "VARCHAR(16) NOT NULL DEFAULT 'draft'", // draft|ready|done|cancel
            'picking_uuid' => $this->string(36)->null(),
            'created_time' => $ts(),
        ]);

        // Payment / delivery / quality
        $this->createTable('payments', [
            'uuid' => $uuid(), 'invoice_uuid' => $this->string(36)->notNull(),
            'partner_uuid' => $this->string(36)->notNull(),
            'amount' => $this->integer()->notNull()->defaultValue(0),
            'method' => "VARCHAR(16) NOT NULL DEFAULT 'cash'", // cash|bank|ecpay
            'state' => "VARCHAR(16) NOT NULL DEFAULT 'draft'", // draft|posted
            'pay_date' => $ts(), 'note' => $this->text()->notNull()->defaultValue(''),
            'created_time' => $ts(),
        ]);
        $this->createTable('delivery_carriers', [
            '_id' => $this->primaryKey(), 'display_name' => $this->string(64)->notNull()->unique(),
            'price' => $this->integer()->notNull()->defaultValue(0),
        ]);
        $this->batchInsert('delivery_carriers', ['display_name', 'price'], [
            ['宅配', 80], ['便利商店取貨', 60], ['自取', 0],
        ]);
        $this->addColumn('sale_orders', 'carrier_id', $this->integer()->null());
        $this->addColumn('sale_orders', 'shipping_cost', $this->integer()->notNull()->defaultValue(0));
        $this->createTable('quality_checks', [
            'uuid' => $uuid(), 'picking_uuid' => $this->string(36)->null(),
            'product_uuid' => $this->string(36)->notNull(),
            'display_name' => $this->string(128)->notNull(),
            'result' => "VARCHAR(8) NOT NULL DEFAULT 'pending'", // pending|pass|fail
            'note' => $this->text()->notNull()->defaultValue(''), 'created_time' => $ts(),
        ]);
    }

    public function safeDown()
    {
        foreach (['quality_checks', 'delivery_carriers', 'payments', 'mrp_work_orders', 'mrp_bom_lines',
                  'mrp_boms', 'pos_order_lines', 'pos_orders', 'pos_sessions', 'maintenance_requests',
                  'lunch_orders', 'survey_answers', 'survey_questions', 'surveys', 'event_registrations',
                  'event_events', 'calendar_events', 'discuss_messages', 'discuss_channels', 'timesheets',
                  'project_tasks', 'project_projects', 'hr_expenses', 'hr_leaves', 'hr_employees'] as $t) {
            $this->dropTable($t);
        }
        $this->dropColumn('sale_orders', 'carrier_id');
        $this->dropColumn('sale_orders', 'shipping_cost');
    }
}
