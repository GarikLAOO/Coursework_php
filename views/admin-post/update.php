<?php

/** @var yii\web\View $this */
/** @var app\models\Post $model */
/** @var array $categories */

use yii\helpers\Html;

$this->title = 'Редагування: ' . $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Адмінпанель', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->title, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Редагування';
?>

<div class="admin-post-update">
    <div class="ab-admin-header">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div class="min-w-0">
                <span class="ab-admin-eyebrow">Редагування • ID #<?= $model->id ?></span>
                <h1><?= Html::encode($model->title) ?></h1>
                <div class="ab-admin-meta">
                    Змініть текст, категорію, мітки або оновіть обкладинку публікації
                </div>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <?= Html::a('← До списку', ['index'], ['class' => 'btn btn-ab-ghost-light']) ?>
                <?= Html::a('Перегляд', ['view', 'id' => $model->id], ['class' => 'btn btn-ab-ghost-light']) ?>
                <?= Html::a('На сайті ↗', ['/post/view', 'id' => $model->id], [
                    'class' => 'btn btn-ab-ghost-light',
                    'target' => '_blank',
                    'rel' => 'noopener noreferrer',
                ]) ?>
            </div>
        </div>
    </div>

    <?= $this->render('_form', [
        'model' => $model,
        'categories' => $categories,
    ]) ?>
</div>