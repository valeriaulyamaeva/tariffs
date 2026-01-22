<?php

use yii\db\Migration;

class m260105_000004_create_tariff_change_history_table extends Migration
{
    public function safeUp(): void
    {
        $this->createTable('{{%tariff_change_history}}', [
            'id' => $this->primaryKey(),
            'subscriber_id' => $this->integer()->notNull(),
            'old_tariff_id' => $this->integer()->null(),
            'new_tariff_id' => $this->integer()->notNull(),
            'changed_at' => $this->dateTime()->defaultExpression('CURRENT_TIMESTAMP'),
        ]);

        $this->createIndex(
            'idx-history-subscriber_changed',
            '{{%tariff_change_history}}',
            ['subscriber_id', 'changed_at']
        );

        $this->addForeignKey(
            'fk-history-subscriber_id',
            '{{%tariff_change_history}}',
            'subscriber_id',
            '{{%subscriber}}',
            'id',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-history-old_tariff_id',
            '{{%tariff_change_history}}',
            'old_tariff_id',
            '{{%tariff}}',
            'id',
            'SET NULL'
        );

        $this->addForeignKey(
            'fk-history-new_tariff_id',
            '{{%tariff_change_history}}',
            'new_tariff_id',
            '{{%tariff}}',
            'id',
            'RESTRICT'
        );
    }
}