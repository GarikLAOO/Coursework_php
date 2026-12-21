<?php

/** @var yii\web\View $this */
/** @var app\models\Category $model */
/** @var app\models\Category[] $categories */

use yii\helpers\Html;
use yii\helpers\StringHelper;
use yii\widgets\ActiveForm;

$this->title = 'Адмінпанель — Категорії';
$this->params['breadcrumbs'][] = ['label' => 'Адмінпанель', 'url' => ['/admin-post/index']];
$this->params['breadcrumbs'][] = 'Категорії';
?>

<div class="admin-category-index">
    <!-- Фірмова темна шапка -->
    <div class="ab-admin-header">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <span class="ab-admin-eyebrow">Структура блогу</span>
                <h1><?= Html::encode($this->title) ?></h1>
                <div class="ab-admin-meta">
                    Усього категорій: <strong class="text-white"><?= count($categories) ?></strong>
                </div>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <?= Html::a('← До публікацій', ['/admin-post/index'], [
                    'class' => 'btn btn-ab-ghost-light',
                ]) ?>
                <?= Html::a('+ Нова стаття', ['/admin-post/create'], [
                    'class' => 'btn btn-ab-accent px-3 py-2 rounded-3',
                ]) ?>
            </div>
        </div>
    </div>

    <?= $this->render('/admin-post/_tabs') ?>

    <div class="row g-4">
        <!-- Ліва колонка: форма створення -->
        <div class="col-lg-4">
            <div class="ab-sidebar-card">
                <div class="ab-sidebar-title">Додати нову категорію</div>

                <?php $form = ActiveForm::begin([
                    'id' => 'admin-category-form',
                    'enableClientValidation' => false,
                    'options' => ['class' => 'ab-admin-form'],
                    'fieldConfig' => [
                        'errorOptions' => ['class' => 'text-danger small fw-medium mt-1'],
                    ],
                ]); ?>

                    <div class="mb-3">
                        <?= $form->field($model, 'name', ['options' => ['class' => 'mb-0']])->textInput([
                            'class' => 'form-control',
                            'placeholder' => 'Наприклад: Позашляховики',
                        ]) ?>
                    </div>

                    <div class="mb-3">
                        <?= $form->field($model, 'slug', ['options' => ['class' => 'mb-0']])->textInput([
                            'class' => 'form-control',
                            'placeholder' => 'napryklad-suv',
                        ]) ?>
                        <div class="form-text small">Латинські літери в нижньому регістрі, цифри та дефіс.</div>
                    </div>

                    <div class="mb-4">
                        <?= $form->field($model, 'description', ['options' => ['class' => 'mb-0']])->textarea([
                            'rows' => 3,
                            'class' => 'form-control',
                            'style' => 'min-height: 110px;',
                            'placeholder' => 'Короткий опис тематики розділу...',
                        ]) ?>
                    </div>

                    <div class="d-grid">
                        <?= Html::submitButton('+ Додати категорію', [
                            'class' => 'btn btn-ab-accent py-2 rounded-3',
                        ]) ?>
                    </div>

                <?php ActiveForm::end(); ?>
            </div>
        </div>

        <!-- Права колонка: таблиця категорій -->
        <div class="col-lg-8">
            <?php if (empty($categories)): ?>
                <div class="ab-admin-card p-5 text-center text-muted">
                    Категорій поки немає. Додайте першу категорію у формі зліва.
                </div>
            <?php else: ?>
                <div class="ab-admin-card">
                    <div class="table-responsive">
                        <table class="table ab-admin-table">
                            <thead>
                                <tr>
                                    <th style="width: 60px;">ID</th>
                                    <th>Категорія</th>
                                    <th style="width: 145px;">Slug</th>
                                    <th class="text-center" style="width: 90px;">Статей</th>
                                    <th class="text-end" style="width: 185px;">Дії</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($categories as $category): ?>
                                    <?php $postsCount = count($category->posts); ?>
                                    <tr>
                                        <td>
                                            <span class="ab-admin-id">#<?= $category->id ?></span>
                                        </td>
                                        <td>
                                            <div>
                                                <?= Html::a(Html::encode($category->name), ['/post/index', 'slug' => $category->slug], [
                                                    'class' => 'ab-admin-post-title',
                                                    'target' => '_blank',
                                                    'title' => 'Відкрити категорію на сайті',
                                                ]) ?>
                                            </div>
                                            <?php if (!empty($category->description)): ?>
                                                <div class="small text-muted mt-1">
                                                    <?= Html::encode(StringHelper::truncate($category->description, 90)) ?>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="ab-admin-id"><?= Html::encode($category->slug) ?></span>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge <?= $postsCount > 0 ? 'bg-dark' : 'bg-light text-muted border' ?> rounded-pill px-3">
                                                <?= $postsCount ?>
                                            </span>
                                        </td>
                                        <td class="text-end">
                                            <div class="ab-admin-actions">
                                                <?= Html::a('Змінити', ['update', 'id' => $category->id], [
                                                    'class' => 'ab-action-btn ab-action-edit',
                                                ]) ?>
                                                <?= Html::a('Видалити', ['delete', 'id' => $category->id], [
                                                    'class' => 'ab-action-btn ab-action-delete',
                                                    'data' => [
                                                        'confirm' => 'Видалити категорію «' . $category->name . '» та всі її статті?',
                                                        'method' => 'post',
                                                    ],
                                                ]) ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>