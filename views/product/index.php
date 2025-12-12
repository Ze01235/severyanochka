<?php

/**
 * @var $discountProducts
 * @var $newProducts
 * @var $articles
 */

use app\models\ProductImage;
use yii\helpers\Html;
use yii\helpers\StringHelper;
use yii\helpers\Url;

$this->title = 'Главная';
?>

<div class="banner w-full h-[25vh] bg-white">
    <div class="flex justify-center items-center gap-5 h-full">
        <div class="self-end lg:block md:block hidden">
            <img src="<?= Url::to('@web/images/banner-img.png') ?>" alt="Продукты"
                 class="h-auto"/>
        </div>
        <h1 class="font-bold md:text-2xl lg:text-6xl text-xl text-[#414141]">
            Доставка бесплатно от 1000 ₽
        </h1>
    </div>
</div>

<div class="container-fluid lg:px-40 md:px-6 px-4 w-full">
    <div class="pt-20 flex flex-col gap-10">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-4xl text-[#414141]">Акции</h2>
            <a href="<?= Url::to(['product/discount']) ?>">
                <div class="flex items-center gap-5">
                    <p class="text-[#8F8F8F]">Все акции</p>
                    <img src="<?= Url::to('@web/images/chevron-right.png') ?>" alt="Еще">
                </div>
            </a>
        </div>
        <?php if (!$discountProducts): ?>
            <p class="m-auto">Товары не найдены</p>
        <?php else: ?>
            <div class="grid lg:grid-cols-4 md:grid-cols-3 grid-cols-2 lg:gap-10 md:gap-10 gap-5">
                <?php foreach ($discountProducts as $index => $product): ?>
                    <?php
                    $displayClass = '';

                    if ($index == 3) {
                        $displayClass = 'block md:hidden lg:block';
                    }
                    ?>
                    <div class="<?= $displayClass ?>">
                        <div
                                class="shadow-[1px_2px_4px_0px_#0000001A] rounded bg-white flex flex-col cursor-pointer transition duration-300 ease-in-out hover:shadow-[4px_8px_16px_0px_#FF663333] h-full">
                            <a href="<?= Url::to(['product/view', 'id' => $product->id]) ?>">
                                <?php $img = ProductImage::find()->where(['product_id' => $product->id])->andWhere(['is_main' => 1])->one();
                                $averageRating = $product->getAverageRating();
                                ?>
                                <div class="card-img p-2 h-55 w-full rounded-t flex items-end justify-start"
                                     style="background-image: url('<?= Url::to('@web/images/' . $img->img) ?>')">
                                    <?php if ($product->price_discount): ?>
                                        <div class="bg-[#FF6633] py-2 px-3 rounded text-white">
                                            -<?= round((1 - $product->price_discount / $product->price) * 100) ?>%
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="flex flex-col justify-between h-full p-2">
                                    <?php if ($product->price_discount == null): ?>
                                        <div class="flex justify-between items-center mb-2">
                                            <p class="text-xl text-[#606060]"><?= number_format($product->price, 2, ',', ' ') ?>
                                                ₽</p>
                                        </div>
                                    <?php else: ?>
                                        <div class="flex justify-between items-center mb-2">
                                            <div class="gap-3">
                                                <p class="font-bold text-xl"><?= number_format($product->price_discount, 2, ',', ' ') ?>
                                                    ₽</p>
                                                <p class="text-[#BFBFBF]">С картой</p>
                                            </div>
                                            <div class="gap-3">
                                                <p class="text-xl text-[#606060]"><?= number_format($product->price, 2, ',', ' ') ?>
                                                    ₽</p>
                                                <p class="text-[#BFBFBF]">Обычная</p>
                                            </div>
                                        </div>
                                    <?php endif; ?>

                                    <p class="text-[#414141] text-lg"><?= Html::encode($product->title) ?></p>
                                    <div class="flex items-center gap-1 mt-2 mb-2">
                                        <div class="product-rating">
                                            <div class="average-rating">
                                        <span class="rating-stars">
                                            <?php $fullStars = floor($averageRating);
                                            $hasHalfStar = ($averageRating - $fullStars) >= 0.5; ?>
                                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                                <?php if ($i <= $fullStars): ?>
                                                    <span class="star full">★</span>
                                                <?php elseif ($i == $fullStars + 1 && $hasHalfStar): ?>
                                                    <span class="star half">★</span>
                                                <?php else: ?>
                                                    <span class="star">★</span>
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
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="pt-20 flex flex-col gap-10">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-4xl text-[#414141]">Новинки</h2>
            <a href="<?= Url::to(['product/new']) ?>">
                <div class="flex items-center gap-5">
                    <p class="text-[#8F8F8F]">Все новинки</p>
                    <img src="<?= Url::to('@web/images/chevron-right.png') ?>" alt="Еще">
                </div>
            </a>
        </div>
        <?php if (!$newProducts): ?>
            <p class="m-auto">Товары не найдены</p>
        <?php else: ?>
            <div class="grid lg:grid-cols-4 md:grid-cols-3 grid-cols-2 lg:gap-10 md:gap-10 gap-5">
                <?php foreach ($newProducts as $index => $product): ?>
                    <?php
                    $displayClass = '';

                    if ($index == 3) {
                        $displayClass = 'block md:hidden lg:block';
                    }
                    ?>
                    <div class="<?= $displayClass ?>">
                        <div
                                class="shadow-[1px_2px_4px_0px_#0000001A] rounded bg-white flex flex-col cursor-pointer transition duration-300 ease-in-out hover:shadow-[4px_8px_16px_0px_#FF663333] h-full">
                            <a href="<?= Url::to(['product/view', 'id' => $product->id]) ?>">
                                <?php $img = ProductImage::find()->where(['product_id' => $product->id])->andWhere(['is_main' => 1])->one();
                                $averageRating = $product->getAverageRating();
                                ?>
                                <div class="card-img p-2 h-55 w-full rounded-t flex items-end justify-start"
                                     style="background-image: url('<?= Url::to('@web/images/' . $img->img) ?>')">
                                    <?php if ($product->price_discount): ?>
                                        <div class="bg-[#FF6633] py-2 px-3 rounded text-white">
                                            -<?= round((1 - $product->price_discount / $product->price) * 100) ?>%
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="flex flex-col justify-between h-full p-2">
                                    <?php if ($product->price_discount == null): ?>
                                        <div class="flex justify-between items-center mb-2">
                                            <p class="text-xl text-[#606060]"><?= number_format($product->price, 2, ',', ' ') ?> ₽</p>
                                        </div>
                                    <?php else: ?>
                                        <div class="flex justify-between items-center mb-2">
                                            <div class="gap-3">
                                                <p class="font-bold text-xl"><?= number_format($product->price_discount, 2, ',', ' ') ?>
                                                    ₽</p>
                                                <p class="text-[#BFBFBF]">С картой</p>
                                            </div>
                                            <div class="gap-3">
                                                <p class="text-xl text-[#606060]"><?= number_format($product->price, 2, ',', ' ') ?>
                                                    ₽</p>
                                                <p class="text-[#BFBFBF]">Обычная</p>
                                            </div>
                                        </div>
                                    <?php endif; ?>

                                    <p class="text-[#414141] text-lg"><?= Html::encode($product->title) ?></p>
                                    <div class="flex items-center gap-1 mt-2 mb-2">
                                        <div class="product-rating">
                                            <div class="average-rating">
                                        <span class="rating-stars">
                                            <?php $fullStars = floor($averageRating);
                                            $hasHalfStar = ($averageRating - $fullStars) >= 0.5; ?>
                                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                                <?php if ($i <= $fullStars): ?>
                                                    <span class="star full">★</span>
                                                <?php elseif ($i == $fullStars + 1 && $hasHalfStar): ?>
                                                    <span class="star half">★</span>
                                                <?php else: ?>
                                                    <span class="star">★</span>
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
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="pt-20 flex flex-col gap-10">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-4xl text-[#414141]">Покупали раньше</h2>
        </div>
        <?php if (!$discountProducts): ?>
            <p class="m-auto">Товары не найдены</p>
        <?php else: ?>
            <div class="grid lg:grid-cols-4 md:grid-cols-3 grid-cols-2 lg:gap-10 md:gap-10 gap-5">
                <?php foreach ($discountProducts as $index => $product): ?>
                    <?php
                    $displayClass = '';

                    if ($index == 3) {
                        $displayClass = 'block md:hidden lg:block';
                    }
                    ?>
                    <div class="<?= $displayClass ?>">
                        <div
                                class="shadow-[1px_2px_4px_0px_#0000001A] rounded bg-white flex flex-col cursor-pointer transition duration-300 ease-in-out hover:shadow-[4px_8px_16px_0px_#FF663333] h-full">
                            <a href="<?= Url::to(['product/view', 'id' => $product->id]) ?>">
                                <?php $img = ProductImage::find()->where(['product_id' => $product->id])->andWhere(['is_main' => 1])->one();
                                $averageRating = $product->getAverageRating();
                                ?>
                                <div class="card-img p-2 h-55 w-full rounded-t flex items-end justify-start"
                                     style="background-image: url('<?= Url::to('@web/images/' . $img->img) ?>')">
                                    <?php if ($product->price_discount): ?>
                                        <div class="bg-[#FF6633] py-2 px-3 rounded text-white">
                                            -<?= round((1 - $product->price_discount / $product->price) * 100) ?>%
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="flex flex-col justify-between h-full p-2">
                                    <?php if ($product->price_discount == null): ?>
                                        <div class="flex justify-between items-center mb-2">
                                            <p class="text-xl text-[#606060]"><?= number_format($product->price, 2, ',', ' ') ?> ₽</p>
                                        </div>
                                    <?php else: ?>
                                        <div class="flex justify-between items-center mb-2">
                                            <div class="gap-3">
                                                <p class="font-bold text-xl"><?= number_format($product->price_discount, 2, ',', ' ') ?>
                                                    ₽</p>
                                                <p class="text-[#BFBFBF]">С картой</p>
                                            </div>
                                            <div class="gap-3">
                                                <p class="text-xl text-[#606060]"><?= number_format($product->price, 2, ',', ' ') ?>
                                                    ₽</p>
                                                <p class="text-[#BFBFBF]">Обычная</p>
                                            </div>
                                        </div>
                                    <?php endif; ?>

                                    <p class="text-[#414141] text-lg"><?= Html::encode($product->title) ?></p>
                                    <div class="flex items-center gap-1 mt-2 mb-2">
                                        <div class="product-rating">
                                            <div class="average-rating">
                                        <span class="rating-stars">
                                            <?php $fullStars = floor($averageRating);
                                            $hasHalfStar = ($averageRating - $fullStars) >= 0.5; ?>
                                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                                <?php if ($i <= $fullStars): ?>
                                                    <span class="star full">★</span>
                                                <?php elseif ($i == $fullStars + 1 && $hasHalfStar): ?>
                                                    <span class="star half">★</span>
                                                <?php else: ?>
                                                    <span class="star">★</span>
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
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="pt-10 md:pt-20 flex flex-col gap-6 md:gap-10">
        <h2 class="font-bold text-2xl md:text-3xl lg:text-4xl text-[#414141] px-4 md:px-0">
            Специальные предложения
        </h2>

        <div class="flex flex-col md:grid md:grid-cols-2 gap-6 md:gap-8 lg:gap-10 px-4 md:px-0">
            <div class="relative bg-[#FCD5BA] rounded-lg md:rounded-xl transition duration-300 ease-in-out
                    hover:shadow-[0px_8px_16px_0px_#CA936080] overflow-hidden">
                <a href="<?= Url::to(['card/create']) ?>">
                    <div class="flex md:flex-row justify-between items-center p-6 md:p-8 lg:px-10 lg:py-8">
                        <div class="text-[#414141] mb-6 md:mb-0 md:pr-4 lg:pr-8">
                            <h3 class="text-xl md:text-2xl lg:text-2xl font-bold mb-2 md:mb-3">
                                Оформите карту «Северяночка»
                            </h3>
                            <p class="text-sm md:text-base">
                                И получайте бонусы при покупке в магазинах и на сайте
                            </p>
                        </div>

                        <div class="relative w-full md:w-auto md:flex-shrink-0">
                            <div class="relative overflow-hidden h-40 md:h-48 lg:h-56 w-full md:w-48 lg:w-56">
                                <img src="<?= Url::to('@web/images/loyalty_card.png') ?>"
                                     alt="Карта лояльности"
                                     class="absolute right-0 top-1/2 transform -translate-y-1/2
                                     w-auto
                                    scale-80 md:scale-110 lg:scale-100">
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <div class="sale relative rounded-lg md:rounded-xl transition duration-300 ease-in-out
                    hover:shadow-[0px_8px_16px_0px_#CA936080] overflow-hidden">
                <div class="flex md:flex-row justify-between items-center p-6 md:p-8 lg:px-10 lg:py-8">
                    <div class="text-[#414141] mb-6 md:mb-0 md:pr-4 lg:pr-8">
                        <h3 class="text-xl md:text-2xl lg:text-2xl font-bold mb-2 md:mb-3">
                            Покупайте акционные товары
                        </h3>
                        <p class="text-sm md:text-base">
                            И получайте вдвое больше бонусов
                        </p>
                    </div>

                    <div class="relative w-full md:w-auto md:flex-shrink-0">
                        <div class="relative overflow-hidden h-40 md:h-48 lg:h-56 w-full md:w-48 lg:w-56">
                            <img src="<?= Url::to('@web/images/sale-img.png') ?>" alt="Карта лояльности"
                                 class="absolute right-0 top-1/2 transform -translate-y-1/2
                                    w-auto
                                    scale-80 md:scale-110 lg:scale-100">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="pt-20 flex flex-col gap-10">
        <h2 class="font-bold text-4xl text-[#414141] ">Наши магазины</h2>
        <div class="flex flex-col gap-5">
            <div class="flex gap-5">
                <div class="bg-[#70C05B] text-white rounded px-4 py-2">
                    Курган
                </div>
            </div>
            <div style="position:relative;overflow:hidden;"><a
                        href="https://yandex.ru/maps/53/kurgan/?utm_medium=mapframe&utm_source=maps"
                        style="color:#eee;font-size:12px;position:absolute;top:0px;">Курган</a><a
                        href="https://yandex.ru/maps/53/kurgan/?ll=65.341122%2C55.441005&utm_medium=mapframe&utm_source=maps&z=12"
                        style="color:#eee;font-size:12px;position:absolute;top:14px;">Яндекс Карты —
                    транспорт,
                    навигация, поиск мест</a>
                <iframe
                        src="https://yandex.ru/map-widget/v1/?ll=65.341122%2C55.441005&z=12"
                        width="100%"
                        height="400px" frameborder="1" allowfullscreen="true"
                        style="position:relative;"></iframe>
            </div>
        </div>
    </div>

    <div class="pt-20 flex flex-col gap-10">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-4xl text-[#414141]">Статьи</h2>
            <a href="<?= Url::to(['article/index']) ?>">
                <div class="flex items-center gap-5">
                    <p class="text-[#8F8F8F]">Все статьи</p>
                    <img src="<?= Url::to('@web/images/chevron-right.png') ?>" alt="Еще">
                </div>
            </a>
        </div>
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