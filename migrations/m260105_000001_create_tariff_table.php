<?php

use yii\db\Migration;

class m260105_000001_create_tariff_table extends Migration
{
    public function safeUp(): void
    {
        $this->createTable('{{%tariff}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string(50)->notNull(),
            'description' => $this->text(),
            'created_at' => $this->dateTime()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->dateTime()->defaultExpression('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
        ]);

        $this->batchInsert('{{%tariff}}', ['name', 'description'], [
            ['Базовый', 'Тариф для небольшого потребления'],
            ['Стандарт', 'Оптимальный тариф для большинства клиентов'],
            ['Премиум', 'Расширенные возможности и приоритетное обслуживание'],
        ]);
    }

    public function safeDown(): void
    {
        $this->dropTable('{{%tariff}}');
    }
}
