<?php

use yii\db\Migration;

class m261210_141254_create_posts_and_tags_tables extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%posts}}', [
            'id' => $this->primaryKey(),
            'title' => $this->string(150)->notNull(),
            'content' => $this->text()->notNull(),
            'image' => $this->string(255),
            'date' => $this->date()->notNull(),
            'category_id' => $this->integer()->notNull(),
            'author_id' => $this->integer()->notNull(),
            'created_at' => $this->dateTime()->notNull(),
            'updated_at' => $this->dateTime(),
            'FOREIGN KEY ([[category_id]]) REFERENCES {{%categories}} ([[id]]) ON DELETE CASCADE ON UPDATE CASCADE',
            'FOREIGN KEY ([[author_id]]) REFERENCES {{%users}} ([[id]]) ON DELETE CASCADE ON UPDATE CASCADE',
        ]);

        $this->createIndex('idx-posts-category_id', '{{%posts}}', 'category_id');
        $this->createIndex('idx-posts-author_id', '{{%posts}}', 'author_id');
        $this->createIndex('idx-posts-date', '{{%posts}}', 'date');

        $this->createTable('{{%tags}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string(50)->notNull()->unique(),
        ]);

        $this->createTable('{{%post_tags}}', [
            'post_id' => $this->integer()->notNull(),
            'tag_id' => $this->integer()->notNull(),
            'PRIMARY KEY ([[post_id]], [[tag_id]])',
            'FOREIGN KEY ([[post_id]]) REFERENCES {{%posts}} ([[id]]) ON DELETE CASCADE ON UPDATE CASCADE',
            'FOREIGN KEY ([[tag_id]]) REFERENCES {{%tags}} ([[id]]) ON DELETE CASCADE ON UPDATE CASCADE',
        ]);
    }

    public function safeDown()
    {
        $this->dropTable('{{%post_tags}}');
        $this->dropTable('{{%tags}}');
        $this->dropTable('{{%posts}}');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m261210_141254_create_posts_and_tags_tables cannot be reverted.\n";

        return false;
    }
    */
}
