<?php

use yii\db\Migration;

class m261210_141302_create_comments_and_reviews_tables extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%comments}}', [
            'id' => $this->primaryKey(),
            'post_id' => $this->integer()->notNull(),
            'user_id' => $this->integer(),
            'parent_id' => $this->integer(),
            'author_name' => $this->string(50)->notNull(),
            'content' => $this->text()->notNull(),
            'created_at' => $this->dateTime()->notNull(),
            'FOREIGN KEY ([[post_id]]) REFERENCES {{%posts}} ([[id]]) ON DELETE CASCADE ON UPDATE CASCADE',
            'FOREIGN KEY ([[user_id]]) REFERENCES {{%users}} ([[id]]) ON DELETE SET NULL ON UPDATE CASCADE',
            'FOREIGN KEY ([[parent_id]]) REFERENCES {{%comments}} ([[id]]) ON DELETE CASCADE ON UPDATE CASCADE',
        ]);

        $this->createIndex('idx-comments-post_id', '{{%comments}}', 'post_id');
        $this->createIndex('idx-comments-parent_id', '{{%comments}}', 'parent_id');

        $this->createTable('{{%reviews}}', [
            'id' => $this->primaryKey(),
            'post_id' => $this->integer()->notNull(),
            'author_name' => $this->string(50)->notNull(),
            'rating' => $this->integer()->notNull(),
            'content' => $this->text()->notNull(),
            'moderation_status' => $this->string(32)->notNull()->defaultValue('preliminary_check_passed'),
            'created_at' => $this->dateTime()->notNull(),
            'FOREIGN KEY ([[post_id]]) REFERENCES {{%posts}} ([[id]]) ON DELETE CASCADE ON UPDATE CASCADE',
        ]);

        $this->createIndex('idx-reviews-post_id', '{{%reviews}}', 'post_id');
        $this->createIndex('idx-reviews-rating', '{{%reviews}}', 'rating');
    }

    public function safeDown()
    {
        $this->dropTable('{{%reviews}}');
        $this->dropTable('{{%comments}}');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m261210_141302_create_comments_and_reviews_tables cannot be reverted.\n";

        return false;
    }
    */
}
