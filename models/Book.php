<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\web\UploadedFile;
use yii\helpers\FileHelper;

class Book extends ActiveRecord
{
    public $coverFile;
    /**
     * Модель Book хранит книги, мы валидируем год, ISBN и описания,
     * а также управляем загрузкой/удалением обложек и уведомлениями подписчиков.
     */

    public static function tableName()
    {
        return '{{%books}}';
    }

    public function rules()
    {
        // Правила валидации: обязательные поля, диапазоны, нормализация и проверка ISBN
        return [
            [['title', 'publication_year'], 'required'],
            [['publication_year'], 'integer', 'min' => 1000, 'max' => date('Y') + 1],
            [['title'], 'string', 'max' => 255],
            [['description'], 'string'],
            [['isbn'], 'string', 'max' => 20],
            [['isbn'], 'filter', 'filter' => function ($value) {
                if ($value === null) return null;
                $value = strtoupper($value);
                return preg_replace('/[^0-9X]/', '', $value);
            }],
            [['isbn'], 'validateIsbn'],
            [['isbn'], 'unique'],
            [['cover_image'], 'string', 'max' => 255],
            [['coverFile'], 'file', 'skipOnEmpty' => true, 'extensions' => 'png, jpg, jpeg'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'title' => 'Название книги',
            'publication_year' => 'Год выпуска',
            'description' => 'Описание',
            'isbn' => 'ISBN',
            'cover_image' => 'Обложка',
            'coverFile' => 'Файл обложки',
            'created_at' => 'Дата создания',
            'updated_at' => 'Дата обновления',
        ];
    }

    public function getAuthors()
    {
        // Связь многие-ко-многим с авторами через таблицу book_authors
        return $this->hasMany(Author::class, ['id' => 'author_id'])
            ->viaTable('{{%book_authors}}', ['book_id' => 'id']);
    }

    public function getBookAuthors()
    {
        return $this->hasMany(BookAuthor::class, ['book_id' => 'id']);
    }

    public function upload()
    {
        // Загружаем файл обложки, создаём подпапки по году/месяцу,
        // сохраняем относительный путь в cover_image, не трогаем модель без файла
        if (!$this->validate()) {
            return false;
        }

        if ($this->coverFile) {
            $subDir = date('Y') . DIRECTORY_SEPARATOR . date('m');
            $basePath = Yii::getAlias('@webroot/uploads/covers');
            $targetDir = $basePath . DIRECTORY_SEPARATOR . $subDir;

            FileHelper::createDirectory($targetDir, 0775, true);

            $filename = 'book_' . $this->id . '_' . time() . '.' . $this->coverFile->extension;
            $fullPath = $targetDir . DIRECTORY_SEPARATOR . $filename;

            if ($this->coverFile->saveAs($fullPath)) {
                // store path relative to /uploads/covers
                $this->cover_image = str_replace(DIRECTORY_SEPARATOR, '/', $subDir . '/' . $filename);
                $this->save(false);
            }
        }

        return true;
    }

    public function getCoverUrl()
    {
        // Возвращаем ссылку на обложку, либо плейсхолдер при отсутствии файла
        if ($this->cover_image) {
            return '/uploads/covers/' . $this->cover_image;
        }
        return '/images/no-cover.jpg';
    }

    public function afterSave($insert, $changedAttributes)
    {
        // После создания новой книги уведомляем подписчиков всех её авторов
        parent::afterSave($insert, $changedAttributes);
        
        if ($insert) {
            // Отправляем уведомления подписчикам авторов этой книги
            $this->notifySubscribers();
        }
    }

    public function notifySubscribers()
    {
        // Проходим по авторам книги и их активным подпискам, отправляем SMS
        $authors = $this->authors;
        foreach ($authors as $author) {
            $subscriptions = $author->subscriptions;
            foreach ($subscriptions as $subscription) {
                if ($subscription->is_active) {
                    Yii::$app->smsService->sendNewBookNotification($subscription->phone, $this, $author);
                }
            }
        }
    }

    public function beforeDelete()
    {
        // Перед удалением книги пытаемся удалить файл обложки, если он существует
        if (!parent::beforeDelete()) {
            return false;
        }

        if ($this->cover_image) {
            $filePath = Yii::getAlias('@webroot/uploads/covers/') . $this->cover_image;
            if (is_file($filePath)) {
                @unlink($filePath);
            }
        }

        return true;
    }

    public function beforeValidate()
    {
        // Нормализуем isbn: убираем пробелы/дефисы, приводим X к верхнему регистру
        if ($this->isbn !== null) {
            $this->isbn = strtoupper(preg_replace('/[^0-9X]/', '', $this->isbn));
        }
        return parent::beforeValidate();
    }

    public function validateIsbn($attribute)
    {
        // Проверяем длину и контрольную сумму для ISBN-10/13
        $isbn = $this->$attribute;
        if ($isbn === null || $isbn === '') {
            return;
        }

        $len = strlen($isbn);
        if ($len === 10) {
            if (!$this->isValidIsbn10($isbn)) {
                $this->addError($attribute, 'Некорректный ISBN-10.');
            }
        } elseif ($len === 13) {
            if (!$this->isValidIsbn13($isbn)) {
                $this->addError($attribute, 'Некорректный ISBN-13.');
            }
        } else {
            $this->addError($attribute, 'ISBN должен быть длиной 10 или 13 символов.');
        }
    }

    protected function isValidIsbn10($isbn)
    {
        // Алгоритм ISBN-10: веса 10..1, X = 10, сумма кратна 11
        // ISBN-10: 9 digits + checksum (0-9 or X)
        if (!preg_match('/^[0-9]{9}[0-9X]$/', $isbn)) {
            return false;
        }
        $sum = 0;
        for ($i = 0; $i < 9; $i++) {
            $sum += ((int) $isbn[$i]) * (10 - $i);
        }
        $checkChar = $isbn[9];
        $check = ($checkChar === 'X') ? 10 : (int) $checkChar;
        $sum += $check;
        return $sum % 11 === 0;
    }

    protected function isValidIsbn13($isbn)
    {
        // Алгоритм ISBN-13: сумма чётных *3, нечётных *1, контрольная цифра по модулю 10
        if (!preg_match('/^[0-9]{13}$/', $isbn)) {
            return false;
        }
        $sum = 0;
        for ($i = 0; $i < 12; $i++) {
            $digit = (int) $isbn[$i];
            $sum += ($i % 2 === 0) ? $digit : $digit * 3;
        }
        $calcCheck = (10 - ($sum % 10)) % 10;
        return $calcCheck === (int) $isbn[12];
    }
}
