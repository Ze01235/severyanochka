<?php

/**
 * @var $category
 * @var $products
 * @var $pagination
 * @var $filters
 */

use app\models\ProductImage;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\LinkPager;

$this->params['breadcrumbs'][] = ['label' => 'Каталог', 'url' => ['product/categories']];
if ($category->parent_id != null) {
    $this->params['breadcrumbs'][] = ['label' => $category->parent->title, 'url' => ['product/category', 'id' => $category->parent->id]];
}
$this->params['breadcrumbs'][] = ['label' => $category->title, 'url' => ['product/category', 'id' => $category->id]];
$this->title = $category->title;
?>

<div class="container-fluid lg:px-40 md:px-6 px-4 w-full">
    <div class="pt-20 flex flex-col gap-15">
        <h2 class="font-bold text-6xl text-[#414141]"><?= Html::encode($category->title) ?></h2>

        <div class="lg:hidden">
            <button id="filter-toggle"
                    class="flex items-center gap-3 rounded bg-[#70C05B] text-white px-10 py-3 hover:bg-[#5DA84B] transition-colors">
                Фильтр
            </button>
        </div>

        <form method="get" action="<?= Url::to(['product/category', 'id' => $category->id]) ?>">
            <input type="hidden" name="id" value="<?= $category->id ?>">

            <div class="flex flex-col lg:flex-row gap-6">
                <div id="filter-sidebar"
                     class="hidden lg:block w-full lg:w-1/4 xl:w-1/5 fixed lg:relative inset-0 z-1000 lg:z-auto lg:bg-transparent">

                    <div class="fixed lg:relative inset-y-0 left-0 lg:inset-auto w-4/5 lg:w-full max-w-sm p-2 lg:px-4 lg:pt-0 lg:max-w-none bg-white md:bg-white lg:bg-transparent shadow-[0px_8px_16px_0px_#FF663380] lg:shadow-none overflow-y-auto transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out">
                        <div class="p-4 lg:p-0">
                            <div class="flex flex-col gap-10">
                                <div class="rounded bg-[#F3F2F1] text-[#414141] font-semibold px-4 py-2 w-full">Фильтр
                                </div>

                                <div class="block lg:hidden">
                                    <?php if (!empty(array_filter($filters, function ($value) {
                                        return $value !== null && $value !== '' && $value !== 'price_asc';
                                    }))): ?>
                                        <div class="flex gap-5 flex-wrap mb-6">
                                            <?php if (!empty($filters['min_price']) || !empty($filters['max_price'])): ?>
                                                <div class="rounded text-white bg-[#70C05B] px-4 py-2 flex items-center gap-3">
                                                    Цена
                                                    <?php if (!empty($filters['min_price'])): ?>от <?= $filters['min_price'] ?><?php endif; ?>
                                                    <?php if (!empty($filters['max_price'])): ?>до <?= $filters['max_price'] ?><?php endif; ?>
                                                    <a href="<?= Url::current(['min_price' => null, 'max_price' => null]) ?>"
                                                       class="text-white hover:opacity-80">
                                                        <img src="<?= Url::to('@web/images/x.png') ?>" alt="Убрать">
                                                    </a>
                                                </div>
                                            <?php endif; ?>

                                            <?php if (!empty($filters['brand'])): ?>
                                                <div class="rounded text-white bg-[#70C05B] px-4 py-2 flex items-center gap-3">
                                                    Бренд: <?= is_array($filters['brand']) ? implode(', ', $filters['brand']) : $filters['brand'] ?>
                                                    <a href="<?= Url::current(['brand' => null]) ?>"
                                                       class="text-white hover:opacity-80">
                                                        <img src="<?= Url::to('@web/images/x.png') ?>" alt="Убрать">
                                                    </a>
                                                </div>
                                            <?php endif; ?>

                                            <?php if (!empty($filters['in_stock'])): ?>
                                                <div class="rounded text-white bg-[#70C05B] px-4 py-2 flex items-center gap-3">
                                                    В наличии
                                                    <a href="<?= Url::current(['in_stock' => null]) ?>"
                                                       class="text-white hover:opacity-80">
                                                        <img src="<?= Url::to('@web/images/x.png') ?>" alt="Убрать">
                                                    </a>
                                                </div>
                                            <?php endif; ?>

                                            <a href="<?= Url::to(['product/category', 'id' => $category->id]) ?>"
                                               class="rounded text-[#606060] bg-[#F3F2F1] px-4 py-2 flex items-center gap-3 hover:bg-gray-200 transition-colors">
                                                Очистить все фильтры
                                                <img src="<?= Url::to('@web/images/x-black.png') ?>" alt="Убрать">
                                            </a>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <div class="flex flex-col gap-3">
                                    <div class="flex items-center justify-between">
                                        <p>Цена</p>
                                        <a href="<?= Url::to(['product/category', 'id' => $category->id]) ?>"
                                           class="bg-[#F3F2F1] text-[#606060] rounded px-4 py-2 cursor-pointer hover:bg-gray-200 transition-colors">
                                            Очистить
                                        </a>
                                    </div>

                                    <div class="flex items-center">
                                        <input type="number" name="min_price" id="minPrice"
                                               value="<?= Html::encode($filters['min_price'] ?? '') ?>"
                                               class="bg-white border border-[#BFBFBF] rounded flex-1 min-w-0 px-3 py-2 focus:border-[#70C05B] focus:outline-none"
                                               placeholder="От">
                                        <span class="mx-2">—</span>
                                        <input type="number" name="max_price" id="maxPrice"
                                               value="<?= Html::encode($filters['max_price'] ?? '') ?>"
                                               class="bg-white border border-[#BFBFBF] rounded flex-1 min-w-0 px-3 py-2 focus:border-[#70C05B] focus:outline-none"
                                               placeholder="До">
                                    </div>

                                    <div class="relative pt-6 pb-4">
                                        <div class="relative h-2">
                                            <div class="absolute top-1/2 left-0 right-0 h-1 bg-[#F3F2F1] rounded -translate-y-1/2"></div>
                                            <div class="absolute top-1/2 h-1 bg-[#70C05B] rounded -translate-y-1/2"
                                                 id="rangeTrack"></div>
                                            <div class="absolute w-6 h-6 bg-[#70C05B] rounded-full border border-white shadow-[2px_4px_8px_0px_#70C05B33] -translate-y-1/3 -translate-x-1/2 z-9990 cursor-pointer"
                                                 id="minThumb"></div>
                                            <div class="absolute w-6 h-6 bg-[#70C05B] rounded-full border border-white shadow-[2px_4px_8px_0px_#70C05B33] -translate-y-1/3 -translate-x-1/2 z-9990 cursor-pointer"
                                                 id="maxThumb"></div>
                                        </div>
                                        <input type="range" min="0" max="100000" value="0"
                                               class="absolute top-1/2 left-0 w-full h-2 opacity-0 cursor-pointer -translate-y-1/2 z-10"
                                               id="minSlider">
                                        <input type="range" min="0" max="100000" value="100000"
                                               class="absolute top-1/2 left-0 w-full h-2 opacity-0 cursor-pointer -translate-y-1/2 z-10"
                                               id="maxSlider">
                                    </div>
                                </div>

                                <?php if (!empty($childCategories)): ?>
                                    <div class="flex flex-col gap-5">
                                        <?php foreach ($childCategories as $childCategory): ?>
                                            <a href="<?= Url::to(['product/category', 'id' => $childCategory->id]) ?>"
                                               class="text-[#414141] hover:text-[#70C05B] transition-colors">
                                                <?= Html::encode($childCategory->title) ?>
                                            </a>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>

                                <label class="flex items-center gap-3 cursor-pointer group">
                                    <input type="checkbox"
                                           name="in_stock"
                                           value="1"
                                           class="hidden"
                                        <?= !empty($filters['in_stock']) ? 'checked' : '' ?>>
                                    <div class="w-11 h-6 bg-gray-300 rounded-full relative transition-colors duration-200 group-has-[:checked]:bg-[#70C05B]">
                                        <div class="absolute top-0.5 left-0.5 w-5 h-5 bg-white rounded-full shadow-[0px_2px_6px_0px_#00000026] transition-transform duration-200 group-has-[:checked]:translate-x-5"></div>
                                    </div>
                                    <p class="text-[#414141]">В наличии</p>
                                </label>

                                <button type="submit"
                                        class="btn-primary py-3 rounded bg-[#70C05B] text-white hover:bg-[#5DA84B] transition-colors">
                                    Применить
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex-1">
                    <div class="hidden lg:block">
                        <?php if (!empty(array_filter($filters, function ($value) {
                            return $value !== null && $value !== '' && $value !== 'price_asc';
                        }))): ?>
                            <div class="flex gap-5 flex-wrap mb-6">
                                <?php if (!empty($filters['min_price']) || !empty($filters['max_price'])): ?>
                                    <div class="rounded text-white bg-[#70C05B] px-4 py-2 flex items-center gap-3">
                                        Цена
                                        <?php if (!empty($filters['min_price'])): ?>от <?= $filters['min_price'] ?><?php endif; ?>
                                        <?php if (!empty($filters['max_price'])): ?>до <?= $filters['max_price'] ?><?php endif; ?>
                                        <a href="<?= Url::current(['min_price' => null, 'max_price' => null]) ?>"
                                           class="text-white hover:opacity-80">
                                            <img src="<?= Url::to('@web/images/x.png') ?>" alt="Убрать">
                                        </a>
                                    </div>
                                <?php endif; ?>

                                <?php if (!empty($filters['brand'])): ?>
                                    <div class="rounded text-white bg-[#70C05B] px-4 py-2 flex items-center gap-3">
                                        Бренд: <?= is_array($filters['brand']) ? implode(', ', $filters['brand']) : $filters['brand'] ?>
                                        <a href="<?= Url::current(['brand' => null]) ?>"
                                           class="text-white hover:opacity-80">
                                            <img src="<?= Url::to('@web/images/x.png') ?>" alt="Убрать">
                                        </a>
                                    </div>
                                <?php endif; ?>

                                <?php if (!empty($filters['in_stock'])): ?>
                                    <div class="rounded text-white bg-[#70C05B] px-4 py-2 flex items-center gap-3">
                                        В наличии
                                        <a href="<?= Url::current(['in_stock' => null]) ?>"
                                           class="text-white hover:opacity-80">
                                            <img src="<?= Url::to('@web/images/x.png') ?>" alt="Убрать">
                                        </a>
                                    </div>
                                <?php endif; ?>

                                <a href="<?= Url::to(['product/category', 'id' => $category->id]) ?>"
                                   class="rounded text-[#606060] bg-[#F3F2F1] px-4 py-2 flex items-center gap-3 hover:bg-gray-200 transition-colors">
                                    Очистить все фильтры
                                    <img src="<?= Url::to('@web/images/x-black.png') ?>" alt="Убрать">
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>


                    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-3 xl:grid-cols-3 gap-6">
                        <?php foreach ($products as $product): ?>
                            <div class="shadow-[1px_2px_4px_0px_#0000001A] rounded bg-white flex flex-col cursor-pointer transition duration-300 ease-in-out hover:shadow-[4px_8px_16px_0px_#FF663333] h-full">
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
                        <?php endforeach; ?>

                        <?php if (empty($products)): ?>
                            <div class="col-span-3 text-center py-10">
                                <p class="text-xl text-[#606060]">Товары не найдены</p>
                                <a href="<?= Url::to(['product/category', 'id' => $category->id]) ?>"
                                   class="mt-4 inline-block bg-[#70C05B] text-white px-6 py-2 rounded hover:bg-[#5DA84B] transition-colors">
                                    Сбросить фильтры
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>

                    <?php if ($pagination->totalCount > $pagination->pageSize): ?>
                        <div class="flex justify-center items-center mt-10">
                            <?= LinkPager::widget([
                                'pagination' => $pagination,
                                'options' => ['class' => 'pagination flex gap-10'],
                                'linkContainerOptions' => ['class' => 'page-item text-[#606060]'],
                                'activePageCssClass' => 'active text-[#FF6633]',
                                'linkOptions' => ['class' => 'page-link text-xl'],
                                'prevPageLabel' => '<',
                                'nextPageLabel' => '>',
                                'firstPageLabel' => '<<',
                                'lastPageLabel' => '>>'
                            ]) ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const minSlider = document.getElementById('minSlider');
        const maxSlider = document.getElementById('maxSlider');
        const minPrice = document.getElementById('minPrice');
        const maxPrice = document.getElementById('maxPrice');
        const minThumb = document.getElementById('minThumb');
        const maxThumb = document.getElementById('maxThumb');
        const rangeTrack = document.getElementById('rangeTrack');
        const clearFilter = document.getElementById('clearFilter');

        const filterToggle = document.getElementById('filter-toggle');
        const filterSidebar = document.getElementById('filter-sidebar');
        const body = document.body;

        let minVal = 0;
        let maxVal = 100000;

        filterToggle.addEventListener('click', function () {
            filterSidebar.classList.remove('hidden');
            setTimeout(() => {
                filterSidebar.querySelector('div:last-child').classList.remove('-translate-x-full');
            }, 10);
            body.classList.add('overflow-hidden');
        });

        function closeFilterSidebar() {
            filterSidebar.querySelector('div:last-child').classList.add('-translate-x-full');
            setTimeout(() => {
                filterSidebar.classList.add('hidden');
                body.classList.remove('overflow-hidden');
            }, 300);
        }

        document.addEventListener('click', function(event) {
            const filterPanel = filterSidebar.querySelector('div:last-child');
            const isClickInside = filterPanel.contains(event.target);
            const isFilterButton = filterToggle && filterToggle.contains(event.target);

            if (!isClickInside && !isFilterButton && !filterSidebar.classList.contains('hidden')) {
                closeFilterSidebar();
            }
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && !filterSidebar.classList.contains('hidden')) {
                closeFilterSidebar();
            }
        });


        function updateRange() {
            minVal = parseInt(minSlider.value);
            maxVal = parseInt(maxSlider.value);

            minPrice.value = minVal;
            maxPrice.value = maxVal;

            const percentMin = (minVal / minSlider.max) * 100;
            const percentMax = (maxVal / maxSlider.max) * 100;

            minThumb.style.left = percentMin + '%';
            maxThumb.style.left = percentMax + '%';

            rangeTrack.style.left = percentMin + '%';
            rangeTrack.style.width = (percentMax - percentMin) + '%';

            if (minVal >= maxVal) {
                if (minSlider === document.activeElement) {
                    minSlider.value = maxVal - 1;
                } else {
                    maxSlider.value = minVal + 1;
                }
                updateRange();
            }
        }

        minSlider.addEventListener('input', updateRange);
        maxSlider.addEventListener('input', updateRange);

        function setupThumbDrag(thumb, slider) {
            let isDragging = false;

            thumb.addEventListener('mousedown', (e) => {
                isDragging = true;
                e.preventDefault();
            });

            document.addEventListener('mousemove', (e) => {
                if (!isDragging) return;

                const sliderRect = minSlider.getBoundingClientRect();
                const percent = Math.max(0, Math.min(1, (e.clientX - sliderRect.left) / sliderRect.width));
                const value = Math.round(percent * slider.max);

                slider.value = value;
                updateRange();
            });

            document.addEventListener('mouseup', () => {
                isDragging = false;
            });
        }

        setupThumbDrag(minThumb, minSlider);
        setupThumbDrag(maxThumb, maxSlider);

        minPrice.addEventListener('input', function () {
            const value = Math.min(maxVal - 1, parseInt(this.value) || 0);
            minSlider.value = value;
            updateRange();
        });

        maxPrice.addEventListener('input', function () {
            const value = Math.max(minVal + 1, parseInt(this.value) || 100000);
            maxSlider.value = value;
            updateRange();
        });

        clearFilter.addEventListener('click', function () {
            minSlider.value = 0;
            maxSlider.value = 100000;
            updateRange();
        });


        updateRange();
    });
</script>