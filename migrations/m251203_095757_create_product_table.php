<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%product}}`.
 */
class m251203_095757_create_product_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%product}}', [
            'id' => $this->primaryKey(),
            'title' => $this->string()->notNull(),
            'category_id' => $this->integer()->notNull(),
            'brand' => $this->string()->notNull(),
            'price' => $this->decimal(10, 2)->notNull(),
            'price_discount' => $this->decimal(10, 2)->null(),
            'quantity' => $this->integer()->notNull(),
            'country' => $this->string()->notNull(),
            'rating' => $this->integer()->null(),
            'bonus' => $this->integer()->null(),
            'weight' => $this->string()->notNull(),
            'article' => $this->string()->notNull(),
            'created_at' => $this->dateTime()->defaultExpression('CURRENT_TIMESTAMP'),
        ]);
        $this->addForeignKey(
            'fk-product-category_id',
            'product',
            'category_id',
            'category',
            'id',
            'CASCADE'
        );
        $this->batchInsert('product',
            ['title', 'category_id', 'brand', 'price', 'price_discount', 'quantity', 'country', 'bonus', 'weight', 'article'],
            [
                ['Масло ПРОСТОКВАШИНО сливочное в/с 82% фольга без змж', 1, 'ПРОСТОКВАШИНО', 192.69, 108.99, 100, 'Россия', 40, '180 г', '391212'],
                ['Колбаса сырокопченая МЯСНАЯ ИСТОРИЯ', 23, 'МЯСНАЯ ИСТОРИЯ', 199.99, 155.50, 100, 'Россия', 50, '200 г', '391213'],
                ['Г/Ц Блинчики с мясом', 1, 'ПРОСТОКВАШИНО', 192.69, 108.99, 100, 'Россия', 20, '400 г', '391214'],
                ['Молоко ПРОСТОКВАШИНО паст. питьевое цельное отборное', 14, 'ПРОСТОКВАШИНО', 89.99, 80.99, 100, 'Россия', 30, '1 л', '391215'],
            ]
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%product}}');
    }
}
