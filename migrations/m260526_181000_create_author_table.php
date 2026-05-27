<?php

declare(strict_types=1);

use yii\db\Migration;

class m260526_181000_create_author_table extends Migration
{
    public function safeUp(): void
    {
        $this->createTable('{{%author}}', [
            'id' => $this->primaryKey(),
            'full_name' => $this->string()->notNull(),
            'created_at' => $this->integer()->unsigned()->notNull(),
            'updated_at' => $this->integer()->unsigned()->notNull(),
        ]);

        $this->createIndex('idx-author-full_name', '{{%author}}', 'full_name', true);
    }

    public function safeDown(): void
    {
        $this->dropTable('{{%author}}');
    }
}
