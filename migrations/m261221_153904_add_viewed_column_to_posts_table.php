<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%posts}}`.
 */
class m261221_153904_add_viewed_column_to_posts_table extends Migration
{
    public function safeUp()
    {
        $this->addColumn(
            '{{%posts}}',
            'viewed',
            $this->integer()->notNull()->defaultValue(0)
        );
        $this->createIndex('idx-posts-viewed', '{{%posts}}', 'viewed');
    }

    public function safeDown()
    {
        $this->dropIndex('idx-posts-viewed', '{{%posts}}');
        $this->dropColumn('{{%posts}}', 'viewed');
    }
}
