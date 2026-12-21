<?php

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */
/** @var app\models\Category[] $categories */
/** @var app\models\Tag[] $tags */
/** @var app\models\Category|null $activeCategory */
/** @var string[] $selectedTags */
/** @var string $searchQuery */

use yii\bootstrap5\LinkPager;
use yii\helpers\Html;

$this->title = $activeCategory ? 'Категорія: ' . $activeCategory->name : 'Усі публікації';
$this->params['breadcrumbs'][] = ['label' => 'Статті', 'url' => ['/post/index']];
if ($activeCategory) {
    $this->params['breadcrumbs'][] = $activeCategory->name;
}

$posts = $dataProvider->getModels();
$totalFound = $dataProvider->getTotalCount();
$currentSlug = $activeCategory ? $activeCategory->slug : null;
$hasFilters = $activeCategory !== null || !empty($selectedTags) || $searchQuery !== '';

$buildFilterUrl = static function (?string $slug, array $tagsList, string $q): array {
    $params = ['/post/index'];
    if ($slug !== null && $slug !== '') {
        $params['slug'] = $slug;
    }
    if (!empty($tagsList)) {
        $params['tags'] = array_values($tagsList);
    }
    if ($q !== '') {
        $params['q'] = $q;
    }
    return $params;
};
?>

<div class="row">
    <div class="col-lg-8">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <h1 class="h2 fw-bold mb-1"><?= Html::encode($this->title) ?></h1>
                <div class="text-muted small">
                    Знайдено публікацій: <strong><?= $totalFound ?></strong>
                </div>
            </div>

            <?php if ($hasFilters): ?>
                <?= Html::a('Скинути всі фільтри', ['/post/index'], [
                    'class' => 'btn btn-sm btn-outline-secondary',
                ]) ?>
            <?php endif; ?>
        </div>

        <!-- Панель активних фільтрів -->
        <?php if ($hasFilters): ?>
            <div class="ab-active-filters mb-4">
                <span class="small fw-semibold text-muted me-1">Активні фільтри:</span>

                <?php if ($searchQuery !== ''): ?>
                    <?= Html::a(
                        'Пошук: «' . Html::encode($searchQuery) . '» <span class="ms-1">×</span>',
                        $buildFilterUrl($currentSlug, $selectedTags, ''),
                        ['class' => 'ab-filter-chip', 'title' => 'Прибрати пошуковий запит']
                    ) ?>
                <?php endif; ?>

                <?php if ($activeCategory !== null): ?>
                    <?= Html::a(
                        'Категорія: ' . Html::encode($activeCategory->name) . ' <span class="ms-1">×</span>',
                        $buildFilterUrl(null, $selectedTags, $searchQuery),
                        ['class' => 'ab-filter-chip', 'title' => 'Прибрати категорію']
                    ) ?>
                <?php endif; ?>

                <?php foreach ($selectedTags as $activeTag): ?>
                    <?php $remainingTags = array_values(array_diff($selectedTags, [$activeTag])); ?>
                    <?= Html::a(
                        '#' . Html::encode($activeTag) . ' <span class="ms-1">×</span>',
                        $buildFilterUrl($currentSlug, $remainingTags, $searchQuery),
                        ['class' => 'ab-filter-chip ab-filter-chip-tag', 'title' => 'Прибрати мітку']
                    ) ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if (empty($posts)): ?>
            <div class="ab-admin-card p-4 text-center">
                <p class="fw-semibold mb-1">За вибраною комбінацією фільтрів нічого не знайдено</p>
                <p class="text-muted small mb-3">Спробуйте прибрати одну з міток або змінити пошуковий запит.</p>
                <?= Html::a('Показати всі статті', ['/post/index'], ['class' => 'btn btn-ab-accent btn-sm']) ?>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($posts as $post): ?>
                    <div class="col-md-6">
                        <?= $this->render('_card', ['post' => $post]) ?>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="mt-4 d-flex justify-content-center">
                <?= LinkPager::widget(['pagination' => $dataProvider->pagination]) ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="col-lg-4">
        <?= $this->render('_sidebar', [
            'categories' => $categories,
            'tags' => $tags,
            'activeCategory' => $activeCategory,
            'selectedTags' => $selectedTags,
            'searchQuery' => $searchQuery,
        ]) ?>
    </div>
</div>