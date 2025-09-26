<?php

use yii\db\Migration;

/**
 * Список подписок гостя.
 */
class m250925_130022_create_subsctibe_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%subsctibe}}', [
            'id' => $this->primaryKey(),
            'guest_id' => $this->integer()->notNull(),
            'author_id' => $this->integer()->notNull(),
        ]);

        $this->addForeignKey(
            'fk-subsctibe-guest_id',
            '{{%subsctibe}}',
            'guest_id',
            '{{%guest}}',
            'id',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-subsctibe-author_id',
            '{{%subsctibe}}',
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
        $this->dropForeignKey('fk-subsctibe-guest_id', '{{%subsctibe}}');
        $this->dropForeignKey('fk-subsctibe-author_id', '{{%subsctibe}}');
        $this->dropTable('{{%subsctibe}}');
    }
}
