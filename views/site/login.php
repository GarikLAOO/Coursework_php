<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var app\models\LoginForm $model */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

$this->title = 'Вхід';
$this->params['breadcrumbs'][] = $this->title;

$eyeSvg = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">'
    . '<path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />'
    . '<circle cx="12" cy="12" r="3" />'
    . '</svg>';
?>

<div class="site-login ab-auth-wrapper">
    <div class="ab-auth-card">
        <div class="row g-0">
            <!-- Ліва брендована панель -->
            <div class="col-md-5">
                <div class="ab-auth-aside">
                    <div>
                        <div class="ab-auth-brand mb-3">Auto<span>Blog</span></div>
                        <span class="ab-auth-badge">Спільнота автовласників</span>
                        <h2 class="h4 fw-bold mt-3 mb-2">З поверненням за кермо</h2>
                        <p class="small text-light opacity-75 mb-0">
                            Авторизуйтеся, щоб брати участь в обговореннях, оцінювати тест-драйви та керувати публікаціями.
                        </p>

                        <ul class="ab-auth-perks">
                            <li>Коментування статей від свого імені та відповіді читачам</li>
                            <li>Оцінювання оглядів і вплив на загальний рейтинг авто</li>
                            <li>Доступ до адмінпанелі для авторів блогу</li>
                        </ul>
                    </div>

                    <div class="ab-auth-aside-footer">
                        Захищена серверна авторизація на базі сесій Yii2.
                    </div>
                </div>
            </div>

            <!-- Права панель із формою -->
            <div class="col-md-7">
                <div class="ab-auth-body">
                    <h1 class="ab-auth-title"><?= Html::encode($this->title) ?></h1>
                    <p class="ab-auth-subtitle">Введіть свій логін і пароль для входу в AutoBlog</p>

                    <?php $form = ActiveForm::begin([
                        'id' => 'login-form',
                        'options' => ['class' => 'ab-auth-form'],
                    ]); ?>

                        <?= $form->field($model, 'username')->textInput([
                            'autofocus' => true,
                            'autocomplete' => 'username',
                            'placeholder' => 'Ваш логін',
                        ]) ?>

                        <?= $form->field($model, 'password', [
                            'template' => "{label}\n<div class=\"ab-password-field\">{input}<button type=\"button\" class=\"ab-password-toggle\" data-toggle-password aria-label=\"Показати пароль\" title=\"Показати / приховати пароль\">{$eyeSvg}</button></div>\n{error}",
                        ])->passwordInput([
                            'autocomplete' => 'current-password',
                            'placeholder' => 'Введіть пароль',
                        ]) ?>

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <?= $form->field($model, 'rememberMe', [
                                'options' => ['class' => 'mb-0'],
                            ])->checkbox() ?>
                        </div>

                        <div class="d-grid">
                            <?= Html::submitButton('Увійти в акаунт', [
                                'class' => 'btn btn-ab-accent ab-auth-submit',
                                'name' => 'login-button',
                            ]) ?>
                        </div>

                    <?php ActiveForm::end(); ?>

                    <div class="ab-auth-divider">
                        Ще не зареєстровані?
                        <?= Html::a('Створити обліковий запис', ['site/signup'], ['class' => 'ab-link-accent ms-1']) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$this->registerJs(<<<JS
document.querySelectorAll('[data-toggle-password]').forEach((btn) => {
    btn.addEventListener('click', () => {
        const input = btn.closest('.ab-password-field')?.querySelector('input');
        if (!input) return;
        const show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        btn.classList.toggle('is-visible', show);
        btn.setAttribute('aria-label', show ? 'Приховати пароль' : 'Показати пароль');
    });
});
JS);
?>