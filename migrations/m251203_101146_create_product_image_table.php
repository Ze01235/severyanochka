<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%product_image}}`.
 */
class m251203_101146_create_product_image_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%product_image}}', [
            'id' => $this->primaryKey(),
            'product_id' => $this->integer()->notNull(),
            'img' => $this->string()->notNull(),
            'is_main' => $this->boolean()->notNull()->defaultValue(0),
        ]);
        $this->addForeignKey(
            'fk-product_image-product_id',
            'product_image',
            'product_id',
            'product',
            'id',
            'CASCADE'
        );
        $this->batchInsert('product_image',
            ['product_id', 'img', 'is_main'],
            [
                [1, 'prostokvashino.png', 1],
                [1, 'prostokvashino.png', 0],
                [1, 'prostokvashino.png', 0],
                [1, 'prostokvashino.png', 0],
                [1, 'prostokvashino.png', 0],
                [2, 'kolbasa.png', 1],
                [2, 'kolbasa.png', 0],
                [2, 'kolbasa.png', 0],
                [2, 'kolbasa.png', 0],
                [2, 'kolbasa.png', 0],
                [3, 'product.png', 1],
                [3, 'product.png', 0],
                [3, 'product.png', 0],
                [3, 'product.png', 0],
                [3, 'product.png', 0],
                [4, 'milk.png', 1],
                [4, 'milk.png', 0],
                [4, 'milk.png', 0],
                [4, 'milk.png', 0],
                [4, 'milk.png', 0],
            ]
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%product_image}}');
    }
}
