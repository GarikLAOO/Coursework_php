<?php

/** @var yii\web\View $this */
/** @var app\models\Category $model */
/** @var app\models\Category[] $categories */

use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Адмінпанель — Категорії';
$this->params['breadcrumbs'][] = ['label' => 'Публікації', 'url' => ['/admin-post/index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="admin-category-index">
    <h1 class="mb-3"><?= Html::encode($this->title) ?></h1>

    <div class="row">
        <div class="col-md-5 mb-4">
            <div class="card">
                <div class="card-header">Додати нову категорію</div>
                <div class="card-body">
                    <?php $form = ActiveForm::begin([
                        'enableClientValidation' => false,
                        'fieldConfig' => ['errorOptions' => ['class' => 'text-danger small mt-1']],
                    ]); ?>
                        <div class="mb-3"><?= $form->field($model, 'name')->textInput(['class' => 'form-control']) ?></div>
                        <div class="mb-3"><?= $form->field($model, 'slug')->textInput(['class' => 'form-control', 'placeholder' => 'napryklad-suv']) ?></div>
                        <div class="mb-3"><?= $form->field($model, 'description')->textarea(['rows' => 3, 'class' => 'form-control']) ?></div>
                        <?= Html::submitButton('Додати категорію', ['class' => 'btn btn-success']) ?>
                    <?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>

        <div class="col-md-7">
            <table class="table table-bordered align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Назва</th>
                        <th>Slug</th>
                        <th style="width: 170px;">Дії</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categories as $category): ?>
                        <tr>
                            <td><?= Html::encode($category->name) ?></td>
                            <td><code><?= Html::encode($category->slug) ?></code></td>
                            <td>
                                <?= Html::a('Змінити', ['update', 'id' => $category->id], ['class' => 'btn btn-sm btn-outline-warning']) ?>
                                <?= Html::a('Видалити', ['delete', 'id' => $category->id], [
                                    'class' => 'btn btn-sm btn-outline-danger',
                                    'data' => [
                                        'confirm' => 'Видалити категорію та всі її статті?',
                                        'method' => 'post',
                                    ],
                                ]) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>