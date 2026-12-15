<?php

/** @var yii\web\View $this */
/** @var app\models\Post $post */
/** @var app\models\Comment $commentForm */
/** @var array<int, app\models\Comment[]> $commentsByParent */
/** @var int $totalComments */

use yii\helpers\Html;
use yii\widgets\ActiveForm;

$rootComments = $commentsByParent[0] ?? [];
$replyParent = $commentForm->parent_id ? \app\models\Comment::findOne((int) $commentForm->parent_id) : null;
?>

<section id="comments-section" class="ab-article-box mt-4">
    <h2 class="h4 fw-bold mb-4">
        Коментарі <span class="badge bg-dark ms-1"><?= $totalComments ?></span>
    </h2>

    <!-- Форма додавання коментаря або відповіді -->
    <div id="comment-form-wrapper" class="ab-comment-form-box mb-4">
        <h3 class="h6 fw-bold mb-3">Залишити коментар</h3>

        <div id="reply-indicator"
             class="alert alert-secondary py-2 px-3 d-flex justify-content-between align-items-center <?= $replyParent ? '' : 'd-none' ?>">
            <span>
                Відповідь на коментар користувача
                <strong id="reply-author-name"><?= $replyParent ? Html::encode($replyParent->author_name) : '' ?></strong>
            </span>
            <button type="button" id="cancel-reply-btn" class="btn btn-sm btn-outline-dark">
                Скасувати відповідь
            </button>
        </div>

        <?php $form = ActiveForm::begin([
            'id' => 'post-comment-form',
            'action' => ['/post/view', 'id' => $post->id, '#' => 'comment-form-wrapper'],
            'enableClientValidation' => false,
            'fieldConfig' => [
                'errorOptions' => ['class' => 'text-danger small mt-1'],
            ],
        ]); ?>

        <?= Html::activeHiddenInput($commentForm, 'parent_id', ['id' => 'comment-parent-id']) ?>

        <?php if (Yii::$app->user->isGuest): ?>
            <div class="mb-3">
                <?= $form->field($commentForm, 'author_name')->textInput([
                    'class' => 'form-control',
                    'maxlength' => 50,
                    'placeholder' => 'Введіть ваше ім’я',
                ]) ?>
            </div>
        <?php else: ?>
            <p class="small text-muted mb-3">
                Ви коментуєте як <strong><?= Html::encode(Yii::$app->user->identity->username) ?></strong>.
            </p>
        <?php endif; ?>

        <div class="mb-3">
            <?= $form->field($commentForm, 'content')->textarea([
                'id' => 'comment-content-input',
                'rows' => 4,
                'class' => 'form-control',
                'placeholder' => 'Поділіться враженнями або поставте запитання щодо автомобіля...',
            ]) ?>
        </div>

        <?= Html::submitButton('Опублікувати коментар', ['class' => 'btn btn-ab-accent']) ?>

        <?php ActiveForm::end(); ?>
    </div>

    <!-- Список коментарів -->
    <?php if (empty($rootComments)): ?>
        <p class="text-muted mb-0">Коментарів ще немає. Будьте першим, хто обговорить цю статтю!</p>
    <?php else: ?>
        <div class="d-flex flex-column gap-3">
            <?php foreach ($rootComments as $comment): ?>
                <?= $this->render('_comment_item', [
                    'comment' => $comment,
                    'commentsByParent' => $commentsByParent,
                    'depth' => 0,
                ]) ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?php
$this->registerJs(<<<JS
const parentInput = document.getElementById('comment-parent-id');
const replyIndicator = document.getElementById('reply-indicator');
const replyAuthorName = document.getElementById('reply-author-name');
const cancelReplyBtn = document.getElementById('cancel-reply-btn');
const contentInput = document.getElementById('comment-content-input');
const formWrapper = document.getElementById('comment-form-wrapper');

document.querySelectorAll('.js-reply-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        parentInput.value = btn.dataset.commentId;
        replyAuthorName.textContent = btn.dataset.author;
        replyIndicator.classList.remove('d-none');
        formWrapper.scrollIntoView({ behavior: 'smooth', block: 'center' });
        contentInput?.focus();
    });
});

cancelReplyBtn?.addEventListener('click', () => {
    parentInput.value = '';
    replyAuthorName.textContent = '';
    replyIndicator.classList.add('d-none');
});
JS);
?>