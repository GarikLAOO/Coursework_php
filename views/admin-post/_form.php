<?php

/** @var yii\web\View $this */
/** @var app\models\Post $model */
/** @var array $categories */

use yii\helpers\Html;
use yii\widgets\ActiveForm;
?>

<div class="post-form">
    <?php $form = ActiveForm::begin([
        'id' => 'admin-post-form',
        'enableClientValidation' => false,
        'options' => ['enctype' => 'multipart/form-data'],
        'fieldConfig' => [
            'errorOptions' => ['class' => 'text-danger small mt-1'],
        ],
    ]); ?>

    <div class="mb-3">
        <?= $form->field($model, 'title')->textInput([
            'maxlength' => 150,
            'class' => 'form-control',
            'placeholder' => 'Наприклад: Тест-драйв нового електрокросовера на українських дорогах',
        ]) ?>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <?= $form->field($model, 'category_id')->dropDownList($categories, [
                'prompt' => 'Оберіть категорію...',
                'class' => 'form-select',
            ]) ?>
        </div>

        <div class="col-md-6 mb-3">
            <?= $form->field($model, 'date')->input('date', ['class' => 'form-control']) ?>
        </div>
    </div>

    <div class="mb-3">
        <?= $form->field($model, 'tagNames')->textInput([
            'class' => 'form-control',
            'placeholder' => 'BMW, тест-драйв, дизель',
        ]) ?>
    </div>

    <div class="mb-3">
        <?= $form->field($model, 'imageFile')->fileInput([
            'class' => 'form-control',
            'accept' => '.jpg,.jpeg,.png,.webp',
        ]) ?>

        <?php if (!empty($model->image)): ?>
            <div class="mt-2">
                <p class="small text-muted mb-1">Поточне зображення:</p>
                <?= Html::img('@web/' . $model->image, [
                    'alt' => $model->title,
                    'class' => 'img-thumbnail',
                    'style' => 'max-height: 180px;',
                ]) ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="mb-3">
        <?= $form->field($model, 'content')->textarea([
            'rows' => 10,
            'class' => 'form-control',
            'placeholder' => 'Введіть текст статті (мінімум 10 слів). Абзаци зберігаються автоматично.',
        ]) ?>
    </div>

    <div class="mt-3">
        <?= Html::submitButton($model->isNewRecord ? 'Опублікувати статтю' : 'Зберегти зміни', [
            'class' => 'btn btn-success',
        ]) ?>
        <?= Html::a('Скасувати', ['index'], ['class' => 'btn btn-outline-secondary ms-2']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>