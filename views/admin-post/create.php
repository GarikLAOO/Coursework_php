<?php

/** @var yii\web\View $this */
/** @var app\models\Post $model */
/** @var array $categories */

use yii\helpers\Html;

$this->title = 'Нова публікація';
$this->params['breadcrumbs'][] = ['label' => 'Адмінпанель', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="admin-post-create">
    <h1 class="mb-3"><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'categories' => $categories,
    ]) ?>
</div>