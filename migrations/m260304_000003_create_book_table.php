<?php

use yii\db\Migration;

class m260304_000003_create_book_table extends Migration
{
    public function safeUp(): void
    {
        $this->createTable('{{%book}}', [
            'id' => $this->primaryKey(),
            'title' => $this->string(255)->notNull(),
            'year' => $this->smallInteger()->notNull(),
            'description' => $this->text()->null(),
            'isbn' => $this->string(20)->notNull()->unique(),
            'cover_image' => $this->string(255)->null(),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ]);

        $this->createIndex('idx-book-year', '{{%book}}', 'year');
    }

    public function safeDown(): void
    {
        $this->dropTable('{{%book}}');
    }
}
