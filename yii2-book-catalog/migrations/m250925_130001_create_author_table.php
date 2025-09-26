<?php

use yii\db\Migration;

/**
 * Список авторов книг
 */
class m250925_130001_create_author_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%author}}', [
            'id' => $this->primaryKey(),
            'family_name' => $this->string()->notNull(),
            'first_name' => $this->string()->notNull(),
            'patronymic' => $this->string()->null(),
            'created_at' => $this->dateTime()->notNull()->defaultExpression('CURRENT_TIMESTAMP'),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%author}}');
    }
}
