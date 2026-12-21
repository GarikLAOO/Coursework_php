<?php

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */
/** @var string $search */

use yii\bootstrap5\LinkPager;
use yii\helpers\Html;
use yii\helpers\StringHelper;
use yii\helpers\Url;

$this->title = 'Адмінпанель — Коментарі';
$this->params['breadcrumbs'][] = ['label' => 'Адмінпанель', 'url' => ['/admin-post/index']];
$this->params['breadcrumbs'][] = 'Коментарі';

$comments = $dataProvider->getModels();
$totalCount = $dataProvider->getTotalCount();
$pagination = $dataProvider->pagination;
?>

<div class="admin-comment-index">
    <div class="ab-admin-header">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <span class="ab-admin-eyebrow">Модерація</span>
                <h1><?= Html::encode($this->title) ?></h1>
                <div class="ab-admin-meta">
                    Усього коментарів і відповідей: <strong class="text-white"><?= $totalCount ?></strong>
                </div>
            </div>

            <?= Html::beginForm(Url::to(['index']), 'get', ['class' => 'd-flex gap-2']) ?>
                <?= Html::textInput('q', $search, [
                    'class' => 'form-control form-control-sm',
                    'placeholder' => 'Пошук за текстом або автором...',
                    'style' => 'min-width: 240px;',
                ]) ?>
                <?= Html::submitButton('Знайти', ['class' => 'btn btn-ab-accent btn-sm px-3']) ?>
                <?php if ($search !== ''): ?>
                    <?= Html::a('Скинути', ['index'], ['class' => 'btn btn-ab-ghost-light btn-sm']) ?>
                <?php endif; ?>
            <?= Html::endForm() ?>
        </div>
    </div>

    <?= $this->render('/admin-post/_tabs') ?>

    <?php if (empty($comments)): ?>
        <div class="ab-admin-card p-5 text-center text-muted">
            Коментарів за вашим запитом не знайдено.
        </div>
    <?php else: ?>
        <div class="ab-admin-card">
            <div class="table-responsive">
                <table class="table ab-admin-table">
                    <thead>
                        <tr>
                            <th style="width: 64px;">ID</th>
                            <th style="width: 170px;">Автор</th>
                            <th>Текст коментаря</th>
                            <th style="width: 230px;">Стаття</th>
                            <th style="width: 145px;">Дата</th>
                            <th class="text-end" style="width: 130px;">Дії</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($comments as $comment): ?>
                            <?php
                            $authorLabel = $comment->user->username ?? ($comment->author_name ?? 'Гість');
                            $isReply = !empty($comment->parent_id);
                            ?>
                            <tr>
                                <td><span class="ab-admin-id">#<?= $comment->id ?></span></td>
                                <td>
                                    <div class="fw-semibold text-dark"><?= Html::encode($authorLabel) ?></div>
                                    <div class="small text-muted">
                                        <?= $isReply ? 'Відповідь на #' . (int) $comment->parent_id : 'Основний' ?>
                                    </div>
                                </td>
                                <td class="text-break" style="max-width: 340px;">
                                    <?= Html::encode(StringHelper::truncate((string) $comment->content, 160)) ?>
                                </td>
                                <td>
                                    <?php if ($comment->post): ?>
                                        <?= Html::a(
                                            Html::encode(StringHelper::truncate($comment->post->title, 48)),
                                            ['/post/view', 'id' => $comment->post->id, '#' => 'comments-section'],
                                            ['class' => 'ab-admin-post-title small', 'target' => '_blank']
                                        ) ?>
                                    <?php else: ?>
                                        <span class="text-muted small">Статтю видалено</span>
                                    <?php endif; ?>
                                </td>
                                <td><span class="ab-admin-date"><?= Html::encode($comment->created_at ?? '—') ?></span></td>
                                <td class="text-end">
                                    <?= Html::a('Видалити', ['delete', 'id' => $comment->id], [
                                        'class' => 'ab-action-btn ab-action-delete',
                                        'data' => [
                                            'confirm' => $isReply
                                                ? 'Видалити цю відповідь?'
                                                : 'Видалити цей коментар разом із відповідями (якщо вони є)?',
                                            'method' => 'post',
                                        ],
                                    ]) ?>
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