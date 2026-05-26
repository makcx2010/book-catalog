<?php

declare(strict_types=1);

namespace app\models;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
use yii\web\IdentityInterface;

class User extends ActiveRecord implements IdentityInterface
{
    public static function tableName(): string
    {
        return '{{%user}}';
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
            [['username', 'password_hash'], 'required'],
            ['username', 'trim'],
            ['username', 'unique'],
            ['username', 'string', 'max' => 64],
            ['password_hash', 'string', 'max' => 255],
            ['auth_key', 'string', 'max' => 64],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'username' => 'Логин',
        ];
    }

    public static function findIdentity($id): ?static
    {
        return static::findOne((int) $id);
    }

    public static function findIdentityByAccessToken($token, $type = null): ?static
    {
        return null;
    }

    public static function findByUsername(string $username): ?static
    {
        return static::find()->where(['username' => $username])->one();
    }

    public function getId(): int
    {
        return (int) $this->id;
    }

    public function getAuthKey(): ?string
    {
        return $this->auth_key;
    }

    public function validateAuthKey($authKey): bool
    {
        return hash_equals((string) $this->auth_key, (string) $authKey);
    }

    public function validatePassword(string $password): bool
    {
        return Yii::$app->security->validatePassword($password, $this->password_hash);
    }

    public function setPassword(string $password): void
    {
        $this->password_hash = Yii::$app->security->generatePasswordHash($password);
    }

    public function generateAuthKey(): void
    {
        $this->auth_key = Yii::$app->security->generateRandomString();
    }

    public function beforeValidate(): bool
    {
        if (empty($this->auth_key)) {
            $this->generateAuthKey();
        }

        return parent::beforeValidate();
    }
}
