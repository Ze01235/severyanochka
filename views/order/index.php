<?php

/**
 * @var $orders
 */

use app\models\ProductImage;
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Заказы';
$this->params['breadcrumbs'][] = ['label' => 'Заказы', 'url' => ['order/index']];
?>
<div class="container-fluid lg:px-40 md:px-6 px-4 w-full">
    <div class="pt-20 flex flex-col gap-10">
        <h2 class="font-bold text-6xl text-[#414141]">Заказы</h2>
        <div class="absolute rounded font-normal text-white text-base bg-[#FF6633] py-1 px-2 ms-60 -translate-y-1/2">
            <?= Html::encode(count($orders)) ?>
        </div>

        <?php if (!$orders): ?>
            <p>У вас нет заказов</p>
        <?php else: ?>
            <?php foreach ($orders as $order): ?>
                <div class="pt-20 flex flex-col gap-10 order-container" data-order-id="<?= $order->id ?>">
                    <div class="flex justify-between items-start">
                        <div class="flex items-start flex-col gap-3 md:flex-row md:gap-5 lg:flex-row lg:gap-10">
                            <h2 class="font-bold text-3xl text-[#414141]">
                                <?= Yii::$app->formatter->asDate($order->date_of_order) ?>
                                <?= Html::encode($order->time_of_order) ?>
                            </h2>
                            <div class="rounded text-[#606060] <?= $order->getClassStatus() ?> px-4 py-2">
                                <?= $order->getStatus() ?>
                            </div>
                        </div>
                        <p class="text-3xl"><?= Html::encode($order->price) ?> ₽</p>
                    </div>

                    <div class="grid lg:grid-cols-4 md:grid-cols-3 grid-cols-2 lg:gap-10 md:gap-10 gap-5">
                        <?php
                        $items = $order->cart->cartItems;
                        $totalItems = count($items);
                        $counter = 0;
                        foreach ($items as $item):
                            $counter++;
                            ?>

                            <div class="shadow-[1px_2px_4px_0px_#0000001A] rounded bg-white flex flex-col cursor-pointer transition duration-300 ease-in-out hover:shadow-[4px_8px_16px_0px_#FF663333] h-full
                                        <?= $counter > 4 ? 'extra-item-' . $order->id . ' hidden' : '' ?>">
                                <a href="<?= Url::to(['product/view', 'id' => $item->product->id]) ?>">
                                    <?php $img = ProductImage::find()->where(['product_id' => $item->product->id])->andWhere(['is_main' => 1])->one();
                                    $averageRating = $item->product->getAverageRating();
                                    ?>
                                    <div class="card-img p-2 h-55 w-full rounded-t flex items-start justify-start"
                                         style="background-image: url('<?= Url::to('@web/images/' . $img->img) ?>')">
                                        <?php if ($item->product->price_discount): ?>
                                            <div class="bg-[#FFFFFFCC] py-2 px-3 rounded flex items-center gap-1">
                                                <img src="<?= Url::to('@web/images/shopping-cart-dark.png') ?>"
                                                     alt="Количество товара">
                                                <p class="font-semibold text-xl"><?= Html::encode($item->quantity) ?></p>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="flex flex-col justify-between h-full p-2">
                                        <?php if ($item->product->price_discount == null): ?>
                                            <div class="flex justify-between items-center mb-2">
                                                <p class="text-xl text-[#606060]"><?= number_format($item->product->price, 2, ',', ' ') ?>
                                                    ₽</p>
                                            </div>
                                        <?php else: ?>
                                            <div class="flex justify-between items-center mb-2">
                                                <div class="gap-3">
                                                    <p class="font-bold text-xl"><?= number_format($item->product->price_discount, 2, ',', ' ') ?>
                                                        ₽</p>
                                                    <p class="text-[#BFBFBF]">С картой</p>
                                                </div>
                                                <div class="gap-3">
                                                    <p class="text-xl text-[#606060]"><?= number_format($item->product->price, 2, ',', ' ') ?>
                                                        ₽</p>
                                                    <p class="text-[#BFBFBF]">Обычная</p>
                                                </div>
                                            </div>
                                        <?php endif; ?>

                                        <p class="text-[#414141] text-lg"><?= Html::encode($item->product->title) ?></p>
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
                                            <a href="<?= Url::to(['cart/add', 'id' => $item->product->id]) ?>"
                                               class="w-full bg-white border border-[#70C05B] rounded text-[#70C05B] py-2 text-center cursor-pointer transition duration-300 ease-in-out hover:text-white hover:bg-[#FF6633] hover:border-[#FF6633]">
                                                В корзину
                                            </a>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <?php if ($totalItems > 4): ?>
                        <div class="flex justify-center items-center">
                            <button type="button" onclick="toggleItems(<?= $order->id ?>)"
                                    class="toggle-btn-<?= $order->id ?> rounded text-[#606060] bg-[#F3F2F1] flex items-center gap-5 px-4 py-2 cursor-pointer hover:bg-gray-200">
                                <img src="<?= Url::to(['@web/images/eye.png']) ?>" alt="Посмотреть">
                                Просмотреть заказ
                            </button>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>


<script>
    function toggleItems(orderId) {
        const items = document.querySelectorAll('.extra-item-' + orderId);
        const btn = document.querySelector('.toggle-btn-' + orderId);

        if (!items.length) return;

        items.forEach(item => {
            item.classList.toggle('hidden');
        });

        if (btn.textContent.includes('Просмотреть')) {
            btn.innerHTML = `
            <img src="<?= Url::to(['@web/images/eye.png']) ?>" alt="Скрыть">
            Скрыть товары
        `;
        } else {
            btn.innerHTML = `
            <img src="<?= Url::to(['@web/images/eye.png']) ?>" alt="Посмотреть">
            Просмотреть заказ
        `;
        }
    }
</script>