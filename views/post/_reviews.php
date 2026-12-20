<?php

/** @var yii\web\View $this */
/** @var app\models\Post $post */

use app\models\CommentForm;
use yii\helpers\Html;

$reviews = $post->reviews;
$reviewsCount = count($reviews);
$avgRating = $post->getAverageRating();
?>

<section id="reviews-section" class="ab-article-box mt-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4 pb-3 border-bottom">
        <div>
            <h2 class="h4 fw-bold mb-1">
                Відгуки та оцінки
                <span class="badge bg-dark ms-1"><?= $reviewsCount ?></span>
            </h2>
            <div class="text-muted small">
                <?php if ($reviewsCount > 0 && $avgRating !== null): ?>
                    <?php $rounded = (int) round($avgRating); ?>
                    Середня оцінка:
                    <span class="ab-stars-display ms-1">
                        <?= str_repeat('★', $rounded) . str_repeat('☆', 5 - $rounded) ?>
                    </span>
                    <strong class="text-dark ms-1"><?= number_format($avgRating, 2) ?> / 5</strong>
                <?php else: ?>
                    Оцінок поки немає — станьте першим, хто оцінить цю статтю
                <?php endif; ?>
            </div>
        </div>

        <?= Html::a('★ Оцінити статтю', ['/site/comment', 'post_id' => $post->id], [
            'class' => 'btn btn-ab-accent',
        ]) ?>
    </div>

    <?php if (empty($reviews)): ?>
        <p class="text-muted mb-0">
            До цієї публікації ще не залишили жодного відгуку.
        </p>
    <?php else: ?>
        <div class="d-flex flex-column gap-3">
            <?php foreach ($reviews as $review): ?>
                <?php
                $stars = max(1, min(5, (int) $review->rating));
                $categoryLabel = CommentForm::getRatingCategory($stars);
                $isPending = $review->moderation_status === CommentForm::STATUS_PENDING_REVIEW;
                ?>
                <div class="ab-review-card">
                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
                        <div>
                            <strong class="text-dark"><?= Html::encode($review->author_name) ?></strong>
                            <span class="text-muted small ms-2"><?= Html::encode($review->created_at) ?></span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="ab-stars-display" aria-label="<?= $stars ?> з 5">
                                <?= str_repeat('★', $stars) . str_repeat('☆', 5 - $stars) ?>
                            </span>
                            <span class="badge bg-light text-dark border"><?= Html::encode($categoryLabel) ?></span>
                        </div>
                    </div>

                    <p class="ab-review-text mb-2">
                        <?= nl2br(Html::encode($review->content)) ?>
                    </p>

                    <div>
                        <span class="badge <?= $isPending ? 'bg-warning text-dark' : 'bg-success' ?>" style="font-size: 0.72rem;">
                            <?= $isPending ? 'Очікує перевірки модератора' : 'Попередню перевірку пройдено' ?>
                        </span>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>