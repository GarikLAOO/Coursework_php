<?php

/** @var yii\web\View $this */
/** @var app\models\Post $post */

use yii\helpers\Html;
use yii\helpers\StringHelper;
?>

<article class="ab-post-card">
    <a href="<?= \yii\helpers\Url::to(['/post/view', 'id' => $post->id]) ?>" class="text-decoration-none">
        <?php if (!empty($post->image)): ?>
            <?= Html::img('@web/' . $post->image, [
                'alt' => $post->title,
                'class' => 'ab-post-thumb',
            ]) ?>
        <?php else: ?>
            <div class="ab-post-placeholder">AutoBlog • Огляд</div>
        <?php endif; ?>
    </a>

    <div class="p-3 d-flex flex-column flex-grow-1">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <?php if ($post->category): ?>
                <?= Html::a(Html::encode($post->category->name), ['/post/index', 'slug' => $post->category->slug], [
                    'class' => 'ab-category-badge',
                ]) ?>
            <?php endif; ?>
            <small class="text-muted"><?= Html::encode($post->date) ?></small>
        </div>

        <h5 class="fw-bold mb-2">
            <?= Html::a(Html::encode($post->title), ['/post/view', 'id' => $post->id], [
                'class' => 'text-dark text-decoration-none',
            ]) ?>
        </h5>

        <p class="text-muted small mb-3 flex-grow-1">
            <?= Html::encode(StringHelper::truncateWords(strip_tags($post->content), 22, '...')) ?>
        </p>

        <?php if (!empty($post->tags)): ?>
            <div class="mb-3">
                <?php foreach ($post->tags as $tag): ?>
                    <?= Html::a('#' . Html::encode($tag->name), ['/post/index', 'tag' => $tag->name], [
                        'class' => 'ab-tag-pill',
                    ]) ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php
            $reviewsCount = $post->getReviewsCount();
            $avgRating = $post->getAverageRating();
            ?>
            <div class="small text-muted mb-2 d-flex justify-content-between align-items-center">
                <span>
                    <span class="text-muted small" title="Кількість переглядів">
                        👁 <?= (int) $post->viewed ?>
                    </span>
                    <?php if ($reviewsCount > 0): ?>
                        <span class="text-warning fw-bold">★ <?= number_format($avgRating, 2) ?></span>
                        <span>(<?= $reviewsCount ?> відг.)</span>
                    <?php else: ?>
                        <span>Відгуків ще немає</span>
                    <?php endif; ?>
                </span>
                <?= Html::a('Оцінити', ['/site/comment', 'post_id' => $post->id], ['class' => 'text-danger text-decoration-none']) ?>
            </div>
        <div class="d-flex justify-content-between align-items-center pt-2 border-top">
            <small class="text-muted">Автор: <?= Html::encode($post->author->username ?? 'Редакція') ?></small>
            <?= Html::a('Читати далі →', ['/post/view', 'id' => $post->id], [
                'class' => 'btn btn-sm btn-ab-accent',
            ]) ?>
        </div>
    </div>
</article>