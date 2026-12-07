<?php

use yii\db\Expression;
use yii\db\Migration;

/**
 * Создаёт тестового пользователя для входа (логин: omega, пароль: secret).
 */
class m250509_000004_create_test_user extends Migration
{
    private const TABLE_NAME = '{{%user}}';

    public function safeUp(): void
    {
        // Идемпотентность: если пользователь уже есть — выходим
        $exists = (new \yii\db\Query())
            ->from(self::TABLE_NAME)
            ->where(['username' => 'omega'])
            ->exists($this->db);

        if ($exists) {
            return;
        }

        $this->insert(self::TABLE_NAME, [
            'username'      => 'omega',
            'first_name'    => 'Тест',
            'last_name'     => 'Пользователь',
            'email'         => 'omega@example.com',
            'password_hash' => Yii::$app->security->generatePasswordHash('secret'),
            'auth_key'      => Yii::$app->security->generateRandomString(32),
            'status'        => 10, // STATUS_ACTIVE
            'created_at'    => time(),
            'updated_at'    => time(),
        ]);
    }

    public function safeDown(): void
{
    $schema = $this->db->getTableSchema(self::TABLE_NAME, true);

    if ($schema === null) {
        return;
    }

    if (isset($schema->columns['username'])) {
        $this->delete(self::TABLE_NAME, ['username' => 'omega']);
    } elseif (isset($schema->columns['email'])) {
        $this->delete(self::TABLE_NAME, ['email' => 'omega@example.com']);
    }
}
}