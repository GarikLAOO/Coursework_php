<?php

/** @var yii\web\View $this */
/** @var app\models\Post|null $post */
/** @var array<string, mixed> $result */

use app\models\CommentForm;
use yii\helpers\Html;

$this->title = 'Результат надсилання відгуку';
$this->params['breadcrumbs'][] = ['label' => 'Відгук до допису', 'url' => ['/site/comment', 'post_id' => $result['post_id'] ?? null]];
$this->params['breadcrumbs'][] = $this->title;

$rating = (int) ($result['rating'] ?? 0);
$starsVisual = str_repeat('★', $rating) . str_repeat('☆', max(0, 5 - $rating));
$isPending = ($result['moderation_status'] ?? '') === CommentForm::STATUS_PENDING_REVIEW;
?>

<div class="ab-article-box">
    <div class="alert alert-success d-flex align-items-center mb-4" role="alert">
        <div>
            <strong>Відгук успішно збережено!</strong>
            Дані опрацьовано, оцінку враховано у середньому рейтингу публікації.
        </div>
    </div>

    <h1 class="h3 fw-bold mb-3"><?= Html::encode($this->title) ?></h1>

    <?php if ($post !== null): ?>
        <p class="text-muted mb-4">
            Публікація:
            <strong><?= Html::a(Html::encode($post->title), ['/post/view', 'id' => $post->id]) ?></strong>
        </p>
    <?php endif; ?>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="border rounded p-3 h-100 bg-light">
                <div class="text-muted small mb-1">Ваша оцінка</div>
                <div class="ab-stars-display fs-4"><?= Html::encode($starsVisual) ?></div>
                <div class="fw-bold mt-1"><?= $rating ?> з 5 зірок</div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="border rounded p-3 h-100 bg-light">
                <div class="text-muted small mb-1">Категорія оцінки</div>
                <div class="fs-5 fw-bold text-dark mt-2">
                    <?= Html::encode((string) ($result['rating_category'] ?? '')) ?>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="border rounded p-3 h-100 bg-light">
                <div class="text-muted small mb-1">Середня оцінка допису</div>
                <div class="fs-4 fw-bold text-danger">
                    ★ <?= number_format((float) ($result['average_rating'] ?? 0), 2) ?> / 5
                </div>
                <div class="text-muted small">На основі <?= (int) ($result['reviews_count'] ?? 1) ?> відгуків</div>
            </div>
        </div>
    </div>

    <!-- Результат попередньої автоматизованої модерації -->
    <div class="alert <?= $isPending ? 'alert-warning' : 'alert-info' ?> mb-4">
        <div class="fw-bold mb-1">
            Результат попередньої модерації:
            <code><?= Html::encode((string) ($result['moderation_status'] ?? '')) ?></code>
            — <?= Html::encode((string) ($result['moderation_label'] ?? '')) ?>
        </div>
        <p class="mb-0 small">
            <?= Html::encode((string) ($result['moderation_message'] ?? '')) ?>
        </p>
    </div>

    <!-- Збережений вміст відгуку (безпечне виведення через Html::encode) -->
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Автор: <strong><?= Html::encode((string) ($result['author_name'] ?? '')) ?></strong></span>
            <span class="text-muted small">Дата й час: <?= Html::encode((string) ($result['created_at'] ?? '')) ?></span>
        </div>
        <div class="card-body">
            <p class="mb-0"><?= nl2br(Html::encode((string) ($result['content'] ?? ''))) ?></p>
        </div>
    </div>

    <div class="d-flex flex-wrap gap-2">
        <?= Html::a('Залишити ще один відгук', ['/site/comment', 'post_id' => $result['post_id'] ?? null], [
            'class' => 'btn btn-ab-accent',
        ]) ?>
        <?php if ($post !== null): ?>
            <?= Html::a('Повернутися до статті', ['/post/view', 'id' => $post->id], [
                'class' => 'btn btn-outline-dark',
            ]) ?>
        <?php endif; ?>
        <?= Html::a('На головну', ['/site/index'], ['class' => 'btn btn-outline-secondary']) ?>
    </div>
</div>