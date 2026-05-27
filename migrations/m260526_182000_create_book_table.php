<?php

declare(strict_types=1);

use yii\db\Migration;

class m260526_182000_create_book_table extends Migration
{
    public function safeUp(): void
    {
        $this->createTable('{{%book}}', [
            'id' => $this->primaryKey(),
            'title' => $this->string()->notNull(),
            'year' => $this->smallInteger()->unsigned()->notNull(),
            'description' => $this->text(),
            'isbn' => $this->string(32)->notNull(),
            'cover' => $this->string(),
            'created_at' => $this->integer()->unsigned()->notNull(),
            'updated_at' => $this->integer()->unsigned()->notNull(),
        ]);

        $this->createIndex('idx-book-isbn', '{{%book}}', 'isbn', true);
    }

    public function safeDown(): void
    {
        $this->dropTable('{{%book}}');
    }
}
