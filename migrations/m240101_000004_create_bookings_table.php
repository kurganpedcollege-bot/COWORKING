<?php

use yii\db\Migration;

class m240101_000004_create_bookings_table extends Migration
{
    public function safeUp(): void
    {
        $this->createTable('{{%bookings}}', [
            'id' => $this->primaryKey(),
            'user_id' => $this->integer()->notNull(),
            'workspace_id' => $this->integer()->notNull(),
            'start_at' => $this->dateTime()->notNull(),
            'end_at' => $this->dateTime()->notNull(),
            'status' => $this->string(16)->notNull()->defaultValue('pending'),
            'total_price' => $this->decimal(10, 2)->notNull()->defaultValue(0),
            'notes' => $this->text()->null(),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ]);
        $this->addForeignKey('fk-bookings-user', '{{%bookings}}', 'user_id', '{{%users}}', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey('fk-bookings-workspace', '{{%bookings}}', 'workspace_id', '{{%workspaces}}', 'id', 'CASCADE', 'CASCADE');
        $this->createIndex('idx-bookings-workspace-time', '{{%bookings}}', ['workspace_id', 'start_at', 'end_at']);
        $this->createIndex('idx-bookings-status', '{{%bookings}}', 'status');
        $this->createIndex('idx-bookings-user', '{{%bookings}}', 'user_id');
    }

    public function safeDown(): void
    {
        $this->dropTable('{{%bookings}}');
    }
}
