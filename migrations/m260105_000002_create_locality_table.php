<?php

use yii\db\Migration;

class m260105_000002_create_locality_table extends Migration
{
    public function safeUp(): void
    {
        $this->createTable('{{%locality}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string(50)->notNull()->unique(),
            'code' => $this->string(5)->notNull()->unique(),
            'created_at' => $this->dateTime()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->dateTime()->defaultExpression('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
        ]);

        $this->batchInsert('{{%locality}}', ['name', 'code'], [
            ['Минск', '17'],
            ['Гомель', '25'],
            ['Брест', '29'],
            ['Гродно', '33'],
            ['Могилев', '44'],
        ]);
    }

    public function safeDown(): void
    {
        $this->dropTable('{{%locality}}');
    }
}
