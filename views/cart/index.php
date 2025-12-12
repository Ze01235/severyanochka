<?php

/**
 * @var $cart
 * @var $cartItems
 * @var $card
 * @var $hasCard
 * @var $totalWithoutDiscount
 * @var $totalWithDiscount
 * @var $total
 * @var $discount
 * @var $totalBonus
 * @var $cardBalance
 * @var $minOrderSum
 */

use app\models\ProductImage;
use yii\helpers\Html;
use yii\helpers\Url;

$this->params['breadcrumbs'][] = ['label' => 'Корзина', 'url' => ['cart/index']];
$this->title = 'Корзина';
?>
<div class="container-fluid lg:px-40 md:px-6 px-4 w-full">
    <div class="pt-20 flex flex-col gap-15">
        <div class="flex items-start">
            <h1 class="font-bold text-6xl">Корзина</h1>
            <div
                    class="absolute rounded font-normal text-white text-base bg-[#FF6633] py-1 px-2 ms-70 -translate-y-1/2">
                <?= Html::encode(count($cartItems)) ?>
            </div>
        </div>

        <div class="flex flex-col gap-5 w-full">
            <?php if ($cartItems): ?>
                <a href="<?= Url::to(['cart/remove']) ?>" class="text-[#FF6633]">Удалить все</a>
            <?php endif; ?>

            <div class="flex flex-col md:grid md:grid-cols-8 lg:grid lg:grid-cols-8 lg:gap-10 gap-5 flex flex-col">
                <div class="lg:col-span-6 col-span-5 flex flex-col gap-5">
                    <?php if (!$cartItems): ?>
                        <p>У вас пока нет товаров в корзине</p>
                    <?php else: ?>
                        <?php foreach ($cartItems as $item): ?>
                            <div
                                    class="grid grid-cols-6 lg:grid-cols-6 md:grid-cols-4 bg-white pb-3 gap-5 rounded shadow-[1px_2px_4px_0px_#0000001A]">
                                <?php $img = ProductImage::find()->where(['product_id' => $item->product_id])->one(); ?>
                                <img src="<?= Url::to('@web/images/' . $img->img) ?>"
                                     alt="<?= Html::encode($item->product_id) ?>"
                                     class="shadow-[1px_2px_4px_0px_#0000001A] w-25 rounded">

                                <div class="col-span-5 md:col-span-2 lg:col-span-3  flex flex-col justify-between gap-3 pt-2">
                                    <p class="text-xl"><?= Html::encode($item->product->title) ?></p>
                                    <?php if (!$item->product->price_discount): ?>
                                        <p><span class="font-semibold">44,50 ₽</span> за шт.</p>
                                    <?php else: ?>
                                        <div class="flex items-start gap-2">
                                            <div class="flex flex-col gap-1">
                                                <p class="font-semibold">
                                                    <?= number_format($item->product->price_discount, 2, ',', ' ') ?> ₽
                                                </p>
                                                <p class="text-[#BFBFBF]">
                                                    С картой
                                                </p>
                                            </div>
                                            <div class="flex items-center flex-col gap-1">
                                                <p class="font-semibold text-[#606060]">
                                                    <?= number_format($item->product->price, 2, ',', ' ') ?> ₽
                                                </p>
                                                <p class="text-[#BFBFBF]">
                                                    Обычная
                                                </p>
                                            </div>
                                            <p class="text-[#606060]">за шт.</p>
                                            <div class="bg-[#FF6633] py-2 px-3 rounded text-white">
                                                -<?= round((1 - $item->product->price_discount / $item->product->price) * 100) ?>
                                                %
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <div class="pt-2 lg:flex lg:items-start hidden">
                                    <div class="rounded flex items-center gap-3 text-white bg-[#70C05B]  px-4 py-2">
                                        <a href="<?= Url::to(['cart/minus', 'id' => $item->id]) ?>">
                                            <img src="<?= Url::to('@web/images/minus.png') ?>" alt="Минус">
                                        </a>
                                        <p><?= Html::encode($item->quantity) ?></p>
                                        <a href="<?= Url::to(['cart/plus', 'id' => $item->id]) ?>">
                                            <img src="<?= Url::to('@web/images/plus.png') ?>" alt="Плюс">
                                        </a>
                                    </div>
                                </div>
                                <div class="flex flex-col text-end pt-2 pe-2 lg:block hidden">
                                    <?php if ($item->product->price_discount): ?>
                                        <p class="font-semibold text-xl"><?= Html::encode($item->product->price_discount * Html::encode($item->quantity)) ?>
                                            ₽</p>
                                        <p class="text-[#8F8F8F] line-through"><?= Html::encode($item->product->price * Html::encode($item->quantity)) ?> ₽</p>
                                    <?php else: ?>
                                        <p class="font-semibold text-xl"><?= Html::encode($item->product->price * Html::encode($item->quantity)) ?>
                                            ₽</p>
                                    <?php endif; ?>
                                </div>

                                <div class="col-span-6 flex justify-between items-center md:flex-col md:items-end md:justify-start md:col-span-1 lg:hidden px-3 pt-2">
                                    <div>
                                        <div class="rounded flex items-center gap-3 text-white bg-[#70C05B]  px-4 py-2">
                                            <a href="<?= Url::to(['cart/minus', 'id' => $item->id]) ?>">
                                                <img src="<?= Url::to('@web/images/minus.png') ?>" alt="Минус">
                                            </a>
                                            <p><?= Html::encode($item->quantity) ?></p>
                                            <a href="<?= Url::to(['cart/plus', 'id' => $item->id]) ?>">
                                                <img src="<?= Url::to('@web/images/plus.png') ?>" alt="Плюс">
                                            </a>
                                        </div>
                                    </div>
                                    <div class="flex flex-col text-end">
                                        <?php if ($item->product->price_discount): ?>
                                            <p class="font-semibold text-xl"><?= Html::encode($item->product->price_discount * Html::encode($item->quantity)) ?>
                                                ₽</p>
                                            <p class="text-[#8F8F8F] line-through"><?= Html::encode($item->product->price * Html::encode($item->quantity)) ?></p>
                                        <?php else: ?>
                                            <p class="font-semibold text-xl"><?= Html::encode($item->product->price * Html::encode($item->quantity)) ?>
                                                ₽</p>
                                        <?php endif; ?>
                                    </div>
                                </div>

                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <div class="lg:col-span-2 md:col-span-3 flex flex-col gap-5">
                    <?php if ($card && $cardBalance > 0): ?>
                        <label class="flex items-center gap-3 cursor-pointer group">
                            <input type="checkbox" id="use-bonus" class="hidden"
                                   data-balance="<?= Html::encode($cardBalance) ?>">
                            <div class="w-11 h-6 bg-gray-300 rounded-full relative transition-colors duration-200 group-has-[:checked]:bg-[#70C05B]">
                                <div class="absolute top-0.5 left-0.5 w-5 h-5 bg-white rounded-full shadow-[0px_2px_6px_0px_#00000026] transition-transform duration-200 group-has-[:checked]:translate-x-5">
                                </div>
                            </div>
                            <p class="text-[#414141]">Списать <?= Html::encode($cardBalance) ?> ₽</p>
                        </label>
                        <p class="text-[#8F8F8F] text-sm">На карте накоплено <?= Html::encode($cardBalance) ?> ₽</p>
                        <div class="bg-[#F3F2F1] h-[2px] w-full"></div>
                    <?php endif; ?>
                    <div class="flex flex-col gap-3">
                        <div class="flex justify-between items-center">
                            <p class="text-[#8F8F8F]"><?= Html::encode(count($cartItems)) ?> товара</p>
                            <p class="text-[#8F8F8F]"><?= number_format($totalWithoutDiscount, 2, ',', ' ') ?> ₽</p>
                        </div>
                        <?php if ($hasCard && $discount > 0): ?>
                            <div class="flex justify-between items-center">
                                <p class="text-[#8F8F8F]">Скидка по карте</p>
                                <p class="font-semibold text-[#FF6633]">-<?= number_format($discount, 2, ',', ' ') ?>
                                    ₽</p>
                            </div>
                        <?php endif; ?>
                        <div class="flex justify-between items-center" id="bonus-discount-row" style="display: none;">
                            <p class="text-[#8F8F8F]">Списано бонусов</p>
                            <p class="font-semibold text-[#70C05B]" id="bonus-discount-value">-0 ₽</p>
                        </div>
                    </div>
                    <div class="bg-[#F3F2F1] h-[2px] w-full"></div>
                    <div class="flex flex-col gap-3">
                        <div class="flex justify-between items-center">
                            <p class="text-[#8F8F8F]">Итог</p>
                            <p class="font-semibold text-xl" id="total-sum"
                               data-base-total="<?= $total ?>"><?= number_format($total, 2, ',', ' ') ?> ₽</p>
                        </div>
                        <?php if ($totalBonus > 0 && $card): ?>
                            <div class="flex items-center justify-center gap-3">
                                <img src="<?= Url::to('@web/images/smile.png ') ?>" alt="Бонусы">
                                <p class="text-[#70C05B] ">Вы получаете <span
                                            class="font-semibold"><?= Html::encode($totalBonus) ?> бонусов</span></p>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="flex flex-col items-center gap-3">
                        <div id="min-order-warning" class="rounded text-white px-2 py-1 bg-[#D80000]"
                             <?php if ($total >= $minOrderSum): ?>style="display: none;"<?php endif; ?>>
                            Минимальная сумма заказа <?= Html::encode($minOrderSum) ?>р
                        </div>
                        <?php if ($total >= $minOrderSum): ?>
                            <button id="checkout-btn"
                                    class="btn-primary text-2xl rounded py-2 w-full text-center">
                                Оформить заказ
                            </button>
                        <?php else: ?>
                            <button id="checkout-btn"
                                    class="text-2xl rounded text-[#FF6633] bg-[#FCD5BA] py-2 w-full text-center cursor-not-allowed"
                                    disabled>
                                Оформить заказ
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const useBonusCheckbox = document.getElementById('use-bonus');
        const totalSumElement = document.getElementById('total-sum');
        const bonusDiscountRow = document.getElementById('bonus-discount-row');
        const bonusDiscountValue = document.getElementById('bonus-discount-value');
        const minOrderWarning = document.getElementById('min-order-warning');
        const checkoutBtn = document.getElementById('checkout-btn');
        const minOrderSum = <?= $minOrderSum ?>;

        if (useBonusCheckbox) {
            useBonusCheckbox.addEventListener('change', function () {
                const baseTotal = parseFloat(totalSumElement.dataset.baseTotal);
                const bonusBalance = parseFloat(this.dataset.balance);
                let finalTotal = baseTotal;
                let usedBonus = 0;

                if (this.checked) {
                    usedBonus = Math.min(bonusBalance, baseTotal);
                    finalTotal = baseTotal - usedBonus;

                    bonusDiscountRow.style.display = 'flex';
                    bonusDiscountValue.textContent = '-' + usedBonus.toLocaleString('ru-RU', {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    }).replace('.', ',') + ' ₽';
                } else {
                    bonusDiscountRow.style.display = 'none';
                }

                totalSumElement.textContent = finalTotal.toLocaleString('ru-RU', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                }).replace('.', ',') + ' ₽';

                if (baseTotal < minOrderSum) {
                    minOrderWarning.style.display = 'block';
                    checkoutBtn.disabled = true;
                    checkoutBtn.className = 'text-2xl rounded text-[#FF6633] bg-[#FCD5BA] py-2 w-full text-center';
                } else {
                    minOrderWarning.style.display = 'none';
                    checkoutBtn.disabled = false;
                    checkoutBtn.className = 'text-2xl rounded text-white bg-[#70C05B] py-2 w-full text-center';
                }
            });
        }
    });

    document.addEventListener('DOMContentLoaded', function () {
        const checkoutBtn = document.getElementById('checkout-btn');

        if (checkoutBtn) {
            checkoutBtn.addEventListener('click', function () {
                if (!this.disabled) {
                    window.location.href = '<?= Url::to(['cart/checkout']) ?>';
                }
            });
        }
    });
</script>