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
    <div class="ab-admin-header">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <span class="ab-admin-eyebrow">Кабінет автора</span>
                <h1><?= Html::encode($this->title) ?></h1>
                <div class="ab-admin-meta">
                    Створіть новий огляд, тест-драйв або пораду для читачів AutoBlog
                </div>
            </div>

            <div>
                <?= Html::a('← До списку', ['index'], ['class' => 'btn btn-ab-ghost-light']) ?>
            </div>
        </div>
    </div>

    <?= $this->render('_form', [
        'model' => $model,
        'categories' => $categories,
    ]) ?>
</div>