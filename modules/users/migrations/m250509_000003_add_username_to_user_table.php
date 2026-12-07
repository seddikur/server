<?php

use yii\db\Expression;
use yii\db\Migration;

/**
 * Добавляет колонку username в таблицу user.
 */
class m250509_000003_add_username_to_user_table extends Migration
{
    private const TABLE_NAME = '{{%user}}';

    public function safeUp(): void
    {
        $schema = $this->db->getTableSchema(self::TABLE_NAME, true);
        if ($schema === null) {
            throw new \RuntimeException('Таблица user не существует — примените _000002');
        }

        if (isset($schema->columns['username'])) {
            return; // уже есть
        }

        // 1. Добавляем nullable (чтобы не упасть на непустой таблице)
        $this->addColumn(
            self::TABLE_NAME,
            'username',
            $this->string(32)->null()->comment('Логин')
        );

        // 2. Переносим данные из phone (если есть)
        if (isset($schema->columns['phone'])) {
            $this->update(self::TABLE_NAME, [
                'username' => new Expression('phone'),
            ]);
        }

        // 3. Делаем NOT NULL
        $this->alterColumn(
            self::TABLE_NAME,
            'username',
            $this->string(32)->notNull()
        );

        // 4. Уникальный индекс
        $this->createIndex('idx-user-username', self::TABLE_NAME, 'username', true);

        // ⚠️ phone НЕ удаляем — иначе сломается User::findByPhone().
        // Если хотите убрать — отдельной миграцией.
    }

    public function safeDown(): void
    {
        $schema = $this->db->getTableSchema(self::TABLE_NAME, true);
        if ($schema === null) {
            return;
        }

        if (isset($schema->columns['username'])) {
            $this->dropIndex('idx-user-username', self::TABLE_NAME);
            $this->dropColumn(self::TABLE_NAME, 'username');
        }

        // phone не восстанавливаем — он и так остался в safeUp.
    }
}