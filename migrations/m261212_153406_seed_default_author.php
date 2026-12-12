<?php

use yii\db\Migration;

class m261212_153406_seed_default_author extends Migration
{

    public function safeUp()
    {
        $this->insert('{{%users}}', [
            'username' => 'author',
            'email' => 'author@autoblog.local',
            'password_hash' => Yii::$app->security->generatePasswordHash('Author1234'),
            'auth_key' => Yii::$app->security->generateRandomString(),
            'role' => 'author',
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public function safeDown()
    {
        $this->delete('{{%users}}', ['username' => 'author']);
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m261212_153406_seed_default_author cannot be reverted.\n";

        return false;
    }
    */
}
