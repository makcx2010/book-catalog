<?php

declare(strict_types=1);

namespace app\models;

use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;

class Book extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%book}}';
    }

    public function behaviors(): array
    {
        return [
            TimestampBehavior::class,
        ];
    }

    public function rules(): array
    {
        return [
            [['title', 'year'], 'required'],
            [['title', 'isbn', 'cover'], 'trim'],
            [['description', 'isbn', 'cover'], 'default', 'value' => null],
            ['title', 'string', 'max' => 255],
            ['year', 'integer', 'min' => 0, 'max' => (int) date('Y') + 1],
            ['description', 'string'],
            ['isbn', 'string', 'max' => 32],
            ['isbn', 'unique'],
            ['cover', 'string', 'max' => 255],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'title' => 'Название',
            'year' => 'Год выпуска',
            'description' => 'Описание',
            'isbn' => 'ISBN',
            'cover' => 'Обложка',
            'created_at' => 'Создана',
            'updated_at' => 'Обновлена',
        ];
    }
}
