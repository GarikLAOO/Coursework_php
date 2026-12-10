<?php

use yii\db\Migration;

class m261210_141241_create_users_and_categories_tables extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%users}}', [
            'id' => $this->primaryKey(),
            'username' => $this->string(50)->notNull()->unique(),
            'email' => $this->string(100)->notNull()->unique(),
            'password_hash' => $this->string(255)->notNull(),
            'auth_key' => $this->string(32)->notNull(),
            'role' => $this->string(20)->notNull()->defaultValue('reader'),
            'created_at' => $this->dateTime()->notNull(),
        ]);

        $this->createTable('{{%categories}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string(100)->notNull()->unique(),
            'slug' => $this->string(100)->notNull()->unique(),
            'description' => $this->text(),
        ]);
    }

    public function safeDown()
    {
        $this->dropTable('{{%categories}}');
        $this->dropTable('{{%users}}');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m261210_141241_create_users_and_categories_tables cannot be reverted.\n";

        return false;
    }
    */
}
