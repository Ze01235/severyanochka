<?php

/** @var yii\web\View $this */

/** @var string $content */

use app\assets\AppAsset;
use app\models\Category;
use app\models\LoginForm;
use app\models\RegisterForm;
use app\widgets\Alert;
use yii\bootstrap5\Modal;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;
use yii\widgets\Breadcrumbs;

AppAsset::register($this);

$categories = Category::find()->where(['parent_id' => null])->all();

$this->registerCsrfMetaTags();
$this->registerMetaTag(['charset' => Yii::$app->charset], 'charset');
$this->registerMetaTag(['name' => 'viewport', 'content' => 'width=device-width, initial-scale=1, shrink-to-fit=no']);
$this->registerMetaTag(['name' => 'description', 'content' => $this->params['meta_description'] ?? '']);
$this->registerMetaTag(['name' => 'keywords', 'content' => $this->params['meta_keywords'] ?? '']);
$this->registerLinkTag(['rel' => 'icon', 'type' => 'image/x-icon', 'href' => Yii::getAlias('@web/favicon.ico')]);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>" class="h-100">
<head>
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="h-[100vh] flex flex-col bg-[#FBF8EC]">
<?php $this->beginBody() ?>


<header class="fixed top-0 right-0 left-0 bg-white z-50">
    <div class="flex justify-between items-center py-4 px-4 md:px-6 lg:px-40 shadow-sm">

        <a href="<?= Url::to('/') ?>" class="flex-shrink-0 lg:block hidden">
            <img src="<?= Url::to('@web/images/logo.png') ?>" alt="Логотип" class="h-8 lg:h-auto"/>
        </a>

        <a href="<?= Url::to('/') ?>" class="flex-shrink-0 lg:hidden">
            <img src="<?= Url::to('@web/images/logo-sm.png') ?>" alt="Логотип" class="h-8 lg:h-auto"/>
        </a>

        <button id="catalogButton-header"
                class="catalog-button hidden md:flex lg:flex rounded bg-[#70C05B] text-white items-center gap-2 px-3 py-2 hover:bg-[#5DAE47] transition-colors ms-4">
            <img src="<?= Url::to('@web/images/menu.png') ?>" alt="Меню"/>
            <span class="me-3 hidden lg:block">Каталог</span>
        </button>

        <div class="flex-1 mx-4 lg:mx-6">
            <div class="flex border border-[#70C05B] rounded py-2 px-3 gap-5 relative">
                <form action="<?= Url::to(['search/index']) ?>" method="get" class="flex items-center w-full"
                      id="search-form">
                    <input type="text"
                           name="q"
                           class="outline-none w-full search-input text-sm lg:text-base"
                           placeholder="Поиск"
                           autocomplete="off"
                           id="search-input"/>
                    <button type="submit" class="bg-transparent border-none cursor-pointer flex-shrink-0">
                        <img src="<?= Url::to('@web/images/search.png') ?>" alt="Поиск"
                             class="w-4 h-4 lg:w-auto lg:h-auto"/>
                    </button>
                </form>
            </div>
        </div>

        <div class="flex items-center gap-5">
            <?php if (!Yii::$app->user->isGuest): ?>
                <div class="flex items-center gap-5 text-[#414141]">
                    <?php if (!Yii::$app->user->isGuest && Yii::$app->user->identity->is_admin == 1): ?>
                        <a href="<?= Url::to(['admin/index']) ?>" class="hidden md:block lg:block">
                            <div class="flex flex-col items-center cursor-pointer hover:text-[#FF6633] transition-colors">
                                <img src="<?= Url::to('@web/images/orders.png') ?>" alt="Заказы"/>
                                <p class="text-sm">Стол заказов</p>
                            </div>
                        </a>
                    <?php endif; ?>
                    <a href="<?= Url::to(['order/index']) ?>" class="hidden md:block lg:block">
                        <div class="flex flex-col items-center cursor-pointer hover:text-[#FF6633] transition-colors">
                            <img src="<?= Url::to('@web/images/orders.png') ?>" alt="Заказы"/>
                            <p class="text-sm">Заказы</p>
                        </div>
                    </a>
                    <a href="<?= Url::to(['cart/index']) ?>" class="hidden md:block lg:block">
                        <div class="flex flex-col items-center cursor-pointer hover:text-[#FF6633] transition-colors">
                            <img src="<?= Url::to('@web/images/shopping-cart.png') ?>" alt="Корзина"/>
                            <p class="text-sm">Корзина</p>
                        </div>
                    </a>
                </div>
            <?php endif; ?>

            <div class="hidden md:flex justify-between items-center gap-5 text-[#232323]">
                <?php if (!Yii::$app->user->isGuest): ?>
                    <div class="relative inline-block">
                        <button onclick="toggleDropdown()"
                                class="flex items-center space-x-2 rounded-lg cursor-pointer">
                            <img src="<?= Url::to('@web/images/avatar.png') ?>" alt="Фото профиля"
                                 class="w-8 h-8 rounded-full"/>
                            <span class="lg:block hidden"><?= Yii::$app->user->identity->first_name ?></span>
                            <img src="<?= Url::to('@web/images/chevron-down.png') ?>" alt="Прочее"
                                 class="w-4 h-4 lg:block hidden"
                                 id="chevron"/>
                        </button>
                        <div id="logout-dropdown"
                             class="absolute right-0 mt-1 bg-white shadow rounded hidden py-2 px-4 z-50">
                            <?= Html::beginForm(['/auth/logout']) ?>
                            <?= Html::submitButton('Выйти') ?>
                            <?= Html::endForm() ?>
                        </div>
                    </div>
                <?php else: ?>
                    <button type="button" class="btn-primary lg:ps-10 ps-2 pe-2 py-2 rounded flex gap-5"
                            onclick="openLoginModal()">
                        <span class="hidden lg:block">Войти</span>
                        <img src="<?= Url::to('@web/images/log-in.png') ?>" alt="Войти">
                    </button>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="lg:hidden md:hidden fixed bottom-0 left-0 right-0 bg-white border-t border-gray-200 shadow-lg z-40">
        <div class="flex justify-around items-center py-3">
            <button id="catalogButton-mobile"
                    class="flex flex-col items-center cursor-pointer hover:text-[#FF6633] transition-colors">
                <img src="<?= Url::to('@web/images/catalog-dark.png') ?>" alt="Меню" class="w-6 h-6 mb-1"/>
                <span class="text-xs sm:text-sm">Каталог</span>
            </button>

            <?php if (!Yii::$app->user->isGuest): ?>
                <a href="<?= Url::to(['order/index']) ?>"
                   class="flex flex-col items-center cursor-pointer hover:text-[#FF6633] transition-colors">
                    <img src="<?= Url::to('@web/images/orders.png') ?>" alt="Заказы" class="w-6 h-6 mb-1"/>
                    <span class="text-xs sm:text-sm">Заказы</span>
                </a>

                <a href="<?= Url::to(['cart/index']) ?>"
                   class="flex flex-col items-center cursor-pointer hover:text-[#FF6633] transition-colors">
                    <img src="<?= Url::to('@web/images/shopping-cart.png') ?>" alt="Корзина" class="w-6 h-6 mb-1"/>
                    <span class="text-xs sm:text-sm">Корзина</span>
                </a>
            <?php endif; ?>

            <?php if (!Yii::$app->user->isGuest): ?>
                <?= Html::beginForm(['/auth/logout'], 'post', ['class' => 'inline-block']) ?>
                <?= Html::submitButton(Html::img('@web/images/avatar.png', [
                    'class' => 'w-9 h-9 mb-1 rounded-full',
                    'alt' => 'Выйти'
                ]), [
                    'class' => 'p-0 border-none bg-transparent cursor-pointer'
                ]) ?>
                <?= Html::endForm() ?>
            <?php else: ?>
                <button type="button" class="btn-primary p-2 rounded flex gap-5" onclick="openLoginModal()">
                    <img src="<?= Url::to('@web/images/log-in.png') ?>" alt="Войти">
                </button>
            <?php endif; ?>
        </div>
    </div>

    <div id="catalogMenu-header"
         class="catalog-menu absolute left-0 right-0 bg-white shadow-lg border-t border-gray-100">
        <div class="px-4 md:px-6 lg:px-40 py-8">
            <?php if (!$categories): ?>
                <p>Категории не найдены</p>
            <?php else: ?>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6 lg:gap-10">
                    <?php foreach ($categories as $category): ?>
                        <a href="<?= \yii\helpers\Url::to(['product/category', 'id' => $category->id]) ?>"
                           class="font-semibold hover:text-[#FF6633] text-sm lg:text-base"><?= $category->title ?></a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div id="catalogMenu-mobile"
         class="catalog-menu absolute left-0 right-0 bg-white shadow-lg border-t border-gray-100">
        <div class="px-4 md:px-6 lg:px-40 py-8">
            <?php if (!$categories): ?>
                <p>Категории не найдены</p>
            <?php else: ?>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6 lg:gap-10">
                    <?php foreach ($categories as $category): ?>
                        <a href="<?= \yii\helpers\Url::to(['product/category', 'id' => $category->id]) ?>"
                           class="font-semibold hover:text-[#FF6633] text-sm lg:text-base"><?= $category->title ?></a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</header>

<main class="py-20 flex flex-col items-start">
    <?= Alert::widget() ?>
    <?php if (!empty($this->params['breadcrumbs'])): ?>
        <div class="container-fluid lg:px-40 md:px-6 px-4 w-full pt-3">
            <?= Breadcrumbs::widget([
                'links' => isset($this->params['breadcrumbs']) ? $this->params['breadcrumbs'] : [],
                'options' => [
                    'class' => 'breadcrumbs flex items-center flex-wrap',
                ],
                'itemTemplate' => "<li class=\"inline-flex items-center\">{link}
        <span class=\"separator mx-2\">
            <img src=\"" . Yii::getAlias('@web/images/breadcrumbs.png') . "\" alt=\"\" class=\"w-4 h-4\">
        </span>
    </li>",
            ]) ?>
        </div>
    <?php endif ?>
    <?= $content ?>
</main>

<footer class="w-full bg-[#FBF8EC] mt-auto">
    <div class="px-4 md:px-6 lg:px-40 py-8 sm:pb-20 pt-10">
        <div class="flex flex-col md:flex-row lg:flex-row justify-between gap-8 md:gap-0 lg:gap-10 mb-8">
            <div class="flex flex-row justify-between lg:items-start gap-6 lg:gap-10 text-[#414141]">
                <div class="flex-shrink-0 sm:hidden block">
                    <img src="<?= \yii\helpers\Url::to('@web/images/logo-footer.png') ?>" alt="Логотип"
                         class="h-15 lg:h-auto mb-4 lg:mb-0">
                </div>

                <div class="flex-shrink-0 hidden sm:block">
                    <img src="<?= \yii\helpers\Url::to('@web/images/logo-footer-big.png') ?>" alt="Логотип"
                         class="h-15 lg:h-auto mb-4 lg:mb-0">
                </div>

                <div class="flex flex-col gap-6 items-end md:hidden lg:hidden">
                    <div class="flex flex-wrap items-center gap-4">
                        <a href="#" class="hover:opacity-80 transition-opacity">
                            <img src="<?= \yii\helpers\Url::to('@web/images/instagram.png') ?>" alt="Instagram"
                                 class="w-6 h-6 lg:w-auto lg:h-auto">
                        </a>
                        <a href="#" class="hover:opacity-80 transition-opacity">
                            <img src="<?= \yii\helpers\Url::to('@web/images/vkontakte.png') ?>" alt="ВКонтакте"
                                 class="w-6 h-6 lg:w-auto lg:h-auto">
                        </a>
                        <a href="#" class="hover:opacity-80 transition-opacity">
                            <img src="<?= \yii\helpers\Url::to('@web/images/facebook.png') ?>" alt="Facebook"
                                 class="w-6 h-6 lg:w-auto lg:h-auto">
                        </a>
                        <a href="#" class="hover:opacity-80 transition-opacity">
                            <img src="<?= \yii\helpers\Url::to('@web/images/ok.png') ?>" alt="Одноклассники"
                                 class="w-6 h-6 lg:w-auto lg:h-auto">
                        </a>
                    </div>
                    <div class="flex items-center gap-3">
                        <img src="<?= \yii\helpers\Url::to('@web/images/phone.png') ?>" alt="Телефон"
                             class="w-5 h-5 lg:w-auto lg:h-auto">
                        <p class="text-[#414141] text-lg">
                            8 800 777 33 33
                        </p>
                    </div>
                </div>

                <div class="hidden md:flex lg:flex flex-col sm:flex-row sm:flex-wrap gap-4 sm:gap-6 md:gap-1 lg:gap-10">
                    <a href="#" class="hover:text-[#FF6633] transition-colors text-sm lg:text-base">
                        О компании
                    </a>
                    <a href="#" class="hover:text-[#FF6633] transition-colors text-sm lg:text-base">
                        Контакты
                    </a>
                    <a href="#" class="hover:text-[#FF6633] transition-colors text-sm lg:text-base">
                        Вакансии
                    </a>
                    <a href="#" class="hover:text-[#FF6633] transition-colors text-sm lg:text-base">
                        Статьи
                    </a>
                    <a href="#"
                       class="hover:text-[#FF6633] transition-colors text-sm lg:text-base block mt-2 sm:mt-0 sm:col-span-2 lg:col-span-1">
                        Политика обработки персональных данных
                    </a>
                </div>
            </div>

            <div class="flex md:hidden lg:hidden flex-col sm:flex-row sm:flex-wrap gap-4 sm:gap-6 md:gap-1 lg:gap-10">
                <a href="#" class="hover:text-[#FF6633] transition-colors text-sm lg:text-base">
                    О компании
                </a>
                <a href="#" class="hover:text-[#FF6633] transition-colors text-sm lg:text-base">
                    Контакты
                </a>
                <a href="#" class="hover:text-[#FF6633] transition-colors text-sm lg:text-base">
                    Вакансии
                </a>
                <a href="#" class="hover:text-[#FF6633] transition-colors text-sm lg:text-base">
                    Статьи
                </a>
                <a href="#"
                   class="hover:text-[#FF6633] transition-colors text-sm lg:text-base block mt-2 sm:mt-0 sm:col-span-2 lg:col-span-1">
                    Политика обработки персональных данных
                </a>
            </div>

            <div class="hidden md:flex lg:flex flex-col sm:flex-row gap-6 sm:items-center lg:items-start lg:gap-10">
                <div class="flex flex-wrap items-center gap-4">
                    <a href="#" class="hover:opacity-80 transition-opacity">
                        <img src="<?= \yii\helpers\Url::to('@web/images/instagram.png') ?>" alt="Instagram"
                             class="w-6 h-6 lg:w-auto lg:h-auto">
                    </a>
                    <a href="#" class="hover:opacity-80 transition-opacity">
                        <img src="<?= \yii\helpers\Url::to('@web/images/vkontakte.png') ?>" alt="ВКонтакте"
                             class="w-6 h-6 lg:w-auto lg:h-auto">
                    </a>
                    <a href="#" class="hover:opacity-80 transition-opacity">
                        <img src="<?= \yii\helpers\Url::to('@web/images/facebook.png') ?>" alt="Facebook"
                             class="w-6 h-6 lg:w-auto lg:h-auto">
                    </a>
                    <a href="#" class="hover:opacity-80 transition-opacity">
                        <img src="<?= \yii\helpers\Url::to('@web/images/ok.png') ?>" alt="Одноклассники"
                             class="w-6 h-6 lg:w-auto lg:h-auto">
                    </a>
                </div>

                <div class="flex flex-col gap-5">
                    <div class="flex items-center gap-3">
                        <img src="<?= \yii\helpers\Url::to('@web/images/phone.png') ?>" alt="Телефон"
                             class="w-5 h-5 lg:w-auto lg:h-auto">
                        <p class="text-[#414141] text-lg">
                            8 800 777 33 33
                        </p>
                    </div>
                    <div class="flex items-center gap-3">
                        <p class="text-[#414141] text-sm">Дизайн</p>
                        <img src="<?= \yii\helpers\Url::to('@web/images/logo-zasovskiy-small-black.png') ?>"
                             alt="Логотип дизайнера">
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>


<?php if (Yii::$app->user->isGuest): ?>
    <?php
    $loginModel = new LoginForm();
    $registerModel = new RegisterForm();
    ?>
    <?= $this->render('_loginModal', [
        'loginModel' => $loginModel,
        'registerModel' => $registerModel
    ]) ?>
<?php endif; ?>

<?php $this->endBody() ?>


<script>
    document.addEventListener('DOMContentLoaded', function () {
        const catalogButtons = document.querySelectorAll('[id^="catalogButton-"]');

        catalogButtons.forEach(button => {
            const catalogId = button.id.replace('catalogButton-', '');
            const catalogMenu = document.getElementById(`catalogMenu-${catalogId}`);

            if (!catalogMenu) return;

            button.addEventListener('click', function (e) {
                e.stopPropagation();

                document.querySelectorAll('.catalog-menu').forEach(menu => {
                    if (menu !== catalogMenu) {
                        menu.classList.remove('open');
                    }
                });

                document.querySelectorAll('[id^="catalogButton-"]').forEach(btn => {
                    if (btn !== button) {
                        btn.classList.remove('open');
                    }
                });

                catalogMenu.classList.toggle('open');
                button.classList.toggle('open');
            });
        });

        document.addEventListener('click', function (e) {
            const isCatalogButton = e.target.closest('[id^="catalogButton-"]');
            const isCatalogMenu = e.target.closest('.catalog-menu');

            if (!isCatalogButton && !isCatalogMenu) {
                document.querySelectorAll('.catalog-menu').forEach(menu => {
                    menu.classList.remove('open');
                });
                document.querySelectorAll('[id^="catalogButton-"]').forEach(btn => {
                    btn.classList.remove('open');
                });
            }
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                document.querySelectorAll('.catalog-menu').forEach(menu => {
                    menu.classList.remove('open');
                });
                document.querySelectorAll('[id^="catalogButton-"]').forEach(btn => {
                    btn.classList.remove('open');
                });
            }
        });

        document.querySelectorAll('.catalog-menu').forEach(menu => {
            menu.addEventListener('click', function (e) {
                e.stopPropagation();
            });
        });
    });


    function toggleDropdown() {
        const dropdown = document.getElementById('logout-dropdown');
        const chevron = document.getElementById('chevron');

        if (dropdown.classList.contains('hidden')) {
            dropdown.classList.remove('hidden');
            chevron.classList.add('rotate-180');
        } else {
            dropdown.classList.add('hidden');
            chevron.classList.remove('rotate-180');
        }
    }

    document.addEventListener('click', function (e) {
        const dropdown = document.getElementById('logout-dropdown');
        const button = e.target.closest('button');

        if (!button || !button.closest('.relative')) {
            dropdown.classList.add('hidden');
            document.getElementById('chevron').classList.remove('rotate-180');
        }
    });
</script>

</body>
</html>
<?php $this->endPage() ?>
