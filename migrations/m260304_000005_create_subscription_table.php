<?php

use yii\db\Migration;

class m260304_000005_create_subscription_table extends Migration
{
    public function safeUp(): void
    {
        $this->createTable('{{%subscription}}', [
            'id' => $this->primaryKey(),
            'phone' => $this->string(20)->notNull(),
            'author_id' => $this->integer()->notNull(),
            'created_at' => $this->integer()->notNull(),
        ]);

        $this->addForeignKey(
            'fk-subscription-author_id',
            '{{%subscription}}',
            'author_id',
            '{{%author}}',
            'id',
            'CASCADE'
        );

        $this->createIndex(
            'idx-subscription-phone-author',
            '{{%subscription}}',
            ['phone', 'author_id'],
            true
        );
    }

    public function safeDown(): void
    {
        $this->dropTable('{{%subscription}}');
    }
}
