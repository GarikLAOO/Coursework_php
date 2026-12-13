<?php

use yii\db\Migration;

class m261213_132405_seed_default_categories extends Migration
{
    
    public function safeUp()
    {
        $this->batchInsert('{{%categories}}', ['name', 'slug', 'description'], [
            ['Огляди авто', 'reviews', 'Тест-драйви та детальні огляди нових і вживаних автомобілів.'],
            ['Електромобілі', 'electric', 'Новини електротранспорту, батареї та зарядна інфраструктура.'],
            ['Обслуговування', 'maintenance', 'Поради щодо ТО, діагностики та ремонту автомобілів.'],
            ['Тюнінг', 'tuning', 'Доопрацювання інтер’єру, підвіски та зовнішнього вигляду авто.'],
            ['Автоспорт', 'motorsport', 'Перегони, ралі та спортивні модифікації.'],
        ]);
    }

    public function safeDown()
    {
        $this->delete('{{%categories}}', [
            'slug' => ['reviews', 'electric', 'maintenance', 'tuning', 'motorsport'],
        ]);
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m261213_132405_seed_default_categories cannot be reverted.\n";

        return false;
    }
    */
}
