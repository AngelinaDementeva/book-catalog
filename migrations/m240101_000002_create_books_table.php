<?php

use yii\db\Migration;

class m240101_000002_create_books_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%books}}', [
            'id' => $this->primaryKey(),
            'title' => $this->string(255)->notNull()->comment('Название книги'),
            'publication_year' => $this->integer(4)->notNull()->comment('Год выпуска'),
            'description' => $this->text()->comment('Описание'),
            'isbn' => $this->string(20)->unique()->comment('ISBN'),
            'cover_image' => $this->string(255)->comment('Фото главной страницы'),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
        ]);

        $this->createIndex('idx_books_title', '{{%books}}', 'title');
        $this->createIndex('idx_books_publication_year', '{{%books}}', 'publication_year');
        $this->createIndex('idx_books_isbn', '{{%books}}', 'isbn');
    }

    public function safeDown()
    {
        $this->dropTable('{{%books}}');
    }
}
