<?php

/**
 * @var $articles
 */

use yii\helpers\Html;
use yii\helpers\StringHelper;
use yii\helpers\Url;

$this->params['breadcrumbs'][] = ['label' => 'Статьи', 'url' => ['article/index']];
$this->title = 'Статьи';
?>
<div class="container-fluid lg:px-40 md:px-6 px-4 w-full">


    <div class="pt-20 flex flex-col gap-10">
        <h2 class="font-bold text-6xl text-[#414141]">Статьи</h2>
        <?php if (!$articles): ?>
            <p class="m-auto">Нет записей</p>
        <?php else: ?>
            <div class="lg:grid lg:grid-cols-3 md:grid md:grid-cols-3 flex flex-col lg:gap-10 md:gap-10 gap-5">
                <?php foreach ($articles as $article): ?>
                    <div
                            class="shadow-[1px_2px_4px_0px_#0000001A] bg-white flex flex-col rounded transition duration-300 ease-in-out hover:shadow-[4px_8px_16px_0px_#FF663333]">
                        <img src="<?= Url::to('@web/images/' . $article->img) ?>" class="rounded-t"
                             alt="Статья">
                        <div class="flex flex-col justify-between h-full p-2 pb-3">
                            <p class="text-[#8F8F8F]"><?= Html::encode($article->created_at) ?></p>
                            <h4 class="text-[#414141] font-bold text-lg"><?= Html::encode($article->title) ?></h4>
                            <p class="text-[#414141] text-lg mt-2 mb-3"><?= StringHelper::truncate(Html::encode($article->text), 150, '...') ?></p>
                            <div>
                                <a href="<?= Url::to(['article/view', 'id' => $article->id]) ?>"
                                   class="w-full bg-[#E5FFDE] rounded text-[#70C05B] py-2 px-4 text-center cursor-pointer transition duration-300 ease-in-out hover:text-white hover:bg-[#70C05B]">
                                    Подробнее
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>