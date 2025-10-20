<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

class Author extends ActiveRecord
{
    /**
     * Модель Author хранит авторов, мы валидируем ФИО и
     * предоставляем связи с книгами, связующей таблицей и подписками.
     */
    public static function tableName()
    {
        return '{{%authors}}';
    }

    public function rules()
    {
        return [
            [['full_name'], 'required'],
            [['full_name'], 'string', 'max' => 255],
            [['full_name'], 'trim'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'full_name' => 'ФИО автора',
            'created_at' => 'Дата создания',
            'updated_at' => 'Дата обновления',
        ];
    }

    public function getBooks()
    {
        // Связь многие-ко-многим: книги автора через таблицу book_authors
        return $this->hasMany(Book::class, ['id' => 'book_id'])
            ->viaTable('{{%book_authors}}', ['author_id' => 'id']);
    }

    public function getBookAuthors()
    {
        return $this->hasMany(BookAuthor::class, ['author_id' => 'id']);
    }

    public function getSubscriptions()
    {
        // Подписки на автора (телефоны пользователей), фильтрация по активности на уровне использования
        return $this->hasMany(Subscription::class, ['author_id' => 'id']);
    }

    public function getBooksCount()
    {
        return $this->getBooks()->count();
    }

    public function getBooksCountByYear($year)
    {
        return $this->getBooks()->andWhere(['publication_year' => $year])->count();
    }
}
