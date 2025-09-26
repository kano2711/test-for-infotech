<?php

use yii\db\Migration;

/**
 * Связующая таблица между книгами и авторами.
 */
class m250925_130957_create_book_and_author_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%book_and_author}}', [
            'book_id' => $this->integer()->notNull(),
            'author_id' => $this->integer()->notNull(),
        ]);

        $this->addPrimaryKey(
            'pk-book_and_author',
            '{{%book_and_author}}',
            ['book_id', 'author_id']
        );

        $this->addForeignKey(
            'fk-book_and_author-book_id',
            '{{%book_and_author}}',
            'book_id',
            '{{%book}}',
            'id',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-book_and_author-author_id',
            '{{%book_and_author}}',
            'author_id',
            '{{%author}}',
            'id',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey(
            'fk-book_and_author-book_id',
            '{{%book_and_author}}'
        );

        $this->dropForeignKey(
            'fk-book_and_author-author_id',
            '{{%book_and_author}}'
        );
        
        $this->dropTable('{{%book_and_author}}');
    }
}
