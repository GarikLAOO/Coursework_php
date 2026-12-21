<?php

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

use yii\bootstrap5\LinkPager;
use yii\helpers\Html;

$this->title = 'Адмінпанель — Публікації';
$this->params['breadcrumbs'][] = $this->title;

$posts = $dataProvider->getModels();
$totalCount = $dataProvider->getTotalCount();
$pagination = $dataProvider->pagination;
$shownFrom = $totalCount > 0 ? $pagination->offset + 1 : 0;
$shownTo = min($pagination->offset + count($posts), $totalCount);

$noImageSvg = '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">'
    . '<rect x="3" y="5" width="18" height="14" rx="2" />'
    . '<circle cx="8.5" cy="10.5" r="1.5" />'
    . '<path stroke-linecap="round" stroke-linejoin="round" d="M21 16l-5-5-4 4-2-2-5 5" />'
    . '</svg>';
?>

<div class="admin-post-index">
    <!-- Фірмова шапка кабінету автора -->
    <div class="ab-admin-header">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <span class="ab-admin-eyebrow">Кабінет автора</span>
                <h1><?= Html::encode($this->title) ?></h1>
                <div class="ab-admin-meta">
                    Усього матеріалів у блозі: <strong class="text-white"><?= $totalCount ?></strong>
                    <?php if ($totalCount > 0): ?>
                        • Показано <?= $shownFrom ?>–<?= $shownTo ?>
                    <?php endif; ?>
                </div>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <?= Html::a('Категорії', ['/admin-category/index'], [
                    'class' => 'btn btn-ab-ghost-light',
                ]) ?>
                <?= Html::a('+ Нова стаття', ['create'], [
                    'class' => 'btn btn-ab-accent px-3 py-2 rounded-3',
                ]) ?>
            </div>
        </div>
    </div>
    <?= $this->render('/admin-post/_tabs') ?>

    <?php if (empty($posts)): ?>
        <div class="ab-admin-card p-5 text-center">
            <h2 class="h5 fw-bold mb-2">Публікацій поки немає</h2>
            <p class="text-muted mb-3">Створіть першу статтю про автомобілі, щоб наповнити стрічку AutoBlog.</p>
            <?= Html::a('+ Створити першу статтю', ['create'], ['class' => 'btn btn-ab-accent']) ?>
        </div>
    <?php else: ?>
        <div class="ab-admin-card">
            <div class="table-responsive">
                <table class="table ab-admin-table">
                    <thead>
                        <tr>
                            <th style="width: 64px;">ID</th>
                            <th>Публікація</th>
                            <th style="width: 160px;">Категорія</th>
                            <th style="width: 120px;">Дата</th>
                            <th class="text-end" style="width: 240px;">Дії</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($posts as $post): ?>
                            <tr>
                                <td>
                                    <span class="ab-admin-id">#<?= $post->id ?></span>
                                </td>
                                <td>
                                    <div class="d-flex align-items-start gap-3">
                                        <?php if (!empty($post->image)): ?>
                                            <?= Html::img('@web/' . $post->image, [
                                                'alt' => $post->title,
                                                'class' => 'ab-admin-thumb',
                                            ]) ?>
                                        <?php else: ?>
                                            <div class="ab-admin-thumb-empty" title="Зображення відсутнє">
                                                <?= $noImageSvg ?>
                                            </div>
                                        <?php endif; ?>

                                        <div class="min-w-0">
                                            <?= Html::a(Html::encode($post->title), ['view', 'id' => $post->id], [
                                                'class' => 'ab-admin-post-title',
                                            ]) ?>

                                            <?php if (!empty($post->tags)): ?>
                                                <div class="ab-admin-tags">
                                                    <?php foreach ($post->tags as $tag): ?>
                                                        <span class="ab-admin-tag">#<?= Html::encode($tag->name) ?></span>
                                                    <?php endforeach; ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <?php if ($post->category): ?>
                                        <span class="ab-admin-cat-badge"><?= Html::encode($post->category->name) ?></span>
                                    <?php else: ?>
                                        <span class="text-muted">—</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="ab-admin-date"><?= Html::encode($post->date) ?></span>
                                </td>
                                <td class="text-end">
                                    <div class="ab-admin-actions">
                                        <?= Html::a('Перегляд', ['view', 'id' => $post->id], [
                                            'class' => 'ab-action-btn ab-action-view',
                                        ]) ?>
                                        <?= Html::a('Змінити', ['update', 'id' => $post->id], [
                                            'class' => 'ab-action-btn ab-action-edit',
                                        ]) ?>
                                        <?= Html::a('Видалити', ['delete', 'id' => $post->id], [
                                            'class' => 'ab-action-btn ab-action-delete',
                                            'data' => [
                                                'confirm' => 'Ви впевнені, що хочете видалити цю статтю?',
                                                'method' => 'post',
                                            ],
                                        ]) ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="ab-admin-footer">
                <div class="text-muted small">
                    Сторінка <strong><?= $pagination->getPage() + 1 ?></strong> із <strong><?= max(1, $pagination->getPageCount()) ?></strong>
                </div>
                <?= LinkPager::widget(['pagination' => $pagination]) ?>
            </div>
        </div>
    <?php endif; ?>
</div>