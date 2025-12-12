<?php

/**
 * @var $article
 */

use yii\helpers\Html;
use yii\helpers\Url;

$this->params['breadcrumbs'][] = ['label' => $article->title, 'url' => ['article/view', 'id' => $article->id]];
$this->title = $article->title;
?>

<div class="container-fluid lg:px-40 md:px-6 px-4 w-full">
    <div class="pt-20 flex flex-col gap-10">
        <h2 class="font-bold text-3xl"><?= Html::encode($article->title) ?></h2>
        <div class="flex items-center gap-5">
            <button onclick="sharePage()" class="flex items-center gap-2 px-4 py-2 cursor-pointer">
                <img src="<?= Url::to('@web/images/share.png') ?>" alt="Поделиться" class="w-5 h-5">
                <span class="text-[#757371]">Поделиться</span>
            </button>
        </div>

        <div class="grid lg:grid-cols-8 md:grid-cols-8 gap-10 w-full">
            <div class="lg:col-span-4 md:col-span-4 flex gap-5">
                <div class="flex-1">
                        <img id="mainImage" src="<?= Url::to('@web/images/' . $article->img) ?>"
                             alt="Основное изображение товара"
                             class="w-full h-auto max-h-105 object-contain">
                </div>
            </div>
            <div class="lg:col-span-4 md:col-span-4 flex flex-col gap-5">
                <p><?= Html::encode($article->text) ?></p>
            </div>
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
