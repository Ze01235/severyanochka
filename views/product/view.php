<?php

/**
 * @var $product
 * @var $productMainImage
 * @var $productImages
 * @var $recommendedProducts
 * @var $comments
 * @var $discountProducts
 * @var $model
 */

use app\models\ProductImage;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;

$averageRating = $product->getAverageRating();
$ratingCount = $product->getRatingCount();

$this->params['breadcrumbs'][] = ['label' => 'Каталог', 'url' => ['product/categories']];
$this->params['breadcrumbs'][] = ['label' => $product->category->title, 'url' => ['product/category', 'id' => $product->category->id]];
$this->params['breadcrumbs'][] = ['label' => $product->title, 'url' => ['product/view', 'id' => $product->id]];
$this->title = $product->title;
?>

<div class="container-fluid lg:px-40 md:px-6 px-4 w-full">
    <div class="pt-20 flex flex-col gap-10">
        <h2 class="font-bold text-3xl"><?= Html::encode($product->title) ?>, <?= Html::encode($product->country) ?>
            , <?= Html::encode($product->weight) ?></h2>
        <div class="flex items-center gap-5">
            <p>арт. <?= Html::encode($product->article) ?></p>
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
            <a href="#comments" class="underline"><?= $ratingCount ?> отзыва</a>
            <button onclick="sharePage()" class="flex items-center gap-2 px-4 py-2 cursor-pointer">
                <img src="<?= Url::to('@web/images/share.png') ?>" alt="Поделиться" class="w-5 h-5">
                <span class="text-[#757371]">Поделиться</span>
            </button>
        </div>

        <div class="grid lg:grid-cols-8 md:grid-cols-8 gap-10 w-full">
            <div class="lg:col-span-4 md:col-span-4 flex gap-5">
                <div class="flex flex-col gap-5">
                    <?php foreach ($productImages as $productImage): ?>
                        <div class="w-16 h-25 bg-white rounded cursor-pointer shadow-[1px_2px_4px_0px_#0000001A]">
                            <img src="<?= Url::to('@web/images/' . $productImage->img) ?>"
                                 alt="<?= Html::encode($product->title) ?>"
                                 class="w-full h-full object-contain rounded">
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="flex-1">
                    <div class="bg-white rounded-lg py-20 shadow-[1px_2px_4px_0px_#0000001A]">
                        <img id="mainImage" src="<?= Url::to('@web/images/' . $productMainImage->img) ?>"
                             alt="Основное изображение товара"
                             class="w-full h-auto max-h-105 object-contain">
                    </div>
                </div>
            </div>

            <div class="lg:col-span-3 md:col-span-4 flex flex-col gap-5">
                <?php if ($product->price_discount == null): ?>
                    <div class="flex justify-between items-end mb-2">
                        <div>
                            <p class="text-2xl text-[#606060]"><?= number_format($product->price, 2, ',', ' ') ?> ₽</p>
                            <p class="text-[#BFBFBF]">Обычная цена</p>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="flex justify-between items-center mb-2">
                        <div>
                            <p class="text-2xl text-[#606060]"><?= number_format($product->price, 2, ',', ' ') ?> ₽</p>
                            <p class="text-[#BFBFBF]">Обычная цена</p>
                        </div>
                        <div class="flex flex-col items-end">
                            <p class="font-bold text-4xl"><?= number_format($product->price_discount, 2, ',', ' ') ?>
                                ₽</p>
                            <div class="text-[#BFBFBF] flex items-center gap-3">
                                С картой северяночки
                                <div class="relative inline-block group">
                                    <img src="<?= Url::to('@web/images/info.png') ?>" alt="Информация"
                                         class="cursor-help">
                                    <div
                                            class="absolute left-1/2 -translate-x-1/2 bottom-full mb-2 w-72 p-4 bg-white rounded-xl shadow-2xl border border-gray-100 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50">
                                        <h4 class="font-semibold text-[#414141] mb-2">Карта "Северяночка"</h4>
                                        <p class="text-sm text-[#757371] leading-relaxed">
                                            Исопользуйте карту и получите специальную цену.
                                            Действует на все товары с соответствующей отметкой.
                                        </p>
                                        <div
                                                class="absolute top-full left-1/2 -translate-x-1/2 border-8 border-transparent border-t-white">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <a href="<?= Url::to(['cart/add', 'id' => $product->id]) ?>" class="btn-primary rounded flex items-center text-white text-xl py-3 px-4 w-full">
                    <img src="<?= Url::to('@web/images/shopping-cart-white.png') ?>" alt="В корзину" class="w-8 h-8">
                    <span class="flex-1 text-center text-2xl">В корзину</span>
                </a>

                <div class="flex items-center justify-center gap-3">
                    <img src="<?= Url::to('@web/images/smile.png') ?>" alt="Бонусы">
                    <p class="text-[#70C05B] ">Вы получаете <span
                                class="font-semibold"><?= Html::encode($product->bonus) ?> бонусов</span></p>
                </div>

                <a href="<?= Url::to(['notification/add', 'id' => $product->id]) ?>">
                    <div class="flex items-center justify-center gap-3">
                        <img src="<?= Url::to('@web/images/bell-off.png') ?>" alt="Уведомления">
                        <p class="text-[#606060]">Уведомить о снижении цены</p>
                    </div>
                </a>

                <table class="w-full">
                    <tr class="bg-[#F3F2F1]">
                        <td class="py-2 px-4">Бренд</td>
                        <td class="py-2 px-4 font-semibold"><?= Html::encode($product->brand) ?></td>
                    </tr>
                    <tr>
                        <td class="py-2 px-4">Страна производителя</td>
                        <td class="py-2 px-4 font-semibold"><?= Html::encode($product->country) ?></td>
                    </tr>
                    <tr class="bg-[#F3F2F1]">
                        <td class="py-2 px-4">Упаковка</td>
                        <td class="py-2 px-4 font-semibold"><?= Html::encode($product->weight) ?></td>
                    </tr>
                </table>
            </div>

            <div class="hidden lg:flex lg:flex-col lg:block gap-4 max-h-105">
                <p class="text-[#606060] md:text-xl">Похожие</p>
                <?php if (!$recommendedProducts): ?>
                    <p>Товары не найдены</p>
                <?php else:
                    foreach ($recommendedProducts as $recommendedProduct): ?>
                        <?php $img = ProductImage::find()->where(['product_id' => $recommendedProduct->id])->andWhere(['is_main' => 1])->one(); ?>
                        <div class="bg-white rounded pb-2 flex flex-col justify-center gap-3 shadow-[1px_2px_4px_0px_#0000001A]">
                            <a href="<?= Url::to(['product/view', 'id' => $recommendedProduct->id]) ?>">
                                <img src="<?= Url::to('@web/images/' . $img->img) ?>"
                                     alt="<?= $recommendedProduct->title ?>"
                                     class="px-5 m-auto object-contain">
                                <p class="font-semibold ps-3"><?= number_format($recommendedProduct->price, 2, ',', ' ') ?>
                                    ₽</p>
                            </a>
                        </div>
                    <?php endforeach;
                endif; ?>
            </div>
        </div>

        <div class="flex flex-col lg:hidden w-full">
            <p class="text-[#606060] md:text-xl">Похожие</p>
            <div class="grid grid-cols-4 gap-4 max-h-105">
                <?php if (!$recommendedProducts): ?>
                    <p>Товары не найдены</p>
                <?php else:
                    foreach ($recommendedProducts as $recommendedProduct): ?>
                        <?php $img = ProductImage::find()->where(['product_id' => $recommendedProduct->id])->andWhere(['is_main' => 1])->one(); ?>
                        <div class="bg-white rounded pb-2 flex flex-col justify-center gap-3 shadow-[1px_2px_4px_0px_#0000001A]">
                            <a href="<?= Url::to(['product/view', 'id' => $recommendedProduct->id]) ?>">
                                <img src="<?= Url::to('@web/images/' . $img->img) ?>"
                                     alt="<?= $recommendedProduct->title ?>"
                                     class="px-5 m-auto object-contain">
                                <p class="font-semibold ps-3"><?= number_format($recommendedProduct->price, 2, ',', ' ') ?>
                                    ₽</p>
                            </a>

                        </div>
                    <?php endforeach;
                endif; ?>
            </div>
        </div>

        <div class="pt-20 flex flex-col gap-10">
            <div class="flex justify-between items-center">
                <h2 class="font-bold text-4xl text-[#414141]">С этим товаром покупают</h2>
            </div>
            <?php if (!$recommendedProducts): ?>
                <p class="m-auto">Товары не найдены</p>
            <?php else: ?>
                <div class="grid lg:grid-cols-4 md:grid-cols-3 grid-cols-2 lg:gap-10 md:gap-10 gap-5">
                    <?php foreach ($recommendedProducts as $index => $recommendedProduct): ?>
                        <?php
                        $displayClass = '';

                        if ($index == 3) {
                            $displayClass = 'block md:hidden lg:block';
                        }
                        ?>
                        <div class="<?= $displayClass ?>">
                            <div
                                    class="shadow-[1px_2px_4px_0px_#0000001A] rounded bg-white flex flex-col cursor-pointer transition duration-300 ease-in-out hover:shadow-[4px_8px_16px_0px_#FF663333] h-full">
                                <a href="<?= Url::to(['product/view', 'id' => $recommendedProduct->id]) ?>">
                                    <?php $img = ProductImage::find()->where(['product_id' => $recommendedProduct->id])->andWhere(['is_main' => 1])->one();
                                    $averageRating = $product->getAverageRating();
                                    ?>
                                    <div class="card-img p-2 h-55 w-full rounded-t flex items-end justify-start"
                                         style="background-image: url('<?= Url::to('@web/images/' . $img->img) ?>')">
                                        <?php if ($recommendedProduct->price_discount): ?>
                                            <div class="bg-[#FF6633] py-2 px-3 rounded text-white">
                                                -<?= round((1 - $recommendedProduct->price_discount / $recommendedProduct->price) * 100) ?>
                                                %
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="flex flex-col justify-between h-full p-2">
                                        <?php if ($recommendedProduct->price_discount == null): ?>
                                            <div class="flex justify-between items-center mb-2">
                                                <p class="text-xl text-[#606060]"><?= number_format($recommendedProduct->price, 2, ',', ' ') ?>
                                                    ₽</p>
                                            </div>
                                        <?php else: ?>
                                            <div class="flex justify-between items-center mb-2">
                                                <div class="gap-3">
                                                    <p class="font-bold text-xl"><?= number_format($recommendedProduct->price_discount, 2, ',', ' ') ?>
                                                        ₽</p>
                                                    <p class="text-[#BFBFBF]">С картой</p>
                                                </div>
                                                <div class="gap-3">
                                                    <p class="text-xl text-[#606060]"><?= number_format($recommendedProduct->price, 2, ',', ' ') ?>
                                                        ₽</p>
                                                    <p class="text-[#BFBFBF]">Обычная</p>
                                                </div>
                                            </div>
                                        <?php endif; ?>

                                        <p class="text-[#414141] text-lg"><?= Html::encode($recommendedProduct->title) ?></p>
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
                                            <a href="<?= Url::to(['cart/add', 'id' => $recommendedProduct->id]) ?>"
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

        <div class="pt-20 flex flex-col gap-10" id="comments">
            <h2 class="font-bold text-4xl text-[#414141]">Отзывы</h2>
            <div class="flex flex-col md:grid md:grid-cols-8 lg:grid lg:grid-cols-8 gap-10">
                <div class="col-span-2 flex flex-col gap-3 max-w-50">
                    <div class="flex items-center gap-3">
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
                        <p class="font-semibold"><?= Html::encode($averageRating) ?> из 5</p>
                    </div>
                    <div class="flex flex-col gap-1">
                        <div class="flex items-center gap-3">
                            <p>5</p>
                            <div class="product-rating">
                                <div class="average-rating">
                                        <span class="rating-stars">
                                            <span class="star full">★</span>
                                            <span class="star full">★</span>
                                            <span class="star full">★</span>
                                            <span class="star full">★</span>
                                            <span class="star full">★</span>
                                        </span>
                                </div>
                            </div>
                            <p><?= Html::encode($product->getFiveStarRating()) ?></p>
                        </div>
                        <div class="flex items-center gap-3">
                            <p>4</p>
                            <div class="product-rating">
                                <div class="average-rating">
                                        <span class="rating-stars">
                                            <span class="star full">★</span>
                                            <span class="star full">★</span>
                                            <span class="star full">★</span>
                                            <span class="star full">★</span>
                                            <span class="star ">★</span>
                                        </span>
                                </div>
                            </div>
                            <p><?= Html::encode($product->getFourStarRating()) ?></p>
                        </div>
                        <div class="flex items-center gap-3">
                            <p>3</p>
                            <div class="product-rating">
                                <div class="average-rating">
                                        <span class="rating-stars">
                                            <span class="star full">★</span>
                                            <span class="star full">★</span>
                                            <span class="star full">★</span>
                                            <span class="star ">★</span>
                                            <span class="star ">★</span>
                                        </span>
                                </div>
                            </div>
                            <p><?= Html::encode($product->getThreeStarRating()) ?></p>
                        </div>
                        <div class="flex items-center gap-3">
                            <p>2</p>
                            <div class="product-rating">
                                <div class="average-rating">
                                        <span class="rating-stars">
                                            <span class="star full">★</span>
                                            <span class="star full">★</span>
                                            <span class="star ">★</span>
                                            <span class="star ">★</span>
                                            <span class="star ">★</span>
                                        </span>
                                </div>
                            </div>
                            <p><?= Html::encode($product->getTwoStarRating()) ?></p>
                        </div>
                        <div class="flex items-center gap-3">
                            <p>1</p>
                            <div class="product-rating">
                                <div class="average-rating">
                                        <span class="rating-stars">
                                            <span class="star full">★</span>
                                            <span class="star ">★</span>
                                            <span class="star ">★</span>
                                            <span class="star ">★</span>
                                            <span class="star ">★</span>
                                        </span>
                                </div>
                            </div>
                            <p><?= Html::encode($product->getOneStarRating()) ?></p>
                        </div>
                    </div>
                </div>

                <div class="col-span-4 flex flex-col gap-10">
                    <?php if (!$comments): ?>
                        <p>Пока нет комментариев</p>
                    <?php else:
                        foreach ($comments as $comment): ?>

                            <div class="w-full flex flex-col gap-1">
                                <div class="flex items-center gap-3">
                                    <div class="rounded-full border border-[#F3F2F1] p-2">
                                        <img src="<?= Url::to('@web/images/user.png') ?>" alt="Пользователь">
                                    </div>
                                    <p class="text-xl"><?= Html::encode($comment->user->first_name) ?></p>
                                </div>
                                <div class="flex items-center gap-3">
                                    <div class="product-rating">
                                        <div class="average-rating">
                                            <span class="rating-stars">
                                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                                    <span class="star <?= $i <= $comment->rating ? 'full' : '' ?>">★</span>
                                                <?php endfor; ?>
                                            </span>
                                        </div>
                                    </div>
                                    <p class="text-sm text-[#8F8F8F]"><?= Yii::$app->formatter->asDate($comment->created_at) ?></p>
                                </div>
                                <p><?= Html::encode($comment->text) ?></p>
                            </div>
                        <?php endforeach;
                    endif; ?>

                    <?php if (!Yii::$app->user->isGuest):
                        $form = ActiveForm::begin() ?>
                        <div class="flex flex-col items-start gap-3">
                            <div class="flex items-center gap-3">
                                <label class="font-semibold">Ваша оценка</label>
                                <div class="star-rating flex items-center gap-1 mt-2 mb-2">
                                    <?php for ($i = 5; $i >= 1; $i--): ?>
                                        <input type="radio" id="star<?= $i ?>" name="CommentForm[rating]"
                                               value="<?= $i ?>"
                                            <?= (string)$model->rating === (string)$i ? 'checked' : '' ?>>
                                        <label for="star<?= $i ?>" title="<?= $i ?> звезд">★</label>
                                    <?php endfor; ?>
                                </div>
                                <?php if ($model->hasErrors('rating')): ?>
                                    <div class="error-message"><?= $model->getFirstError('rating') ?></div>
                                <?php endif; ?>
                            </div>
                            <?= $form->field($model, 'text')->textarea(['rows' => 3, 'placeholder' => 'Отзыв', 'class' => 'bg-white border border-[#BFBFBF] rounded p-2 w-100'])->label(false) ?>

                            <?= Html::submitButton('Отправить отзыв', ['class' => 'bg-[#FCD5BA] px-4 py-2 text-[#FF6633] text-xl rounded']) ?>
                        </div>
                        <?php ActiveForm::end();
                    endif; ?>
                </div>
            </div>
        </div>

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
                    <?php foreach ($discountProducts

                                   as $index => $product): ?>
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
                                                    <p class="font-bold text-xl"><?= number_format($product->price, 2, ',', ' ') ?>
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
    </div>
</div>


<script>
    function sharePage() {
        if (navigator.share) {
            navigator.share({
                title: document.title,
                text: 'Посмотрите это:',
                url: window.location.href,
            })
                .then(() => console.log('Успешно поделились'))
                .catch(error => console.log('Ошибка при отправке:', error));
        } else {
            copyToClipboard(window.location.href);
            alert('Ссылка скопирована в буфер обмена!');
        }
    }

    function copyToClipboard(text) {
        const textarea = document.createElement('textarea');
        textarea.value = text;
        document.body.appendChild(textarea);
        textarea.select();
        document.execCommand('copy');
        document.body.removeChild(textarea);
    }
</script>
