<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var app\models\SignupForm $model */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

$this->title = 'Реєстрація';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="site-signup">
    <h1><?= Html::encode($this->title) ?></h1>

    <p>Заповніть поля нижче, щоб створити обліковий запис читача AutoBlog:</p>

    <div class="row">
        <div class="col-lg-5">
            <?php $form = ActiveForm::begin([
                'id' => 'form-signup',
                'enableClientValidation' => false,
            ]); ?>

                <?= $form->field($model, 'username')->textInput(['autofocus' => true, 'placeholder' => 'Наприклад, auto_fan']) ?>

                <?= $form->field($model, 'email')->input('email', ['placeholder' => 'name@example.com']) ?>

                <?= $form->field($model, 'password')->passwordInput(['placeholder' => 'Мінімум 8 символів, літери та цифри']) ?>

                <?= $form->field($model, 'password_repeat')->passwordInput(['placeholder' => 'Повторіть пароль']) ?>

                <div class="form-group mt-3">
                    <?= Html::submitButton('Зареєструватися', ['class' => 'btn btn-primary', 'name' => 'signup-button']) ?>
                </div>

            <?php ActiveForm::end(); ?>

            <p class="mt-3 text-muted">
                Вже маєте акаунт? <?= Html::a('Увійти', ['site/login']) ?>
            </p>
        </div>
    </div>
</div>