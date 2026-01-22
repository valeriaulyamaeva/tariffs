<?php


use yii\db\Migration;

class m260105_000003_create_subscriber_table extends Migration
{
    public function safeUp(): void
    {
        $this->createTable('{{%subscriber}}', [
            'id' => $this->primaryKey(),
            'full_name' => $this->string(100)->notNull(),
            'contract_number' => $this->string(8)->notNull()->unique(),
            'phone' => $this->string(13)->notNull(),
            'address' => $this->string(100)->notNull(),
            'locality_id' => $this->integer()->notNull(),
            'tariff_id' => $this->integer()->notNull(),
            'is_blocked' => $this->boolean()->defaultValue(false),
            'created_at' => $this->dateTime()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->dateTime()->defaultExpression('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
        ]);

        $this->createIndex('idx-subscriber-is_blocked', '{{%subscriber}}', 'is_blocked');

        $this->addForeignKey(
            'fk-subscriber-locality_id',
            '{{%subscriber}}',
            'locality_id',
            '{{%locality}}',
            'id',
            'RESTRICT',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-subscriber-tariff_id',
            '{{%subscriber}}',
            'tariff_id',
            '{{%tariff}}',
            'id',
            'RESTRICT',
            'CASCADE'
        );
    }

    public function safeDown(): void
    {
        $this->dropForeignKey('fk-subscriber-tariff_id', '{{%subscriber}}');
        $this->dropForeignKey('fk-subscriber-locality_id', '{{%subscriber}}');
        $this->dropIndex('idx-subscriber-is_blocked', '{{%subscriber}}');
        $this->dropTable('{{%subscriber}}');
    }
}