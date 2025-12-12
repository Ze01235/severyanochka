<?php

use yii\helpers\Html;
use yii\helpers\Url;
use app\models\ProductImage;

$this->title = 'Результаты поиска: ' . Html::encode($query);
?>
<div class="container-fluid lg:px-40 md:px-6 px-4 w-full">
    <div class="pt-20 flex flex-col gap-10">
        <div class="flex flex-col gap-10">
            <h2 class="font-bold text-4xl text-[#414141]">Результат поиска</h2>
            <p class="text-lg">По запросу <span class="text-[#FF6633]"><?= Html::encode($query) ?></span></p>
        </div>

        <?php if (empty($products)): ?>
            <div class="text-center py-10">
                <p class="text-2xl text-[#8F8F8F]">По вашему запросу ничего не найдено</p>
                <p class="mt-4">Попробуйте изменить поисковый запрос</p>
            </div>
        <?php else: ?>
            <div class="grid lg:grid-cols-4 md:grid-cols-3 grid-cols-2 lg:gap-10 md:gap-10 gap-5">
                <?php foreach ($products as $product): ?>
                    <div class="shadow-[1px_2px_4px_0px_#0000001A] rounded bg-white flex flex-col cursor-pointer transition duration-300 ease-in-out hover:shadow-[4px_8px_16px_0px_#FF663333]">
                        <a href="<?= Url::to(['product/view', 'id' => $product->id]) ?>">
                            <?php
                            $img = ProductImage::find()->where(['product_id' => $product->id])->andWhere(['is_main' => 1])->one();
                            $averageRating = $product->getAverageRating();
                            ?>
                            <div class="card-img p-2 h-55 w-full rounded-t flex items-end justify-start"
                                 style="background-image: url('<?= Url::to('@web/images/' . ($img ? $img->img : 'no-image.png')) ?>')">
                                <?php if ($product->price_discount): ?>
                                    <div class="bg-[#FF6633] py-2 px-3 rounded text-white">
                                        -<?= round((1 - $product->price_discount / $product->price) * 100) ?>%
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="flex flex-col justify-between h-full p-2">
                                <?php if ($product->price_discount == null): ?>
                                    <div class="flex justify-between items-center mb-2">
                                        <p class="text-xl text-[#606060]"><?= Html::encode($product->price) ?> ₽</p>
                                    </div>
                                <?php else: ?>
                                    <div class="flex justify-between items-center mb-2">
                                        <div class="gap-3">
                                            <p class="font-bold text-xl"><?= Html::encode($product->price_discount) ?>
                                                ₽</p>
                                            <p class="text-[#BFBFBF]">С картой</p>
                                        </div>
                                        <div class="gap-3">
                                            <p class="text-xl text-[#606060]"><?= Html::encode($product->price) ?> ₽</p>
                                            <p class="text-[#BFBFBF]">Обычная</p>
                                        </div>
                                    </div>
                                <?php endif; ?>

                                <p class="text-[#414141] text-lg"><?= Html::encode($product->title) ?></p>
                                <div class="flex items-center gap-1 mt-2 mb-2">
                                    <div class="product-rating">
                                        <div class="average-rating">
                                    <span class="rating-stars">
                                        <?php
                                        $fullStars = floor($averageRating);
                                        $hasHalfStar = ($averageRating - $fullStars) >= 0.5;
                                        ?>
                                        <?php for ($i = 1; $i <= 5; $i++): ?>
                                            <?php if ($i <= $fullStars): ?>
                                                <span class="star full text-yellow-500">★</span>
                                            <?php elseif ($i == $fullStars + 1 && $hasHalfStar): ?>
                                                <span class="star half text-yellow-500">★</span>
                                            <?php else: ?>
                                                <span class="star text-gray-300">★</span>
                                            <?php endif; ?>
                                        <?php endfor; ?>
                                    </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="flex">
                                    <a href="<?= Url::to(['cart/add', 'id' => $product->id]) ?>"
                                       class="w-full bg-white border border-[#70C05B] rounded text-[#70C05B] py-2 text-center cursor-pointer transition duration-300 ease-in-out hover:text-white hover:bg-[#FF6633] hover:border-[#FF6633]">
                                        В корзину
                                    </a>
                                </div>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>