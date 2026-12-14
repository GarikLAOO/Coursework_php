<?php

/** @var yii\web\View $this */

use yii\helpers\Html;

$this->title = 'Про блог';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="ab-article-box">
    <h1 class="fw-bold mb-3"><?= Html::encode($this->title) ?></h1>
    <p>
        <strong>AutoBlog</strong> — веборієнтована інформаційна система у формі блогу про автомобілі,
        створена на базі архітектурного шаблону MVC із використанням PHP-фреймворку Yii2 та бази даних SQLite.
    </p>
    <p class="mb-0">
        На платформі читачі можуть переглядати статті за категоріями, шукати матеріали за мітками,
        ділитися публікаціями в соціальних мережах, залишати коментарі та оцінювати статті.
    </p>
</div>