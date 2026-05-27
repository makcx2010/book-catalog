<?php

declare(strict_types=1);

use yii\db\Migration;

class m260527_130000_create_subscription_table extends Migration
{
    public function safeUp(): void
    {
        $this->createTable('{{%subscription}}', [
            'author_id' => $this->integer()->notNull(),
            'phone' => $this->string(32)->notNull(),
            'created_at' => $this->integer()->unsigned()->notNull(),
            'updated_at' => $this->integer()->unsigned()->notNull(),
        ]);

        $this->addPrimaryKey('pk-subscription', '{{%subscription}}', ['author_id', 'phone']);
        $this->addForeignKey('fk-subscription-author_id', '{{%subscription}}', 'author_id', '{{%author}}', 'id', 'CASCADE', 'CASCADE');
    }

    public function safeDown(): void
    {
        $this->dropTable('{{%subscription}}');
    }
}
