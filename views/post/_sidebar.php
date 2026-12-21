<?php

/** @var yii\web\View $this */
/** @var app\models\Category[] $categories */
/** @var app\models\Tag[] $tags */
/** @var app\models\Category|null $activeCategory */
/** @var string[] $selectedTags */
/** @var string $searchQuery */
/** @var app\models\Post[]|null $popularPosts */
/** @var app\models\Post[]|null $recentPosts */

use app\models\Post;
use yii\helpers\Html;
use yii\helpers\Url;

$activeCategory = $activeCategory ?? null;
$selectedTags = $selectedTags ?? [];
$searchQuery = $searchQuery ?? '';
$popularPosts = $popularPosts ?? Post::getPopularPosts(3);
$recentPosts = $recentPosts ?? Post::getRecentPosts(3);
$currentSlug = $activeCategory ? $activeCategory->slug : null;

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

<!-- Пошук за назвою, текстом або мітками -->
<div class="ab-sidebar-card">
    <div class="ab-sidebar-title">Пошук публікацій</div>
    <?= Html::beginForm(Url::to(['/post/index']), 'get', ['class' => 'd-flex gap-2']) ?>
        <?php if ($currentSlug !== null): ?>
            <?= Html::hiddenInput('slug', $currentSlug) ?>
        <?php endif; ?>
        <?php foreach ($selectedTags as $activeTag): ?>
            <?= Html::hiddenInput('tags[]', $activeTag) ?>
        <?php endforeach; ?>

        <?= Html::textInput('q', $searchQuery, [
            'class' => 'form-control',
            'placeholder' => 'Назва, текст або мітка...',
            'aria-label' => 'Пошук публікацій',
        ]) ?>
        <?= Html::submitButton('Знайти', ['class' => 'btn btn-ab-accent flex-shrink-0']) ?>
    <?= Html::endForm() ?>
</div>

<!-- Категорії -->
<div class="ab-sidebar-card">
    <div class="ab-sidebar-title">Категорії</div>
    <ul class="list-unstyled mb-0 ab-sidebar-list">
        <li>
            <?= Html::a(
                'Усі публікації',
                $buildFilterUrl(null, $selectedTags, $searchQuery),
                ['class' => 'ab-sidebar-cat-link' . ($activeCategory === null ? ' active' : '')]
            ) ?>
        </li>
        <?php foreach ($categories as $category): ?>
            <?php
            $isCatActive = $activeCategory !== null && (int) $activeCategory->id === (int) $category->id;
            // Повторний клік по активній категорії знімає її, зберігаючи мітки й пошук
            $targetSlug = $isCatActive ? null : $category->slug;
            ?>
            <li>
                <?= Html::a(
                    '<span>' . Html::encode($category->name) . '</span>'
                    . '<span class="badge rounded-pill ' . ($isCatActive ? 'bg-danger' : 'bg-secondary') . '">'
                    . count($category->posts)
                    . '</span>',
                    $buildFilterUrl($targetSlug, $selectedTags, $searchQuery),
                    ['class' => 'ab-sidebar-cat-link d-flex justify-content-between align-items-center' . ($isCatActive ? ' active' : '')]
                ) ?>
            </li>
        <?php endforeach; ?>
    </ul>
</div>

<!-- Популярні мітки (мультивибір) -->
<div class="ab-sidebar-card">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <div class="ab-sidebar-title mb-0">Популярні мітки</div>
        <?php if (!empty($selectedTags)): ?>
            <span class="badge bg-danger rounded-pill"><?= count($selectedTags) ?></span>
        <?php endif; ?>
    </div>
    <p class="small text-muted mb-2">Можна обрати кілька міток одночасно</p>

    <div>
        <?php foreach ($tags as $tag): ?>
            <?php
            $isTagActive = in_array($tag->name, $selectedTags, true);
            $nextTags = $isTagActive
                ? array_values(array_diff($selectedTags, [$tag->name]))
                : array_merge($selectedTags, [$tag->name]);
            ?>
            <?= Html::a(
                '#' . Html::encode($tag->name) . ($isTagActive ? ' ×' : ''),
                $buildFilterUrl($currentSlug, $nextTags, $searchQuery),
                ['class' => 'ab-tag-pill' . ($isTagActive ? ' active' : '')]
            ) ?>
        <?php endforeach; ?>
    </div>
</div>

<!-- Популярні статті (за переглядами) -->
<?php if (!empty($popularPosts)): ?>
    <div class="ab-sidebar-card">
        <div class="ab-sidebar-title">Популярні статті</div>
        <div class="ab-mini-posts">
            <?php foreach ($popularPosts as $item): ?>
                <div class="ab-mini-post">
                    <?php if (!empty($item->image)): ?>
                        <?= Html::a(
                            Html::img('@web/' . $item->image, [
                                'alt' => $item->title,
                                'class' => 'ab-mini-post-thumb',
                            ]),
                            ['/post/view', 'id' => $item->id]
                        ) ?>
                    <?php else: ?>
                        <?= Html::a('AB', ['/post/view', 'id' => $item->id], [
                            'class' => 'ab-mini-post-thumb ab-mini-post-placeholder',
                        ]) ?>
                    <?php endif; ?>

                    <div class="min-w-0">
                        <?= Html::a(Html::encode($item->title), ['/post/view', 'id' => $item->id], [
                            'class' => 'ab-mini-post-title',
                        ]) ?>
                        <div class="ab-mini-post-meta">
                            <span><?= Html::encode($item->date) ?></span>
                            <span>• 👁 <?= (int) $item->viewed ?></span>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
<?php endif; ?>

<!-- Останні статті -->
<?php if (!empty($recentPosts)): ?>
    <div class="ab-sidebar-card">
        <div class="ab-sidebar-title">Останні статті</div>
        <div class="ab-mini-posts">
            <?php foreach ($recentPosts as $item): ?>
                <div class="ab-mini-post">
                    <?php if (!empty($item->image)): ?>
                        <?= Html::a(
                            Html::img('@web/' . $item->image, [
                                'alt' => $item->title,
                                'class' => 'ab-mini-post-thumb',
                            ]),
                            ['/post/view', 'id' => $item->id]
                        ) ?>
                    <?php else: ?>
                        <?= Html::a('AB', ['/post/view', 'id' => $item->id], [
                            'class' => 'ab-mini-post-thumb ab-mini-post-placeholder',
                        ]) ?>
                    <?php endif; ?>

                    <div class="min-w-0">
                        <?= Html::a(Html::encode($item->title), ['/post/view', 'id' => $item->id], [
                            'class' => 'ab-mini-post-title',
                        ]) ?>
                        <div class="ab-mini-post-meta">
                            <?php if ($item->category): ?>
                                <span><?= Html::encode($item->category->name) ?></span> •
                            <?php endif; ?>
                            <span><?= Html::encode($item->date) ?></span>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
<?php endif; ?>