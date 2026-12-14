<?php

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */
/** @var app\models\Category|null $currentCategory */
/** @var string $tagQuery */
/** @var app\models\Category[] $categories */
/** @var app\models\Tag[] $tags */

use yii\bootstrap5\LinkPager;
use yii\helpers\Html;

if ($currentCategory !== null) {
    $this->title = 'Категорія: ' . $currentCategory->name;
} elseif ($tagQuery !== '') {
    $this->title = 'Пошук за міткою: #' . $tagQuery;
} else {
    $this->title = 'Усі статті про автомобілі';
}

$this->params['breadcrumbs'][] = ['label' => 'Статті', 'url' => ['/post/index']];
if ($currentCategory !== null || $tagQuery !== '') {
    $this->params['breadcrumbs'][] = $this->title;
}

$posts = $dataProvider->getModels();
?>

<div class="row">
    <div class="col-lg-8 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
            <h1 class="h2 fw-bold mb-0"><?= Html::encode($this->title) ?></h1>

            <?php if ($currentCategory !== null || $tagQuery !== ''): ?>
                <?= Html::a('Скинути фільтри', ['/post/index'], ['class' => 'btn btn-sm btn-outline-secondary']) ?>
            <?php endif; ?>
        </div>

        <?php if ($currentCategory !== null && !empty($currentCategory->description)): ?>
            <p class="text-muted mb-4"><?= Html::encode($currentCategory->description) ?></p>
        <?php endif; ?>

        <?php if (empty($posts)): ?>
            <div class="alert alert-warning">
                За вашим запитом публікацій поки не знайдено.
                <?= Html::a('Переглянути всі статті', ['/post/index'], ['class' => 'alert-link']) ?>.
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($posts as $post): ?>
                    <div class="col-md-6">
                        <?= $this->render('_card', ['post' => $post]) ?>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="mt-4">
                <?= LinkPager::widget(['pagination' => $dataProvider->pagination]) ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="col-lg-4">
        <?= $this->render('_sidebar', [
            'categories' => $categories,
            'tags' => $tags,
            'currentCategory' => $currentCategory,
            'tagQuery' => $tagQuery,
        ]) ?>
    </div>
</div>