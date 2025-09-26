<?php

use yii\db\Migration;

/**
 * Связующая таблица между книгами и пользователями, которые их создали.
 */
class m250925_130826_create_book_and_user_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%book_and_user}}', [
            'book_id' => $this->integer()->notNull(),
            'user_id' => $this->integer()->notNull(),
        ]);

        $this->addPrimaryKey(
            'pk-book_and_user',
            '{{%book_and_user}}',
            ['book_id', 'user_id']
        );

        $this->addForeignKey(
            'fk-book_and_user-book_id',
            '{{%book_and_user}}',
            'book_id',
            '{{%book}}',
            'id',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-book_and_user-user_id',
            '{{%book_and_user}}',
            'user_id',
            '{{%user}}',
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
            'fk-book_and_user-book_id',
            '{{%book_and_user}}'
        );

        $this->dropForeignKey(
            'fk-book_and_user-user_id',
            '{{%book_and_user}}'
        );
        
        $this->dropTable('{{%book_and_user}}');
    }
}
