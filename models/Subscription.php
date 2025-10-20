<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

class Subscription extends ActiveRecord
{
    public static function tableName()
    {
        return '{{%subscriptions}}';
    }

    public function rules()
    {
        return [
            [['author_id', 'phone'], 'required'],
            [['author_id'], 'integer'],
            [['phone'], 'string', 'max' => 20],
            [['phone'], 'match', 'pattern' => '/^\+?[1-9]\d{1,14}$/', 'message' => 'Некорректный формат номера телефона'],
            [['is_active'], 'boolean'],
            [['author_id', 'phone'], 'unique', 'targetAttribute' => ['author_id', 'phone']],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'author_id' => 'Автор',
            'phone' => 'Номер телефона',
            'is_active' => 'Активна',
            'created_at' => 'Дата создания',
            'updated_at' => 'Дата обновления',
        ];
    }

    public function getAuthor()
    {
        return $this->hasOne(Author::class, ['id' => 'author_id']);
    }

    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            // Нормализуем номер телефона
            $this->phone = $this->normalizePhone($this->phone);
            return true;
        }
        return false;
    }

    public function normalizePhone($phone)
    {
        // Удаляем все символы кроме цифр и +
        $phone = preg_replace('/[^\d\+]/', '', $phone);
        
        // Если номер начинается с 8, заменяем на +7
        if (substr($phone, 0, 1) === '8') {
            $phone = '+7' . substr($phone, 1);
        }
        
        // Если номер начинается с 7, добавляем +
        if (substr($phone, 0, 1) === '7' && substr($phone, 0, 2) !== '+7') {
            $phone = '+' . $phone;
        }
        
        return $phone;
    }
}
