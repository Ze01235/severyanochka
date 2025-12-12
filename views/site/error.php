<?php

/** @var yii\web\View $this */
/** @var string $name */
/** @var string $message */
/** @var Exception $exception */

use yii\helpers\Html;

$this->title = $name;
?>
<div class="site-error mx-auto pt-20">
    <h1 class="text-4xl"><?= Html::encode($this->title) ?></h1>
    <p>
        <?= nl2br(Html::encode($message)) ?>
    </p>
</div>
