<?php

declare(strict_types=1);

use yii\db\Migration;

class m260526_180000_create_user_table extends Migration
{
    public function safeUp(): void
    {
        $this->createTable('{{%user}}', [
            'id' => $this->primaryKey(),
            'username' => $this->string(64)->notNull(),
            'password_hash' => $this->string()->notNull(),
            'auth_key' => $this->string(64)->notNull(),
            'created_at' => $this->integer()->unsigned()->notNull(),
            'updated_at' => $this->integer()->unsigned()->notNull(),
        ]);

        $this->createIndex('idx-user-username', '{{%user}}', 'username', true);
    }

    public function safeDown(): void
    {
        $this->dropTable('{{%user}}');
    }
}
