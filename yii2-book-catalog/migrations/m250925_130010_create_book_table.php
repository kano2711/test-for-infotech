<?php

use yii\db\Migration;

/**
 * Список книг, у книги может быть несколько авторов
 */
class m250925_130010_create_book_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%book}}', [
            'id' => $this->primaryKey(),
            'title' => $this->string()->notNull(),
            'published_year' => $this->integer()->notNull(),
            'description' => $this->text()->null(),
            'isbn' => $this->string(13)->notNull()->unique(),
            'image' => $this->string()->null(),
            'created_at' => $this->dateTime()->notNull()->defaultExpression('CURRENt_TIMESTAMP'),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%book}}');
    }
}
