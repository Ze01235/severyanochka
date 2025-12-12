<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;

$this->params['breadcrumbs'][] = ['label' => 'Корзина', 'url' => ['cart/index']];
$this->params['breadcrumbs'][] = ['label' => 'Оформление заказа'];
$this->title = 'Оформление заказа';
?>

<div class="container-fluid lg:px-40 md:px-6 px-4 w-full">
    <div class="pt-20 flex flex-col gap-15">
        <h1 class="font-bold text-6xl">Оформление заказа</h1>

        <div class="flex flex-col md:grid md:grid-cols-8 lg:grid lg:grid-cols-8 lg:gap-10 gap-5 flex flex-col">
            <div class="lg:col-span-6 col-span-5 flex flex-col">
                <?php $form = ActiveForm::begin([
                    'id' => 'checkout-form',
                ]); ?>

                <div class="mb-10">
                    <h2 class="text-4xl font-bold mb-4">Куда</h2>
                    <div class="grid grid-cols-4 md:grid-cols-5 lg:grid-cols-9 gap-5 md:gap-10 lg:gap-10 flex items-end">
                        <?= $form->field($order, 'locality', [
                            'options' => ['class' => 'col-span-4 md:col-span-2 lg:col-span-2']
                        ])->textInput([
                            'class' => 'w-full bg-white border border-[#BFBFBF] rounded px-3 py-2'
                        ])->label('Населенный пункт', ['class' => 'break-all text-[#8F8F8F]']) ?>

                        <?= $form->field($order, 'street', [
                            'options' => ['class' => 'col-span-4 md:col-span-3 lg:col-span-2']
                        ])->textInput([
                            'class' => 'w-full bg-white border border-[#BFBFBF] rounded px-3 py-2'
                        ])->label('Улица', ['class' => 'break-all text-[#8F8F8F]']) ?>


                            <?= $form->field($order, 'house')->textInput([
                                'class' => 'w-full bg-white border border-[#BFBFBF] rounded px-3 py-2'
                            ])->label('Дом', ['class' => 'break-all text-[#8F8F8F]']) ?>

                            <?= $form->field($order, 'apartment', [
                                'options' => ['class' => 'col-span-1 md:col-span-2 lg:col-span-2']
                            ])->textInput([
                                'class' => 'w-full bg-white border border-[#BFBFBF] rounded px-3 py-2'
                            ])->label('Квартира', ['class' => 'break-all text-[#8F8F8F]']) ?>


                        <?= $form->field($order, 'additionally', [
                            'options' => ['class' => 'col-span-2 md:col-span-2 lg:col-span-2']
                        ])->textInput([
                            'class' => 'w-full bg-white border border-[#BFBFBF] rounded px-3 py-2'
                        ])->label('Дополнительно', ['class' => 'break-all text-[#8F8F8F]']) ?>
                    </div>
                </div>

                <div class="mb-5">
                    <h2 class="text-4xl font-bold mb-4">Когда</h2>
                    <div class="flex flex-col gap-10 md:grid md:grid-cols-4 lg:grid lg:grid-cols-4 ">
                        <?= $form->field($order, 'date_of_order', [
                            'options' => ['class' => 'md:col-span-1 lg:col-span-2']
                        ])->input('date', [
                            'class' => 'w-full bg-white border border-[#BFBFBF] rounded px-3 py-2',
                            'min' => date('Y-m-d')
                        ])->label('Дата доставки', ['class' => 'text-[#8F8F8F]']) ?>

                        <div class="md:col-span-3 lg:col-span-2">
                            <?= Html::label('Время', null, ['class' => 'text-[#8F8F8F] block mb-2']) ?>

                            <div class="grid grid-cols-3 gap-2">
                                <?php
                                $timeIntervals = \app\models\Order::getTimeIntervals();
                                foreach ($timeIntervals as $index => $interval):
                                    $id = 'time_' . $index;
                                    $checked = ($order->time_of_order == $interval) ? 'checked' : '';
                                    ?>
                                    <div class="relative">
                                        <input type="radio"
                                               id="<?= $id ?>"
                                               name="Order[time_of_order]"
                                               value="<?= Html::encode($interval) ?>"
                                               class="hidden peer"
                                            <?= $checked ?>>

                                        <label for="<?= $id ?>"
                                               class="flex items-center justify-center cursor-pointer rounded px-1 py-2 text-[#606060] bg-[#F3F2F1] hover:bg-[#70C05B] hover:text-white peer-checked:bg-[#70C05B] peer-checked:text-white transition-colors duration-300 h-full">
                                            <p class="text-center"><?= Html::encode($interval) ?></p>
                                        </label>
                                    </div>
                                <?php endforeach; ?>
                            </div>

                            <?= Html::error($order, 'time_of_order', ['class' => 'text-sm mt-1']) ?>
                        </div>
                    </div>
                </div>

                <?= $form->field($order, 'payment_method')->hiddenInput(['id' => 'payment-method-input'])->label(false) ?>

                <?php ActiveForm::end(); ?>
            </div>

            <div class="lg:col-span-2 md:col-span-3 flex flex-col gap-5">
                <?php if ($card && $cardBalance > 0): ?>
                    <label class="flex items-center gap-3 cursor-pointer group">
                        <?= Html::checkbox('use_bonus', false, [
                            'id' => 'use-bonus',
                            'class' => 'hidden',
                            'data-balance' => $cardBalance
                        ]) ?>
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
                        <p class="font-semibold text-[#FF6633]" id="bonus-discount-value">-0 ₽</p>
                    </div>
                </div>
                <div class="bg-[#F3F2F1] h-[2px] w-full"></div>
                <div class="flex flex-col gap-3">
                    <div class="flex justify-between items-center">
                        <p class="text-[#8F8F8F]">Итог</p>
                        <p class="font-semibold text-2xl" id="total-sum"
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
                <div class="flex flex-col gap-5">
                    <button type="button" onclick="submitWithPayment(1)"
                            class="btn-primary w-full text-2xl py-3 rounded hover:opacity-90 transition">
                        Оплатить на сайте
                    </button>

                    <button type="button" onclick="submitWithPayment(2)"
                            class="bg-[#70C05B] text-white w-full text-xl py-3 rounded hover:bg-[#5DA84B] transition cursor-pointer">
                        Оплатить при получении
                    </button>
                </div>

            </div>

        </div>
    </div>
</div>

<script>
    function submitWithPayment(method) {
        document.getElementById('payment-method-input').value = method;

        document.getElementById('checkout-form').submit();
    }

    document.addEventListener('DOMContentLoaded', function () {
        const useBonusCheckbox = document.getElementById('use-bonus');
        const totalSumElement = document.getElementById('total-sum');
        const bonusDiscountRow = document.getElementById('bonus-discount-row');
        const bonusDiscountValue = document.getElementById('bonus-discount-value');
        const subtotalElement = document.getElementById('subtotal');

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
            });
        }

        const form = document.getElementById('checkout-form');
        form.addEventListener('submit', function (e) {
            const dateField = document.querySelector('input[name="Order[date_of_order]"]');
            const timeField = document.querySelector('select[name="Order[time_of_order]"]');
            const paymentFields = document.querySelectorAll('input[name="Order[payment_method]"]');

            if (!dateField.value) {
                e.preventDefault();
                alert('Пожалуйста, выберите дату доставки');
                dateField.focus();
                return false;
            }

            if (!timeField.value) {
                e.preventDefault();
                alert('Пожалуйста, выберите время доставки');
                timeField.focus();
                return false;
            }

            let paymentSelected = false;
            paymentFields.forEach(field => {
                if (field.checked) paymentSelected = true;
            });

            if (!paymentSelected) {
                e.preventDefault();
                alert('Пожалуйста, выберите способ оплаты');
                return false;
            }

            return true;
        });
    });
</script>