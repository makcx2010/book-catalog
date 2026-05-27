<?php

declare(strict_types=1);

namespace app\models;

use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;

class Subscription extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%subscription}}';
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
            [['author_id', 'phone'], 'required'],
            ['author_id', 'integer'],
            ['author_id', 'exist', 'targetClass' => Author::class, 'targetAttribute' => 'id'],
            ['phone', 'trim'],
            ['phone', 'string', 'max' => 32],
            ['phone', 'match', 'pattern' => '/^\+?[0-9\s()-]{7,20}$/', 'message' => 'Введите корректный телефон.'],
            ['phone', 'unique', 'targetAttribute' => ['author_id' => 'author_id', 'phone' => 'phone'], 'message' => 'Этот телефон уже подписан на автора.'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'phone' => 'Телефон',
        ];
    }
}
