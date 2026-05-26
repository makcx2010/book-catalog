<?php

declare(strict_types=1);

namespace app\models;

use yii\base\Model;

class RegistrationForm extends Model
{
    public string $username = '';
    public string $password = '';
    public string $passwordRepeat = '';

    public function rules(): array
    {
        return [
            [['username', 'password', 'passwordRepeat'], 'required'],
            ['username', 'trim'],
            ['username', 'string', 'max' => 64],
            ['username', 'unique', 'targetClass' => User::class],
            ['password', 'string', 'min' => 6],
            ['passwordRepeat', 'compare', 'compareAttribute' => 'password'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'username' => 'Логин',
            'password' => 'Пароль',
            'passwordRepeat' => 'Повторите пароль',
        ];
    }

    public function register(): ?User
    {
        if (!$this->validate()) {
            return null;
        }

        $user = new User(['username' => $this->username]);
        $user->setPassword($this->password);

        return $user->save() ? $user : null;
    }
}
