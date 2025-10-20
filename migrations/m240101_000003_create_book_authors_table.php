<?php

use yii\db\Migration;

class m240101_000003_create_book_authors_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%book_authors}}', [
            'id' => $this->primaryKey(),
            'book_id' => $this->integer()->notNull()->comment('ID книги'),
            'author_id' => $this->integer()->notNull()->comment('ID автора'),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
        ]);

        $this->addForeignKey(
            'fk_book_authors_book_id',
            '{{%book_authors}}',
            'book_id',
            '{{%books}}',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk_book_authors_author_id',
            '{{%book_authors}}',
            'author_id',
            '{{%authors}}',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->createIndex('idx_book_authors_book_id', '{{%book_authors}}', 'book_id');
        $this->createIndex('idx_book_authors_author_id', '{{%book_authors}}', 'author_id');
        $this->createIndex('idx_book_authors_unique', '{{%book_authors}}', ['book_id', 'author_id'], true);
    }

    public function safeDown()
    {
        $this->dropTable('{{%book_authors}}');
    }
}
