<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%category}}`.
 */
class m251203_095741_create_category_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%category}}', [
            'id' => $this->primaryKey(),
            'parent_id' => $this->integer()->null(),
            'title' => $this->string()->notNull(),
            'img' => $this->string()->null(),
            'grid_span' => $this->integer()->null()->defaultValue(1),
        ]);
        $this->addForeignKey(
            'fk-category-parent_id',
            '{{%category}}',
            'parent_id',
            '{{%category}}',
            'id',
            'CASCADE',
            'CASCADE'
        );
        $this->batchInsert('category',
            ['title', 'img', 'grid_span', 'parent_id'],
            [
                ['Молоко, сыр, яйцо', 'category1.png', '2', null],
                ['Хлеб', 'category2.png', '1', null],
                ['Фрукты и овощи', 'category3.png', '1', null],
                ['Замороженные продукты', 'category4.png', '1', null],
                ['Напитки', 'category5.png', '1', null],
                ['Кондитерские изделия', 'category6.png', '1', null],
                ['Чай, кофе', 'category7.png', '1', null],
                ['Бакалея', 'category8.png', '1', null],
                ['Здоровое питание', 'category9.png', '1', null],
                ['Зоотовары', 'category10.png', '2', null],
                ['Детское питание', 'category11.png', '1', null],
                ['Мясо, птица, колбаса', 'category12.png', '2', null],
                ['Непродовольственные товары', 'category13.png', '1', null],
                ['Молоко', null, null, 1],
                ['Сыр', null, null, 1],
                ['Яйцо', null, null, 1],
                ['Фрукты', null, null, 3],
                ['Овощи', null, null, 3],
                ['Чай', null, null, 7],
                ['Кофе', null, null, 7],
                ['Мясо', null, null, 12],
                ['Птица', null, null, 12],
                ['Колбаса', null, null, 12],
            ]
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%category}}');
    }
}
