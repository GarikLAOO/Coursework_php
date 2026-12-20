<?php

/** @var yii\web\View $this */
/** @var app\models\Post $model */
/** @var array $categories */

use yii\helpers\Html;
use yii\widgets\ActiveForm;

$noImageSvg = '<svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">'
    . '<rect x="3" y="5" width="18" height="14" rx="2" />'
    . '<circle cx="8.5" cy="10.5" r="1.5" />'
    . '<path stroke-linecap="round" stroke-linejoin="round" d="M21 16l-5-5-4 4-2-2-5 5" />'
    . '</svg>';
?>

<div class="post-form">
    <?php $form = ActiveForm::begin([
        'id' => 'admin-post-form',
        'enableClientValidation' => false,
        'options' => [
            'enctype' => 'multipart/form-data',
            'class' => 'ab-admin-form',
        ],
        'fieldConfig' => [
            'errorOptions' => ['class' => 'text-danger small fw-medium mt-1'],
        ],
    ]); ?>

    <div class="row g-4">
        <!-- Ліва колонка: основний зміст публікації -->
        <div class="col-lg-8">
            <div class="ab-article-box">
                <div class="ab-sidebar-title">Зміст публікації</div>

                <div class="mb-4">
                    <?= $form->field($model, 'title', ['options' => ['class' => 'mb-0']])->textInput([
                        'id' => 'post-title-input',
                        'maxlength' => 150,
                        'class' => 'form-control',
                        'placeholder' => 'Наприклад: Тест-драйв нового електрокросовера на українських дорогах',
                    ]) ?>
                    <div class="ab-field-hint-bar">
                        <span>Зайві пробіли очистяться автоматично • 5–150 символів</span>
                        <span id="title-char-counter" class="ab-counter-pill">0 / 150</span>
                    </div>
                </div>

                <div>
                    <?= $form->field($model, 'content', ['options' => ['class' => 'mb-0']])->textarea([
                        'id' => 'post-content-input',
                        'rows' => 13,
                        'class' => 'form-control',
                        'placeholder' => 'Введіть текст статті (мінімум 10 слів). Порожні рядки між абзацами зберігаються автоматично.',
                    ]) ?>
                    <div class="ab-field-hint-bar">
                        <span>Абзаци зберігаються • потенційно небезпечний HTML очищається (XSS-захист)</span>
                        <span id="content-word-counter" class="ab-counter-pill">0 слів</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Права колонка: метадані, обкладинка та збереження -->
        <div class="col-lg-4">
            <div class="ab-sidebar-card">
                <div class="ab-sidebar-title">Параметри</div>

                <div class="mb-3">
                    <?= $form->field($model, 'category_id')->dropDownList($categories, [
                        'prompt' => 'Оберіть категорію...',
                        'class' => 'form-select',
                    ]) ?>
                </div>

                <div class="mb-3">
                    <?= $form->field($model, 'date')->input('date', [
                        'class' => 'form-control',
                    ]) ?>
                </div>

                <div class="mb-0">
                    <?= $form->field($model, 'tagNames', ['options' => ['class' => 'mb-0']])->textInput([
                        'class' => 'form-control',
                        'placeholder' => 'BMW, тест-драйв, дизель',
                    ]) ?>
                    <div class="form-text small">Перерахуйте мітки через кому — нові теги створяться автоматично.</div>
                </div>
            </div>

            <div class="ab-sidebar-card">
                <div class="ab-sidebar-title">Обкладинка статті</div>

                <div id="cover-preview-wrap" class="<?= empty($model->image) ? 'd-none' : '' ?>">
                    <div class="ab-upload-preview-box">
                        <?= Html::img(!empty($model->image) ? '@web/' . $model->image : '', [
                            'id' => 'cover-preview-img',
                            'alt' => $model->title ?: 'Попередній перегляд обкладинки',
                            'class' => 'ab-upload-preview-img',
                        ]) ?>
                    </div>
                </div>

                <div id="cover-preview-empty" class="ab-upload-preview-empty <?= !empty($model->image) ? 'd-none' : '' ?>">
                    <?= $noImageSvg ?>
                    <span>Зображення ще не вибрано</span>
                </div>

                <?= $form->field($model, 'imageFile', ['options' => ['class' => 'mb-0']])->fileInput([
                    'id' => 'post-image-file-input',
                    'class' => 'form-control form-control-sm',
                    'accept' => '.jpg,.jpeg,.png,.webp',
                ])->label('Завантажити нове фото') ?>
                <div class="form-text small">Формати: JPG, JPEG, PNG, WEBP • до 5 МБ.</div>
            </div>

            <div class="ab-sidebar-card">
                <div class="ab-sidebar-title">Публікація</div>
                <div class="d-grid gap-2">
                    <?= Html::submitButton(
                        $model->isNewRecord ? 'Опублікувати статтю' : 'Зберегти зміни',
                        ['class' => 'btn btn-ab-accent py-2 rounded-3']
                    ) ?>
                    <?= Html::a(
                        'Скасувати',
                        $model->isNewRecord ? ['index'] : ['view', 'id' => $model->id],
                        ['class' => 'btn btn-outline-secondary rounded-3']
                    ) ?>
                </div>
            </div>
        </div>
    </div>

    <?php ActiveForm::end(); ?>
</div>

<?php
$this->registerJs(<<<JS
const titleInput = document.getElementById('post-title-input');
const titleCounter = document.getElementById('title-char-counter');
const contentInput = document.getElementById('post-content-input');
const wordCounter = document.getElementById('content-word-counter');
const fileInput = document.getElementById('post-image-file-input');
const previewWrap = document.getElementById('cover-preview-wrap');
const previewImg = document.getElementById('cover-preview-img');
const previewEmpty = document.getElementById('cover-preview-empty');

function updateTitleCounter() {
    if (!titleInput || !titleCounter) return;
    const len = titleInput.value.trim().length;
    titleCounter.textContent = len + ' / 150';
    titleCounter.classList.toggle('is-ok', len >= 5 && len <= 150);
    titleCounter.classList.toggle('is-warn', len > 0 && (len < 5 || len > 150));
}

function updateWordCounter() {
    if (!contentInput || !wordCounter) return;
    const matches = contentInput.value.match(/[\p{L}\p{N}]+(?:['\-’][\p{L}\p{N}]+)*/gu) || [];
    const count = matches.length;
    wordCounter.textContent = count + ' слів (мін. 10)';
    wordCounter.classList.toggle('is-ok', count >= 10);
    wordCounter.classList.toggle('is-warn', count > 0 && count < 10);
}

titleInput?.addEventListener('input', updateTitleCounter);
contentInput?.addEventListener('input', updateWordCounter);
updateTitleCounter();
updateWordCounter();

fileInput?.addEventListener('change', function () {
    const file = this.files && this.files[0];
    if (!file || !file.type.startsWith('image/')) return;
    const reader = new FileReader();
    reader.onload = (e) => {
        if (previewImg && e.target?.result) {
            previewImg.src = e.target.result;
            previewWrap?.classList.remove('d-none');
            previewEmpty?.classList.add('d-none');
        }
    };
    reader.readAsDataURL(file);
});
JS);
?>