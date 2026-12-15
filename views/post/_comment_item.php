<?php

/** @var yii\web\View $this */
/** @var app\models\Comment $comment */
/** @var array<int, app\models\Comment[]> $commentsByParent */
/** @var int $depth */

use yii\helpers\Html;

$depth = $depth ?? 0;
$replies = $commentsByParent[$comment->id] ?? [];
$isBlogAuthor = $comment->user && $comment->user->isAuthor();
$canDelete = !Yii::$app->user->isGuest && Yii::$app->user->identity->isAuthor();
?>

<div id="comment-<?= $comment->id ?>" class="ab-comment-item <?= $depth > 0 ? 'ab-comment-reply' : '' ?>">
    <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
        <div>
            <strong class="text-dark"><?= Html::encode($comment->author_name) ?></strong>
            <?php if ($isBlogAuthor): ?>
                <span class="badge bg-danger ms-1">Автор блогу</span>
            <?php elseif ($comment->user_id !== null): ?>
                <span class="badge bg-secondary ms-1">Читач</span>
            <?php else: ?>
                <span class="badge bg-light text-dark border ms-1">Гість</span>
            <?php endif; ?>
            <div class="text-muted small"><?= Html::encode($comment->created_at) ?></div>
        </div>

        <div class="d-flex gap-2">
            <button type="button"
                    class="btn btn-sm btn-outline-secondary js-reply-btn"
                    data-comment-id="<?= $comment->id ?>"
                    data-author="<?= Html::encode($comment->author_name) ?>">
                Відповісти
            </button>

            <?php if ($canDelete): ?>
                <?= Html::a('Видалити', ['/post/delete-comment', 'id' => $comment->id], [
                    'class' => 'btn btn-sm btn-outline-danger',
                    'data' => [
                        'confirm' => 'Видалити цей коментар разом із відповідями?',
                        'method' => 'post',
                    ],
                ]) ?>
            <?php endif; ?>
        </div>
    </div>

    <div class="ab-comment-body">
        <?= nl2br(Html::encode($comment->content)) ?>
    </div>

    <?php if (!empty($replies)): ?>
        <div class="ab-comment-children mt-3">
            <?php foreach ($replies as $reply): ?>
                <?= $this->render('_comment_item', [
                    'comment' => $reply,
                    'commentsByParent' => $commentsByParent,
                    'depth' => min($depth + 1, 4),
                ]) ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>