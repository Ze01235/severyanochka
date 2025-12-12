<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%card}}`.
 */
class m251203_100638_create_card_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%card}}', [
            'id' => $this->primaryKey(),
            'user_id' => $this->integer()->notNull(),
            'balance' => $this->integer()->defaultValue(0),
        ]);
        $this->addForeignKey(
            'fk-card-user_id',
            'card',
            'user_id',
            'user',
            'id',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%card}}');
    }
}
