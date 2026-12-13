<?php

/** @var yii\web\View $this */
/** @var app\models\Post $model */

use yii\helpers\Html;
use yii\helpers\HtmlPurifier;

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Адмінпанель', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="admin-post-view">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1><?= Html::encode($model->title) ?></h1>
        <div>
            <?= Html::a('Редагувати', ['update', 'id' => $model->id], ['class' => 'btn btn-warning']) ?>
            <?= Html::a('Видалити', ['delete', 'id' => $model->id], [
                'class' => 'btn btn-danger',
                'data' => [
                    'confirm' => 'Видалити цю статтю?',
                    'method' => 'post',
                ],
            ]) ?>
            <?= Html::a('До списку', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
        </div>
    </div>

    <p class="text-muted">
        Категорія: <strong><?= Html::encode($model->category->name ?? '—') ?></strong> |
        Дата: <strong><?= Html::encode($model->date) ?></strong> |
        Автор: <strong><?= Html::encode($model->author->username ?? '—') ?></strong>
    </p>

    <?php if (!empty($model->tags)): ?>
        <p>
            <?php foreach ($model->tags as $tag): ?>
                <span class="badge bg-secondary">#<?= Html::encode($tag->name) ?></span>
            <?php endforeach; ?>
        </p>
    <?php endif; ?>

    <?php if (!empty($model->image)): ?>
        <div class="mb-3">
            <?= Html::img('@web/' . $model->image, [
                'alt' => $model->title,
                'class' => 'img-fluid rounded shadow-sm',
                'style' => 'max-height: 420px; object-fit: cover;',
            ]) ?>
        </div>
    <?php endif; ?>
    
    <div class="card">
        <div class="card-body">
            <?= nl2br(HtmlPurifier::process($model->content)) ?>
        </div>
    </div>
</div>