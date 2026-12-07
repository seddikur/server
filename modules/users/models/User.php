<?php

declare(strict_types=1);

namespace app\modules\users\models;

use Yii;
use yii\base\NotSupportedException;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
use yii\web\IdentityInterface;

/**
 * Клиент сайта (таблица {{%user}}).
 *
 * @property int $id
 * @property string|null $first_name
 * @property string|null $last_name
 * @property string $password_hash
 * @property string|null $email
 * @property string|null $phone
 * @property string $auth_key
 * @property int $status
 * @property int $created_at
 * @property int $updated_at
 */
class User extends ActiveRecord implements IdentityInterface
{
    public const STATUS_DELETED  = 0;
    public const STATUS_INACTIVE = 9;
    public const STATUS_ACTIVE   = 10;
    public const STATUS_PENDING  = 11;

    /** @var string|null Виртуальное поле для формы создания */
    public $password;

    /** @var string|null Виртуальное поле логина */
    public $username;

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
            [['email', 'password', 'username'], 'required'],
            [['first_name', 'last_name', 'email', 'phone', 'auth_key'], 'string'],
            [['password'], 'string', 'min' => 6],
            [['password_hash', 'auth_key'], 'safe'],
            [['status', 'created_at', 'updated_at'], 'integer'],
            [['first_name', 'last_name', 'email', 'phone'], 'filter', 'filter' => 'trim'],
            [['email'], 'email'],
            [['status'], 'in', 'range' => [
                self::STATUS_DELETED,
                self::STATUS_INACTIVE,
                self::STATUS_ACTIVE,
                self::STATUS_PENDING,
            ]],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id'            => 'ID',
            'first_name'    => 'Имя',
            'last_name'     => 'Фамилия',
            'username'      => 'Логин',
            'email'         => 'Email',
            'phone'         => 'Телефон',
            'password'      => 'Пароль',
            'password_hash' => 'Пароль',
            'auth_key'      => 'Auth Key',
            'status'        => 'Статус',
            'created_at'    => 'Дата создания',
            'updated_at'    => 'Дата обновления',
        ];
    }

    public function scenarios(): array
    {
        return [
            'default' => [
                'first_name',
                'last_name',
                'username',
                'email',
                'password',
                'status',
                'created_at',
                'updated_at',
            ],
            'registration' => ['username', 'email', 'password', 'auth_key'],
        ];
    }

    // ---------------------------------------------------------------------
    // IdentityInterface
    // ---------------------------------------------------------------------

    public static function findIdentity($id): ?IdentityInterface
    {
        return static::findOne([
            'id'     => $id,
            'status' => [self::STATUS_ACTIVE, self::STATUS_PENDING],
        ]);
    }

    public static function findIdentityByAccessToken($token, $type = null): ?IdentityInterface
    {
        throw new NotSupportedException('"findIdentityByAccessToken" is not implemented.');
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getAuthKey(): ?string
    {
        return $this->auth_key;
    }

    public function validateAuthKey($authKey): bool
    {
        return $this->getAuthKey() === $authKey;
    }

    // ---------------------------------------------------------------------
    // Поиск
    // ---------------------------------------------------------------------

    public function getIdentity(): ?self
    {
        return static::findOne(['id' => $this->id]);
    }

    public function findByPhone(string $phone): ?self
    {
        return static::findOne(['phone' => $phone]);
    }

    public function findByEmail(string $email): ?self
    {
        return static::findOne(['email' => $email]);
    }

    // ---------------------------------------------------------------------
    // Хуки жизненного цикла
    // ---------------------------------------------------------------------

    public function beforeSave($insert): bool
    {
        if (!parent::beforeSave($insert)) {
            return false;
        }

        if ($insert) {
            $this->auth_key = Yii::$app->security->generateRandomString(32);
        }

        if (!empty($this->password)) {
            $this->password_hash = Yii::$app->security->generatePasswordHash($this->password);
        }

        return true;
    }

    public static function findByUsername(string $username): ?self
{
    return static::findOne(['username' => $username]);
}

/**
 * Проверяет, соответствует ли переданный пароль хэшу в password_hash.
 */
public function validatePassword(string $password): bool
{
    return Yii::$app->security->validatePassword($password, $this->password_hash);
}

/**
 * Устанавливает пароль (хэширует в password_hash).
 * Используется, если хотите задавать пароль через сеттер, а не через
 * beforeSave().
 */
public function setPassword(string $password): void
{
    $this->password_hash = Yii::$app->security->generatePasswordHash($password);
}

public function getFullName(): string
{
    $parts = array_filter([
        $this->first_name,
        $this->last_name,
    ], static fn($v) => $v !== null && $v !== '');

    return $parts ? implode(' ', $parts) : ($this->username ?? '');
}

    /**
     * «Мягкое» удаление: помечаем статус, но запись не удаляем физически.
     * Если нужен реальный DELETE — используйте delete() с кастомной логикой
     * или SoftDeleteBehavior. Стандартный beforeDelete() возвращать
     * изменённый статус не должен.
     */
    public function beforeDelete(): bool
    {
        if ($this->status === self::STATUS_DELETED) {
            return false;
        }

        $this->status = self::STATUS_DELETED;
        $this->save(false);

        return false; // не удаляем физически
    }
}