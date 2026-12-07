<?php

use yii\db\Migration;

/**
 * Удаляет неиспользуемую колонку phone из таблицы user.
 */
class m250509_000003_5_drop_phone_from_user_table extends Migration
{
    private const TABLE_NAME = '{{%user}}';

    public function safeUp(): void
    {
        $schema = $this->db->getTableSchema(self::TABLE_NAME, true);
        if ($schema === null || !isset($schema->columns['phone'])) {
            return; // уже удалена
        }

        // Уникальный индекс, если он был на phone, MySQL удалит вместе с колонкой,
        // но если он создан отдельно — удалите явно:
        // $this->dropIndex('idx-user-phone', self::TABLE_NAME);

        $this->dropColumn(self::TABLE_NAME, 'phone');
    }

    public function safeDown(): void
    {
        $schema = $this->db->getTableSchema(self::TABLE_NAME, true);
        if ($schema !== null && isset($schema->columns['phone'])) {
            return;
        }

        $this->addColumn(
            self::TABLE_NAME,
            'phone',
            $this->string(32)->null()->comment('Телефон')
        );
    }
}