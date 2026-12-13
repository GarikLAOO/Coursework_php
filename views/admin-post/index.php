<?php

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

use yii\bootstrap5\LinkPager;
use yii\helpers\Html;

$this->title = 'Адмінпанель — Публікації';
$this->params['breadcrumbs'][] = $this->title;
$posts = $dataProvider->getModels();
?>

<div class="admin-post-index">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1><?= Html::encode($this->title) ?></h1>
        <div>
            <?= Html::a('Категорії', ['/admin-category/index'], ['class' => 'btn btn-outline-dark me-2']) ?>
            <?= Html::a('+ Нова стаття', ['create'], ['class' => 'btn btn-success']) ?>
        </div>
    </div>

    <?php if (empty($posts)): ?>
        <div class="alert alert-info">Публікацій поки немає. Створіть першу статтю про автомобілі!</div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Заголовок</th>
                        <th>Категорія</th>
                        <th>Дата</th>
                        <th>Мітки</th>
                        <th style="width: 220px;">Дії</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($posts as $post): ?>
                        <tr>
                            <td><?= $post->id ?></td>
                            <td><?= Html::encode($post->title) ?></td>
                            <td><?= Html::encode($post->category->name ?? '—') ?></td>
                            <td><?= Html::encode($post->date) ?></td>
                            <td>
                                <?php foreach ($post->tags as $tag): ?>
                                    <span class="badge bg-secondary"><?= Html::encode($tag->name) ?></span>
                                <?php endforeach; ?>
                            </td>
                            <td>
                                <?= Html::a('Перегляд', ['view', 'id' => $post->id], ['class' => 'btn btn-sm btn-outline-primary']) ?>
                                <?= Html::a('Змінити', ['update', 'id' => $post->id], ['class' => 'btn btn-sm btn-outline-warning']) ?>
                                <?= Html::a('Видалити', ['delete', 'id' => $post->id], [
                                    'class' => 'btn btn-sm btn-outline-danger',
                                    'data' => [
                                        'confirm' => 'Ви впевнені, що хочете видалити цю статтю?',
                                        'method' => 'post',
                                    ],
                                ]) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <?= LinkPager::widget(['pagination' => $dataProvider->pagination]) ?>
    <?php endif; ?>
</div>