<?php

/** @var yii\web\View $this */
/** @var app\models\Category[] $categories */
/** @var app\models\Tag[] $tags */
/** @var app\models\Category|null $currentCategory */
/** @var string $tagQuery */

use yii\helpers\Html;

$currentCategory = $currentCategory ?? null;
$tagQuery = $tagQuery ?? '';
?>

<aside>
    <div class="ab-sidebar-card">
        <div class="ab-sidebar-title">Пошук за мітками</div>
        <?= Html::beginForm(['/post/index'], 'get') ?>
            <div class="input-group">
                <?= Html::textInput('tag', $tagQuery, [
                    'class' => 'form-control',
                    'placeholder' => 'Наприклад: BMW або дизель...',
                ]) ?>
                <?= Html::submitButton('Знайти', ['class' => 'btn btn-ab-accent']) ?>
            </div>
        <?= Html::endForm() ?>
    </div>

    <div class="ab-sidebar-card">
        <div class="ab-sidebar-title">Категорії</div>
        <div class="list-group list-group-flush">
            <?= Html::a(
                '<span>Усі публікації</span>',
                ['/post/index'],
                ['class' => 'list-group-item list-group-item-action d-flex justify-content-between align-items-center px-0' . ($currentCategory === null ? ' fw-bold text-danger' : '')]
            ) ?>
            <?php foreach ($categories as $category): ?>
                <?php $isActive = $currentCategory && $currentCategory->id === $category->id; ?>
                <?= Html::a(
                    '<span>' . Html::encode($category->name) . '</span>'
                    . '<span class="badge bg-secondary rounded-pill">' . count($category->posts) . '</span>',
                    ['/post/index', 'slug' => $category->slug],
                    ['class' => 'list-group-item list-group-item-action d-flex justify-content-between align-items-center px-0' . ($isActive ? ' fw-bold text-danger' : '')]
                ) ?>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="ab-sidebar-card">
        <div class="ab-sidebar-title">Популярні мітки</div>
        <?php if (empty($tags)): ?>
            <p class="text-muted small mb-0">Мітки з’являться після публікації статей.</p>
        <?php else: ?>
            <div>
                <?php foreach ($tags as $tag): ?>
                    <?= Html::a('#' . Html::encode($tag->name), ['/post/index', 'tag' => $tag->name], [
                        'class' => 'ab-tag-pill',
                    ]) ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</aside>