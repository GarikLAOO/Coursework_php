<?php

/** @var yii\web\View $this */
/** @var app\models\CommentForm $model */
/** @var app\models\Post|null $post */
/** @var app\models\Post[] $posts */
/** @var array<int, array<string, mixed>> $existingReviews */
/** @var float $currentAverage */

use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\HtmlPurifier;
use yii\helpers\StringHelper;
use yii\widgets\ActiveForm;

$this->title = $post ? 'Відгук до допису: ' . $post->title : 'Відгук до допису блогу';
$this->params['breadcrumbs'][] = $this->title;

$postOptions = ArrayHelper::map($posts, 'id', 'title');
?>

<div class="row">
    <!-- Блок перегляду допису та форми відгуку -->
    <div class="col-lg-8 mb-4">
        <?php if ($post !== null): ?>
            <article class="ab-article-box mb-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                    <div>
                        <?php if ($post->category): ?>
                            <span class="ab-category-badge"><?= Html::encode($post->category->name) ?></span>
                        <?php endif; ?>
                        <span class="text-muted small ms-2"><?= Html::encode($post->date) ?></span>
                    </div>
                    <div class="fw-semibold text-warning-emphasis">
                        Середня оцінка:
                        <span class="badge bg-warning text-dark fs-6">
                            ★ <?= $currentAverage > 0 ? number_format($currentAverage, 2) : '—' ?> / 5
                        </span>
                        <span class="text-muted small">(<?= count($existingReviews) ?> відг.)</span>
                    </div>
                </div>

                <h1 class="h3 fw-bold mb-3">
                    <?= Html::a(Html::encode($post->title), ['/post/view', 'id' => $post->id], [
                        'class' => 'text-dark text-decoration-none',
                    ]) ?>
                </h1>

                <?php if (!empty($post->image)): ?>
                    <div class="mb-3">
                        <?= Html::img('@web/' . $post->image, [
                            'alt' => $post->title,
                            'class' => 'ab-article-cover',
                            'style' => 'max-height: 280px;',
                        ]) ?>
                    </div>
                <?php endif; ?>

                <div class="text-muted">
                    <?= nl2br(Html::encode(StringHelper::truncateWords(strip_tags(HtmlPurifier::process($post->content)), 55, '...'))) ?>
                </div>

                <div class="mt-3">
                    <?= Html::a('Читати повну статтю →', ['/post/view', 'id' => $post->id], [
                        'class' => 'btn btn-sm btn-outline-dark',
                    ]) ?>
                </div>
            </article>
        <?php endif; ?>

        <section class="ab-article-box">
            <h2 class="h4 fw-bold mb-3">Оцінити допис та залишити відгук</h2>

            <?php $form = ActiveForm::begin([
                'id' => 'review-comment-form',
                'enableClientValidation' => false,
                'fieldConfig' => [
                    'errorOptions' => ['class' => 'text-danger small mt-1'],
                ],
            ]); ?>

            <?php if (!empty($postOptions)): ?>
                <div class="mb-3">
                    <?= $form->field($model, 'post_id')->dropDownList($postOptions, [
                        'class' => 'form-select',
                    ]) ?>
                </div>
            <?php endif; ?>

            <div class="mb-3">
                <?= $form->field($model, 'author_name')->textInput([
                    'class' => 'form-control',
                    'maxlength' => 50,
                    'placeholder' => 'Введіть ваше ім’я (від 2 до 50 символів)',
                ]) ?>
            </div>

            <div class="mb-3">
                <?= $form->field($model, 'rating')->radioList(
                    [5 => '5', 4 => '4', 3 => '3', 2 => '2', 1 => '1'],
                    [
                        'class' => 'ab-star-rating',
                        'item' => static function ($index, $label, $name, $checked, $value) {
                            $id = 'rating-star-' . $value;
                            $checkedAttr = $checked ? ' checked' : '';
                            return '<input type="radio" id="' . $id . '" name="' . Html::encode($name) . '" value="' . Html::encode($value) . '"' . $checkedAttr . '>'
                                . '<label for="' . $id . '" title="' . Html::encode($value) . ' з 5 зірок">★</label>';
                        },
                    ]
                ) ?>
                <div class="form-text">Натисніть на зірочку: 1–2 — низька, 3 — середня, 4–5 — висока оцінка.</div>
            </div>

            <div class="mb-3">
                <?= $form->field($model, 'content')->textarea([
                    'rows' => 5,
                    'class' => 'form-control',
                    'placeholder' => 'Напишіть ваш відгук про статтю (від 10 до 1000 символів)...',
                ]) ?>
            </div>

            <?= Html::submitButton('Надіслати відгук', ['class' => 'btn btn-ab-accent px-4']) ?>

            <?php ActiveForm::end(); ?>
        </section>
    </div>

    <!-- Бічна колонка зі збереженими відгуками -->
    <div class="col-lg-4">
        <div class="ab-sidebar-card">
            <div class="ab-sidebar-title">Останні відгуки (<?= count($existingReviews) ?>)</div>

            <?php if (empty($existingReviews)): ?>
                <p class="text-muted small mb-0">До цієї публікації ще немає відгуків. Ваша оцінка буде першою!</p>
            <?php else: ?>
                <div class="d-flex flex-column gap-3">
                    <?php foreach (array_slice($existingReviews, 0, 6) as $rev): ?>
                        <?php
                        $starsCount = max(1, min(5, (int) ($rev['rating'] ?? 0)));
                        $isPending = ($rev['moderation_status'] ?? '') === \app\models\CommentForm::STATUS_PENDING_REVIEW;
                        ?>
                        <div class="border rounded p-2 bg-light">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <strong class="small"><?= Html::encode((string) ($rev['author_name'] ?? 'Анонім')) ?></strong>
                                <span class="ab-stars-display" aria-label="<?= $starsCount ?> з 5">
                                    <?= str_repeat('★', $starsCount) . str_repeat('☆', 5 - $starsCount) ?>
                                </span>
                            </div>
                            <p class="small mb-1"><?= nl2br(Html::encode((string) ($rev['content'] ?? ''))) ?></p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="badge <?= $isPending ? 'bg-warning text-dark' : 'bg-success' ?>" style="font-size: 0.7rem;">
                                    <?= Html::encode((string) ($rev['moderation_status'] ?? '')) ?>
                                </span>
                                <span class="text-muted" style="font-size: 0.72rem;">
                                    <?= Html::encode((string) ($rev['created_at'] ?? '')) ?>
                                </span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>