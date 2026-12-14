<?php

/** @var yii\web\View $this */
/** @var app\models\Post[] $latestPosts */
/** @var app\models\Category[] $categories */
/** @var app\models\Tag[] $tags */

use yii\helpers\Html;

$this->title = 'Головна';
?>

<section class="ab-hero">
    <div class="row align-items-center">
        <div class="col-lg-8">
            <span class="badge bg-danger mb-2">АВТОМОБІЛЬНИЙ БЛОГ</span>
            <h1 class="display-5 mb-3">Огляди, тест-драйви та поради для автовласників</h1>
            <p class="lead mb-4">
                Свіжі матеріали про сучасні електромобілі, класичні ДВЗ, обслуговування, тюнінг та автоспорт.
            </p>
            <?= Html::beginForm(['/post/index'], 'get', ['class' => 'd-flex gap-2 flex-wrap']) ?>
                <?= Html::textInput('tag', '', [
                    'class' => 'form-control',
                    'style' => 'max-width: 320px;',
                    'placeholder' => 'Пошук статей за міткою (наприклад, BMW)...',
                ]) ?>
                <?= Html::submitButton('Знайти за міткою', ['class' => 'btn btn-ab-accent px-4']) ?>
                <?= Html::a('Усі статті', ['/post/index'], ['class' => 'btn btn-outline-light px-4']) ?>
            <?= Html::endForm() ?>
        </div>
    </div>
</section>

<div class="row">
    <div class="col-lg-8 mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="h4 fw-bold mb-0">Останні публікації</h2>
            <?= Html::a('Дивитись усі →', ['/post/index'], ['class' => 'text-danger fw-semibold text-decoration-none']) ?>
        </div>

        <?php if (empty($latestPosts)): ?>
            <div class="alert alert-info">
                На сайті поки немає опублікованих статей. Увійдіть під обліковим записом автора, щоб додати першу публікацію в адмінпанелі.
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($latestPosts as $post): ?>
                    <div class="col-md-6">
                        <?= $this->render('/post/_card', ['post' => $post]) ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="col-lg-4">
        <?= $this->render('/post/_sidebar', [
            'categories' => $categories,
            'tags' => $tags,
        ]) ?>
    </div>
</div>