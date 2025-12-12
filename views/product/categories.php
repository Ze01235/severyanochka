<?php

/**
 * @var $categories
 */

use yii\helpers\Url;

$this->params['breadcrumbs'][] = ['label' => 'Каталог', 'url' => ['product/categories']];
$this->title = 'Категории';
?>
<div class="container-fluid lg:px-40 md:px-6 px-4 w-full">
    <div class="pt-20 flex flex-col gap-15">
        <h2 class="font-bold text-6xl text-[#414141]">Каталог</h2>
        <div class="grid lg:grid-cols-4 md:grid-cols-3 grid-cols-2 gap-10">
            <?php foreach ($categories as $category): ?>
                <div class="col-span-<?= $category->grid_span ?> h-70 rounded cursor-pointer overflow-hidden">
                    <a href="<?= Url::to(['product/category', 'id' => $category->id]) ?>">
                        <div class="relative h-full bg-[url(/images/<?= $category->img ?>)] bg-center bg-cover">
                            <div class="absolute inset-0 bg-[linear-gradient(180deg,rgba(112,192,91,0)_0%,#70C05B_82.81%)] transition duration-300 ease-in-out hover:bg-[linear-gradient(180deg,rgba(255,102,51,0)_0%,#FF6633_100%)]"></div>
                            <div class="absolute bottom-0 left-0 right-0 p-4 z-10">
                                <p class="text-white font-semibold text-xl"><?= $category->title ?></p>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

