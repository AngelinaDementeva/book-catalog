<?php

use yii\db\Migration;

class m240101_000005_create_users_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%users}}', [
            'id' => $this->primaryKey(),
            'username' => $this->string(255)->notNull()->unique()->comment('Имя пользователя'),
            'email' => $this->string(255)->notNull()->unique()->comment('Email'),
            'password_hash' => $this->string(255)->notNull()->comment('Хеш пароля'),
            'auth_key' => $this->string(32)->notNull()->comment('Ключ аутентификации'),
            'access_token' => $this->string(255)->comment('Токен доступа'),
            'status' => $this->smallInteger()->notNull()->defaultValue(10)->comment('Статус пользователя'),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
        ]);

        $this->createIndex('idx_users_username', '{{%users}}', 'username');
        $this->createIndex('idx_users_email', '{{%users}}', 'email');
        $this->createIndex('idx_users_status', '{{%users}}', 'status');
    }

    public function safeDown()
    {
        $this->dropTable('{{%users}}');
    }
}
