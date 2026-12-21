<?php

/** @var yii\web\View $this */
/** @var app\models\Category $model */

use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Редагування категорії: ' . $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Адмінпанель', 'url' => ['/admin-post/index']];
$this->params['breadcrumbs'][] = ['label' => 'Категорії', 'url' => ['index']];
$this->params['breadcrumbs'][] = $model->name;
?>

<div class="admin-category-update">
    <div class="ab-admin-header">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <span class="ab-admin-eyebrow">Редагування категорії • ID #<?= $model->id ?></span>
                <h1><?= Html::encode($model->name) ?></h1>
                <div class="ab-admin-meta">
                    Оновіть назву, URL-ідентифікатор (slug) або опис розділу
                </div>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <?= Html::a('← До категорій', ['index'], ['class' => 'btn btn-ab-ghost-light']) ?>
                <?= Html::a('На сайті ↗', ['/post/index', 'slug' => $model->slug], [
                    'class' => 'btn btn-ab-ghost-light',
                    'target' => '_blank',
                    'rel' => 'noopener noreferrer',
                ]) ?>
            </div>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="ab-article-box">
                <div class="ab-sidebar-title">Параметри категорії</div>

                <?php $form = ActiveForm::begin([
                    'id' => 'admin-category-update-form',
                    'enableClientValidation' => false,
                    'options' => ['class' => 'ab-admin-form'],
                    'fieldConfig' => [
                        'errorOptions' => ['class' => 'text-danger small fw-medium mt-1'],
                    ],
                ]); ?>

                    <div class="mb-3">
                        <?= $form->field($model, 'name')->textInput(['class' => 'form-control']) ?>
                    </div>

                    <div class="mb-3">
                        <?= $form->field($model, 'slug')->textInput(['class' => 'form-control']) ?>
                    </div>

                    <div class="mb-4">
                        <?= $form->field($model, 'description')->textarea([
                            'rows' => 4,
                            'class' => 'form-control',
                            'style' => 'min-height: 120px;',
                        ]) ?>
                    </div>

                    <div class="d-flex flex-wrap gap-2">
                        <?= Html::submitButton('Зберегти зміни', [
                            'class' => 'btn btn-ab-accent px-4 py-2 rounded-3',
                        ]) ?>
                        <?= Html::a('Скасувати', ['index'], [
                            'class' => 'btn btn-outline-secondary px-4 py-2 rounded-3',
                        ]) ?>
                    </div>

                <?php ActiveForm::end(); ?>
            </div>
        </div>
    </div>
</div>