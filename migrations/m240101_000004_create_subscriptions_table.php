<?php

use yii\db\Migration;

class m240101_000004_create_subscriptions_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%subscriptions}}', [
            'id' => $this->primaryKey(),
            'author_id' => $this->integer()->notNull()->comment('ID автора'),
            'phone' => $this->string(20)->notNull()->comment('Номер телефона для SMS'),
            'is_active' => $this->boolean()->defaultValue(true)->comment('Активна ли подписка'),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
        ]);

        $this->addForeignKey(
            'fk_subscriptions_author_id',
            '{{%subscriptions}}',
            'author_id',
            '{{%authors}}',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->createIndex('idx_subscriptions_author_id', '{{%subscriptions}}', 'author_id');
        $this->createIndex('idx_subscriptions_phone', '{{%subscriptions}}', 'phone');
        $this->createIndex('idx_subscriptions_unique', '{{%subscriptions}}', ['author_id', 'phone'], true);
    }

    public function safeDown()
    {
        $this->dropTable('{{%subscriptions}}');
    }
}
