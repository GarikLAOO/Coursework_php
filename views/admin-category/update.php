<?php

/** @var yii\web\View $this */
/** @var app\models\Category $model */

use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Редагування категорії: ' . $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Категорії', 'url' => ['index']];
$this->params['breadcrumbs'][] = 'Редагування';
?>

<div class="admin-category-update col-md-6">
    <h1 class="mb-3"><?= Html::encode($this->title) ?></h1>

    <?php $form = ActiveForm::begin([
        'enableClientValidation' => false,
        'fieldConfig' => ['errorOptions' => ['class' => 'text-danger small mt-1']],
    ]); ?>
        <div class="mb-3"><?= $form->field($model, 'name')->textInput(['class' => 'form-control']) ?></div>
        <div class="mb-3"><?= $form->field($model, 'slug')->textInput(['class' => 'form-control']) ?></div>
        <div class="mb-3"><?= $form->field($model, 'description')->textarea(['rows' => 3, 'class' => 'form-control']) ?></div>
        <?= Html::submitButton('Зберегти', ['class' => 'btn btn-success']) ?>
        <?= Html::a('Назад', ['index'], ['class' => 'btn btn-outline-secondary ms-2']) ?>
    <?php ActiveForm::end(); ?>
</div>