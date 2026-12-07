<?php

declare(strict_types=1);

namespace app\modules\users\models;

use Yii;
use yii\base\Model;
use yii\base\Security;

/**
 * Форма входа на сайт (логин — email или логин).
 *
 * @property User|null $user
 */
class LoginForm extends Model
{
    public string $username = '';

    public string $password = '';

    public bool $rememberMe = false;

    private ?User $_user = null;

    public function __construct(
        private readonly Security $security,
        $config = [],
    ) {
        parent::__construct($config);
    }

    public function rules(): array
    {
        return [
            [['username', 'password'], 'required'],
            [['username'], 'string', 'max' => 32],
            [['password'], 'string', 'min' => 6],
            [['rememberMe'], 'boolean'],
            ['password', 'validatePassword'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'username' => 'Логин',
            'password' => 'Пароль',
            'rememberMe' => 'Запомнить меня',
        ];
    }

    public function validatePassword(string $attribute): void
    {
        $user = $this->getUser();

        if ($user === null || !$user->validatePassword($this->password)) {
            $this->addError($attribute, 'Incorrect username or password.');
        }
    }
    public function login(): bool
    {
        if (!$this->validate()) {
            return false;
        }

        return Yii::$app->user->login($this->getUser(), $this->rememberMe ? 3600 * 24 * 30 : 0);
    }

    public function getUser(): ?User
    {
        if ($this->_user === null) {
            $this->_user = User::findByUsername($this->username);
        }

        return $this->_user;
    }

}




