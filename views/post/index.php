<?php

/** @var yii\web\View $this */
/** @var app\models\Post $model */

use yii\helpers\Html;
use yii\helpers\HtmlPurifier;

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Адмінпанель', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

$plainText = strip_tags((string) $model->content);
preg_match_all('/[\p{L}\p{N}]+(?:[\'\-’][\p{L}\p{N}]+)*/u', $plainText, $wordMatches);
$wordCount = count($wordMatches[0]);

$noImageSvg = '<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">'
    . '<rect x="3" y="5" width="18" height="14" rx="2" />'
    . '<circle cx="8.5" cy="10.5" r="1.5" />'
    . '<path stroke-linecap="round" stroke-linejoin="round" d="M21 16l-5-5-4 4-2-2-5 5" />'
    . '</svg>';
?>

<div class="admin-post-view">
    <!-- Темна панель керування публікацією -->
    <div class="ab-admin-header">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <span class="ab-admin-eyebrow">Перегляд публікації • ID #<?= $model->id ?></span>
                <div class="h4 fw-bold text-white mb-0">Кабінет автора</div>
                <div class="ab-admin-meta">
                    Попередній перегляд матеріалу та технічні параметри запису в БД
                </div>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <?= Html::a('← До списку', ['index'], [
                    'class' => 'btn btn-ab-ghost-light',
                ]) ?>
                <?= Html::a('На сайті ↗', ['/post/view', 'id' => $model->id], [
                    'class' => 'btn btn-ab-ghost-light',
                    'target' => '_blank',
                    'rel' => 'noopener noreferrer',
                ]) ?>
                <?= Html::a('Редагувати', ['update', 'id' => $model->id], [
                    'class' => 'btn btn-ab-accent px-3 py-2 rounded-3',
                ]) ?>
                <?= Html::a('Видалити', ['delete', 'id' => $model->id], [
                    'class' => 'btn btn-ab-danger-ghost',
                    'data' => [
                        'confirm' => 'Ви впевнені, що хочете видалити цю статтю?',
                        'method' => 'post',
                    ],
                ]) ?>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Основна колонка: прев’ю самої статті -->
        <div class="col-lg-8">
            <article class="ab-article-box">
                <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                    <?php if ($model->category): ?>
                        <span class="ab-category-badge"><?= Html::encode($model->category->name) ?></span>
                    <?php endif; ?>
                    <span class="text-muted small">
                        Дата публікації: <strong><?= Html::encode($model->date) ?></strong>
                    </span>
                    <span class="text-muted small">
                        • Автор: <strong><?= Html::encode($model->author->username ?? '—') ?></strong>
                    </span>
                </div>

                <h1 class="h2 fw-bold mb-4"><?= Html::encode($model->title) ?></h1>

                <div class="mb-4">
                    <?php if (!empty($model->image)): ?>
                        <?= Html::img('@web/' . $model->image, [
                            'alt' => $model->title,
                            'class' => 'ab-article-cover shadow-sm',
                        ]) ?>
                    <?php else: ?>
                        <div class="ab-admin-cover-empty">
                            <?= $noImageSvg ?>
                            <span>Обкладинка для цієї статті не завантажена</span>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="ab-article-content">
                    <?= nl2br(HtmlPurifier::process($model->content)) ?>
                </div>

                <?php if (!empty($model->tags)): ?>
                    <div class="mt-4 pt-3 border-top">
                        <span class="small fw-bold text-uppercase text-muted me-2">Мітки:</span>
                        <?php foreach ($model->tags as $tag): ?>
                            <?= Html::a('#' . Html::encode($tag->name), ['/post/index', 'tag' => $tag->name], [
                                'class' => 'ab-tag-pill',
                                'target' => '_blank',
                            ]) ?>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </article>
        </div>

        <!-- Права колонка: метадані -->
        <div class="col-lg-4">
            <div class="ab-sidebar-card">
                <div class="ab-sidebar-title">Деталі публікації</div>
                <ul class="ab-meta-list">
                    <li>
                        <span class="ab-meta-label">ID запису</span>
                        <span class="ab-admin-id">#<?= $model->id ?></span>
                    </li>
                    <li>
                        <span class="ab-meta-label">Категорія</span>
                        <span class="ab-meta-value">
                            <?php if ($model->category): ?>
                                <span class="ab-admin-cat-badge"><?= Html::encode($model->category->name) ?></span>
                            <?php else: ?>
                                —
                            <?php endif; ?>
                        </span>
                    </li>
                    <li>
                        <span class="ab-meta-label">Автор</span>
                        <span class="ab-meta-value"><?= Html::encode($model->author->username ?? '—') ?></span>
                    </li>
                    <li>
                        <span class="ab-meta-label">Дата</span>
                        <span class="ab-meta-value"><?= Html::encode($model->date) ?></span>
                    </li>
                    <li>
                        <span class="ab-meta-label">Обсяг тексту</span>
                        <span class="ab-meta-value"><?= $wordCount ?> слів</span>
                    </li>
                    <li>
                        <span class="ab-meta-label">Переглядів</span>
                        <span class="ab-meta-value"><?= (int) $model->viewed ?></span>
                    </li>
                    <li>
                        <span class="ab-meta-label">Обкладинка</span>
                        <span class="ab-meta-value">
                            <?= !empty($model->image) ? 'Завантажена' : 'Відсутня' ?>
                        </span>
                    </li>
                    <li>
                        <span class="ab-meta-label">Створено</span>
                        <span class="ab-meta-value"><?= Html::encode($model->created_at ?: '—') ?></span>
                    </li>
                    <li>
                        <span class="ab-meta-label">Оновлено</span>
                        <span class="ab-meta-value"><?= Html::encode($model->updated_at ?: '—') ?></span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>