<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%order}}`.
 */
class m251209_075917_create_order_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%order}}', [
            'id' => $this->primaryKey(),
            'user_id' => $this->integer(),
            'cart_id' => $this->integer(),
            'status' => $this->integer(),
            'locality' => $this->string(),
            'street' => $this->string(),
            'house' => $this->string(),
            'additionally' => $this->string(),
            'date_of_order' => $this->date(),
            'time_of_order' => $this->string(),
            'payment_method' => $this->integer(),
            'price' => $this->decimal(10,2),
        ]);
        $this->addForeignKey(
            'fk-order-user_id',
            'order',
            'user_id',
            'user',
            'id',
            'CASCADE'
        );
        $this->addForeignKey(
            'fk-order-cart_id',
            'order',
            'cart_id',
            'cart',
            'id',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%order}}');
    }
}
