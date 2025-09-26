<?php

use yii\db\Migration;

/**
 * Добавляет поле guest_cookie в таблицу guest
 */
class m250925_160000_add_guest_cookie_column extends Migration
{
    public function safeUp()
    {
        $this->addColumn('{{%guest}}', 'guest_cookie', $this->string(64)->unique()->after('phone'));
    }

    public function safeDown()
    {
        $this->dropColumn('{{%guest}}', 'guest_cookie');
    }
}
