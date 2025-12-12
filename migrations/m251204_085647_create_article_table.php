<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%article}}`.
 */
class m251204_085647_create_article_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%article}}', [
            'id' => $this->primaryKey(),
            'title' => $this->string()->notNull(),
            'text' => $this->text()->notNull(),
            'img' => $this->string()->notNull(),
            'created_at' => $this->date()->notNull()->defaultValue(date('Y-m-d')),
        ]);
        $this->batchInsert('article',
            ['title', 'text', 'img'],
            [
                ['Режим использования масок и перчаток на территории магазинов', 'Подробная информация о режимах использования масок и перчаток на территории магазинов "ЛЕНТА". Информация обновляется каждый будний день.', 'article1.png'],
                ['Весеннее настроение для каждой', '8 Марта – это не просто Международный женский день, это ещё день тюльпанов, приятных сюрпризов и праздничных тёплых пожеланий.', 'article2.png'],
                ['ЗОЖ или ФАСТФУД. А вы на чьей стороне? Голосуем!', 'Голосуйте за любимые категории, выбирайте категорию-победителя в мобильном приложении и получайте кешбэк 10% баллами в апреле!', 'article3.png'],
            ]
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%article}}');
    }
}
