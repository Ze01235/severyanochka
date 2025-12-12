<?php

/**
 * @var $orders
 */

use app\models\ProductImage;
use yii\helpers\Html;
use yii\helpers\Url;

$this->params['breadcrumbs'][] = ['label' => 'Стол заказов', 'url' => ['admin/index']];
$this->title = 'Стол заказов';
?>

<div class="container-fluid lg:px-40 md:px-6 px-4 w-full">
    <div class="pt-20 flex flex-col gap-10">
        <div class="flex items-start">
            <h2 class="font-bold text-6xl text-[#414141]">Заказы</h2>
            <div
                    class="absolute rounded font-normal text-white text-base bg-[#FF6633] py-1 px-2 ms-60 -translate-y-1/2">
                <?= Html::encode(count($orders)) ?></div>
        </div>
        <div class="flex items-center gap-10">
            <div class="relative">
                <div class="rounded bg-[#F3F2F1] px-4 py-2 cursor-pointer" id="calendar-toggle">
                    <img src="<?= Url::to('@web/images/calendar.png') ?>" alt="Календарь">
                </div>

                <div class="absolute hidden bg-white shadow-lg rounded mt-2 p-4 z-10 min-w-[200px]"
                     id="calendar-dropdown">
                    <form method="get" action="">
                        <?php
                        $today = date('Y-m-d');
                        $dates = [];

                        for ($i = 7; $i >= 1; $i--) {
                            $date = date('Y-m-d', strtotime("-$i days"));
                            $dates[] = $date;
                        }

                        $dates[] = $today;

                        for ($i = 1; $i <= 7; $i++) {
                            $date = date('Y-m-d', strtotime("+$i days"));
                            $dates[] = $date;
                        }

                        foreach ($dates as $dateItem):
                            $dateFormatted = Yii::$app->formatter->asDate($dateItem, 'php:d F');
                            $isToday = $dateItem == $today;
                            $isSelected = $dateItem == $selectedDate;
                            $orderCount = $datesMap[$dateItem] ?? 0;
                            ?>
                            <label class="flex items-center justify-between gap-3 p-2 hover:bg-gray-100 cursor-pointer rounded <?= $isSelected ? 'bg-blue-50' : '' ?>">
                                <input type="radio" name="date" value="<?= $dateItem ?>"
                                       class="hidden"
                                       onchange="this.form.submit()"
                                    <?= $isSelected ? 'checked' : '' ?>>
                                <span class="<?= $isToday ? 'font-bold' : 'font-light' ?> <?= $isSelected ? 'text-blue-600' : 'text-[#606060]' ?>">
                            <?= $dateFormatted ?>
                        </span>
                                <?php if ($orderCount > 0): ?>
                                    <span class="rounded text-white bg-[#FF6633] py-1 px-2 text-xs">
                                <?= $orderCount ?>
                            </span>
                                <?php endif; ?>
                            </label>
                        <?php endforeach; ?>
                    </form>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <?php
                $todayCount = $datesMap[$today] ?? 0;
                $isTodaySelected = $selectedDate == $today;
                ?>
                <a href="?date=<?= $today ?>"
                   class="rounded <?= $isTodaySelected ? 'text-white bg-[#70C05B]' : 'text-[#606060] bg-[#F3F2F1]' ?> px-4 py-2 flex items-center gap-3 hover:opacity-90">
                    Сегодня
                    <?php if ($todayCount > 0): ?>
                        <span class="rounded text-white bg-[#FF6633] py-1 px-2"><?= $todayCount ?></span>
                    <?php endif; ?>
                </a>

                <?php
                $tomorrow = date('Y-m-d', strtotime('+1 day'));
                $tomorrowCount = $datesMap[$tomorrow] ?? 0;
                $isTomorrowSelected = $selectedDate == $tomorrow;
                ?>
                <a href="?date=<?= $tomorrow ?>"
                   class="rounded <?= $isTomorrowSelected ? 'text-white bg-[#70C05B]' : 'text-[#606060] bg-[#F3F2F1]' ?> px-4 py-2 flex items-center gap-3 hover:opacity-90">
                    Завтра
                    <?php if ($tomorrowCount > 0): ?>
                        <span class="rounded text-white bg-[#FF6633] py-1 px-2"><?= $tomorrowCount ?></span>
                    <?php endif; ?>
                </a>

                <?php
                $dayAfterTomorrow = date('Y-m-d', strtotime('+2 days'));
                $dayAfterCount = $datesMap[$dayAfterTomorrow] ?? 0;
                $isDayAfterSelected = $selectedDate == $dayAfterTomorrow;
                ?>
                <a href="?date=<?= $dayAfterTomorrow ?>"
                   class="rounded <?= $isDayAfterSelected ? 'text-white bg-[#70C05B]' : 'text-[#606060] bg-[#F3F2F1]' ?> px-4 py-2 flex items-center gap-3 hover:opacity-90">
                    <?= Yii::$app->formatter->asDate($dayAfterTomorrow, 'php:d M') ?>
                    <?php if ($dayAfterCount > 0): ?>
                        <span class="rounded text-white bg-[#FF6633] py-1 px-2"><?= $dayAfterCount ?></span>
                    <?php endif; ?>
                </a>
            </div>
        </div>

        <?php if (empty($orders)): ?>
            <div class="text-center py-20">
                <p class="text-xl">На <?= Yii::$app->formatter->asDate($selectedDate, 'long') ?> заказов нет</p>
            </div>
        <?php else: ?>
            <?php
            $ordersByTime = [];
            foreach ($orders as $order) {
                $time = $order->time_of_order ?? '00:00';
                if (!isset($ordersByTime[$time])) {
                    $ordersByTime[$time] = [];
                }
                $ordersByTime[$time][] = $order;
            }

            ksort($ordersByTime);
            ?>

            <div class="flex flex-col gap-10">
                <?php foreach ($ordersByTime as $time => $timeOrders): ?>
                    <div class="flex flex-col gap-5">
                        <div class="flex justify-between items-center">
                            <div class="flex items-center gap-5">
                                <img src="<?= Url::to('@web/images/clock.png') ?>" alt="Часы">
                                <h2 class="font-bold text-4xl text-[#414141]"><?= Html::encode($time) ?></h2>
                            </div>
                            <div class="flex items-center gap-5">
                                <img src="<?= Url::to('@web/images/check.png') ?>" alt="Выполнено">
                                <p class="text-3xl font-light"><?= count($timeOrders) ?> / <?= count($timeOrders) ?></p>
                            </div>
                        </div>

                        <?php
                        $addresses = [];
                        foreach ($timeOrders as $order) {
                            $address = $order->locality ?? 'Не указан';
                            if (!isset($addresses[$address])) {
                                $addresses[$address] = 0;
                            }
                            $addresses[$address]++;
                        }
                        ?>

                        <?php if (!empty($addresses)): ?>
                            <div class="flex items-center gap-3">
                                <?php foreach ($addresses as $address => $count): ?>
                                    <div class="rounded <?= $address == 'Усть-Ижма' ? 'text-white bg-[#70C05B]' : 'bg-[#F3F2F1]' ?> px-4 py-2 flex items-center gap-3">
                                        <?= Html::encode($address) ?>
                                        <span class="rounded text-white bg-[#FF6633] py-1 px-2"><?= $count ?></span>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="flex flex-col gap-10">
                        <?php foreach ($timeOrders as $order): ?>
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-5">
                                    <p class="font-bold text-xl"><?= Html::encode($order->id) ?></p>
                                    <div class="flex items-center gap-3">
                                        <img src="<?= Url::to('@web/images/avatar.png') ?>" alt="Профиль">
                                        <p><?= Html::encode($order->user->name ?? $order->full_name ?? 'Клиент') ?></p>
                                    </div>
                                </div>

                                <div class="flex items-center gap-3">
                                    <div class="flex items-center gap-3">
                                        <img src="<?= Url::to('@web/images/phone.png') ?>" alt="Телефон">
                                        <p class="text-[#414141] underline"><?= Html::encode($order->cart->user->phone ?? '') ?></p>
                                    </div>

                                    <div class="relative inline-block">
                                        <button type="button"
                                                class="status-toggle rounded <?= $order->getClassStatus() ?> shadow-[1px_2px_4px_0px_#0000001A] flex items-center gap-3 px-4 py-2 cursor-pointer"
                                                data-order-id="<?= $order->id ?>">
                                            <img src="<?= Url::to('@web/images/' . $order->getIconStatus()) ?>"
                                                 alt="<?= $order->getStatus() ?>"
                                                 class="w-5 h-5">
                                            <span><?= $order->getStatus() ?? 'Новый' ?></span>
                                            <img src="<?= Url::to('@web/images/chevron-down.png') ?>"
                                                 alt="▼"
                                                 class="w-4 h-4">
                                        </button>

                                        <div class="status-dropdown absolute hidden bg-white shadow-lg rounded mt-1 z-50 min-w-[220px] py-2"
                                             data-order-id="<?= $order->id ?>">
                                            <form method="post"
                                                  action="<?= Url::to(['admin/update-status']) ?>"
                                                  class="space-y-1">
                                                <input type="hidden" name="<?= Yii::$app->request->csrfParam ?>"
                                                       value="<?= Yii::$app->request->csrfToken ?>">
                                                <input type="hidden" name="order_id" value="<?= $order->id ?>">

                                                <button type="submit"
                                                        name="status"
                                                        value="0"
                                                        class="w-full text-left px-4 py-2 flex items-center gap-3 hover:bg-gray-100 <?= $order->status == 0 ? 'bg-gray-100' : '' ?>">
                                                    <img src="<?= Url::to('@web/images/bag.png') ?>"
                                                         alt="Новый"
                                                         class="w-5 h-5">
                                                    <span class="<?= $order->getTextStatusForValue(0) ?>">Новый</span>
                                                </button>

                                                <button type="submit"
                                                        name="status"
                                                        value="1"
                                                        class="w-full text-left px-4 py-2 flex items-center gap-3 hover:bg-gray-100 <?= $order->status == 1 ? 'bg-gray-100' : '' ?>">
                                                    <img src="<?= Url::to('@web/images/check.png') ?>"
                                                         alt="Собран"
                                                         class="w-5 h-5">
                                                    <span class="<?= $order->getTextStatusForValue(1) ?>">Собран</span>
                                                </button>

                                                <button type="submit"
                                                        name="status"
                                                        value="2"
                                                        class="w-full text-left px-4 py-2 flex items-center gap-3 hover:bg-gray-100 <?= $order->status == 2 ? 'bg-gray-100' : '' ?>">
                                                    <img src="<?= Url::to('@web/images/delivery.png') ?>"
                                                         alt="Доставляется"
                                                         class="w-5 h-5">
                                                    <span class="<?= $order->getTextStatusForValue(2) ?>">Доставляется</span>
                                                </button>

                                                <button type="submit"
                                                        name="status"
                                                        value="3"
                                                        class="w-full text-left px-4 py-2 flex items-center gap-3 hover:bg-gray-100 <?= $order->status == 3 ? 'bg-gray-100' : '' ?>">
                                                    <img src="<?= Url::to('@web/images/check-circle-dark.png') ?>"
                                                         alt="Подтверждён"
                                                         class="w-5 h-5">
                                                    <span class="<?= $order->getTextStatusForValue(3) ?>">Подтверждён</span>
                                                </button>

                                                <button type="submit"
                                                        name="status"
                                                        value="4"
                                                        class="w-full text-left px-4 py-2 flex items-center gap-3 hover:bg-gray-100 <?= $order->status == 4 ? 'bg-gray-100' : '' ?>">
                                                    <img src="<?= Url::to('@web/images/alert-circle.png') ?>"
                                                         alt="Не подтвердили"
                                                         class="w-5 h-5">
                                                    <span class="<?= $order->getTextStatusForValue(4) ?>">Не подтвердили</span>
                                                </button>

                                                <button type="submit"
                                                        name="status"
                                                        value="5"
                                                        class="w-full text-left px-4 py-2 flex items-center gap-3 hover:bg-gray-100 <?= $order->status == 5 ? 'bg-gray-100' : '' ?>">
                                                    <img src="<?= Url::to('@web/images/alert-triangle.png') ?>"
                                                         alt="Возврат"
                                                         class="w-5 h-5">
                                                    <span class="<?= $order->getTextStatusForValue(5) ?>">Возврат</span>
                                                </button>

                                                <button type="submit"
                                                        name="status"
                                                        value="6"
                                                        class="w-full text-left px-4 py-2 flex items-center gap-3 hover:bg-gray-100 <?= $order->status == 6 ? 'bg-gray-100' : '' ?>">
                                                    <img src="<?= Url::to('@web/images/home.png') ?>"
                                                         alt="Вернули"
                                                         class="w-5 h-5">
                                                    <span class="<?= $order->getTextStatusForValue(6) ?>">Вернули</span>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                    <button type="button"
                                            onclick="toggleOrderItems(<?= $order->id ?>)"
                                            class="order-items-toggle-<?= $order->id ?> rounded text-[#606060] bg-[#F3F2F1] flex items-center gap-5 px-4 py-2 hover:bg-gray-200 cursor-pointer">
                                        <img src="<?= Url::to('@web/images/eye.png') ?>" alt="Посмотреть">
                                        <span>Просмотреть заказ</span>
                                    </button>
                                </div>
                            </div>


                            <div id="order-items-<?= $order->id ?>" class="hidden mt-4">
                                <div class="grid grid-cols-4 gap-10 items-container">
                                    <?php foreach ($order->cart->cartItems as $item): ?>
                                        <div class="shadow-[1px_2px_4px_0px_#0000001A] rounded bg-white flex flex-col cursor-pointer transition duration-300 ease-in-out hover:shadow-[4px_8px_16px_0px_#FF663333]">
                                            <a href="<?= Url::to(['product/view', 'id' => $item->product->id]) ?>">
                                                <?php
                                                $img = ProductImage::find()->where(['product_id' => $item->product->id])->andWhere(['is_main' => 1])->one();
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

                                                <div class="flex flex-col justify-between p-2">


                                                    <p class="text-[#414141] text-sm"><?= Html::encode($item->product->category->title) ?></p>
                                                    <p class="text-[#414141] text-lg"><?= Html::encode($item->product->title) ?></p>


                                                </div>
                                            </a>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const toggleBtn = document.getElementById('calendar-toggle');
        const dropdown = document.getElementById('calendar-dropdown');

        if (toggleBtn && dropdown) {
            toggleBtn.addEventListener('click', function (e) {
                dropdown.classList.toggle('hidden');
                e.stopPropagation();
            });

            document.addEventListener('click', function (e) {
                if (!dropdown.contains(e.target) && !toggleBtn.contains(e.target)) {
                    dropdown.classList.add('hidden');
                }
            });

            dropdown.addEventListener('click', function (e) {
                e.stopPropagation();
            });
        }

        document.querySelectorAll('input[name="date"]').forEach(radio => {
            radio.addEventListener('change', function () {
                setTimeout(() => {
                    this.closest('form').submit();
                }, 300);
            });
        });


        document.querySelectorAll('.status-toggle').forEach(button => {
            button.addEventListener('click', function (e) {
                const orderId = this.getAttribute('data-order-id');
                const dropdown = document.querySelector(`.status-dropdown[data-order-id="${orderId}"]`);

                if (dropdown) {
                    document.querySelectorAll('.status-dropdown').forEach(d => {
                        if (d !== dropdown) {
                            d.classList.add('hidden');
                        }
                    });

                    dropdown.classList.toggle('hidden');
                }

                e.stopPropagation();
            });
        });

        document.addEventListener('click', function (e) {
            if (!e.target.closest('.status-toggle') && !e.target.closest('.status-dropdown')) {
                document.querySelectorAll('.status-dropdown').forEach(dropdown => {
                    dropdown.classList.add('hidden');
                });
            }
        });

        document.querySelectorAll('.status-dropdown form button[type="submit"]').forEach(button => {
            button.addEventListener('click', function () {
                const dropdown = this.closest('.status-dropdown');
                if (dropdown) {
                    dropdown.classList.add('hidden');
                }
            });
        });
    });

    function toggleOrderItems(orderId) {
        const itemsContainer = document.getElementById('order-items-' + orderId);
        const button = document.querySelector('.order-items-toggle-' + orderId);
        const icon = button.querySelector('img');
        const textSpan = button.querySelector('span');

        if (!itemsContainer) return;

        itemsContainer.classList.toggle('hidden');

        if (itemsContainer.classList.contains('hidden')) {
            textSpan.textContent = 'Просмотреть заказ';
        } else {
            textSpan.textContent = 'Скрыть товары';
        }
    }
</script>