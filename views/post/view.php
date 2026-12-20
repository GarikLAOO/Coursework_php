<?php

/** @var yii\web\View $this */
/** @var app\models\Post $post */
/** @var app\models\Category[] $categories */
/** @var app\models\Tag[] $tags */
/** @var app\models\Comment $commentForm */
/** @var array<int, app\models\Comment[]> $commentsByParent */
/** @var int $totalComments */

use yii\helpers\Html;
use yii\helpers\HtmlPurifier;
use yii\helpers\Url;

$this->title = $post->title;
$this->params['breadcrumbs'][] = ['label' => 'Статті', 'url' => ['/post/index']];
if ($post->category) {
    $this->params['breadcrumbs'][] = [
        'label' => $post->category->name,
        'url' => ['/post/index', 'slug' => $post->category->slug],
    ];
}
$this->params['breadcrumbs'][] = $post->title;

$shareUrl = Url::to(['/post/view', 'id' => $post->id], true);
$encodedUrl = rawurlencode($shareUrl);
$encodedTitle = rawurlencode($post->title);
?>

<div class="row">
    <div class="col-lg-8 mb-4">
        <article class="ab-article-box">
            <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                <?php if ($post->category): ?>
                    <?= Html::a(Html::encode($post->category->name), ['/post/index', 'slug' => $post->category->slug], [
                        'class' => 'ab-category-badge',
                    ]) ?>
                <?php endif; ?>
                <span class="text-muted small">Опубліковано: <strong><?= Html::encode($post->date) ?></strong></span>
                <span class="text-muted small">• Автор: <strong><?= Html::encode($post->author->username ?? 'Редакція') ?></strong></span>
                <?php
                    $postReviewsCount = $post->getReviewsCount();
                    $postAvgRating = $post->getAverageRating();
                    ?>
                    <span class="text-muted small">
                        • Відгуків: <strong><?= $postReviewsCount ?></strong>
                        <?php if ($postReviewsCount > 0): ?>
                            (<span class="text-warning fw-bold">★ <?= number_format($postAvgRating, 2) ?></span>)
                        <?php endif; ?>
                    </span>
            </div>

            <h1 class="fw-bold mb-4"><?= Html::encode($post->title) ?></h1>

            <?php if (!empty($post->image)): ?>
                <div class="mb-4">
                    <?= Html::img('@web/' . $post->image, [
                        'alt' => $post->title,
                        'class' => 'ab-article-cover shadow-sm',
                    ]) ?>
                </div>
            <?php endif; ?>

            <div class="ab-article-content mb-4">
                <?= nl2br(HtmlPurifier::process($post->content)) ?>
            </div>

            <?php if (!empty($post->tags)): ?>
                <div class="mb-4 pt-3 border-top">
                    <span class="fw-semibold me-2">Мітки:</span>
                    <?php foreach ($post->tags as $tag): ?>
                        <?= Html::a('#' . Html::encode($tag->name), ['/post/index', 'tag' => $tag->name], [
                            'class' => 'ab-tag-pill',
                        ]) ?>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <div class="mb-4 d-flex flex-wrap align-items-center justify-content-between gap-2 p-3 rounded border bg-light">
                <div>
                    <strong>Сподобалася стаття?</strong>
                    <span class="text-muted small d-block">Поставте оцінку від 1 до 5 зірок і залиште розгорнутий відгук.</span>
                </div>
                <?= Html::a('★ Оцінити статтю', ['/site/comment', 'post_id' => $post->id], [
                    'class' => 'btn btn-ab-accent',
                ]) ?>
            </div>
            <!-- Блок поширення посилання у соціальних мережах -->
            <div class="ab-share-box">
                <div class="fw-bold mb-2">Поділитися статтею у соцмережах:</div>
                <div class="d-flex flex-wrap gap-2">
                    <a href="https://t.me/share/url?url=<?= $encodedUrl ?>&text=<?= $encodedTitle ?>"
                       target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-primary">
                        Telegram
                    </a>
                    <a href="https://www.facebook.com/sharer/sharer.php?u=<?= $encodedUrl ?>"
                       target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-primary">
                        Facebook
                    </a>
                    <a href="https://twitter.com/intent/tweet?url=<?= $encodedUrl ?>&text=<?= $encodedTitle ?>"
                       target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-dark">
                        X (Twitter)
                    </a>
                    <a href="viber://forward?text=<?= rawurlencode($post->title . ' ' . $shareUrl) ?>"
                       class="btn btn-sm btn-outline-secondary">
                        Viber
                    </a>
                    <button type="button" class="btn btn-sm btn-outline-danger" id="copy-share-link"
                            data-url="<?= Html::encode($shareUrl) ?>">
                        Скопіювати посилання
                    </button>
                </div>
            </div>
        </article>

        <?= $this->render('_comments', [
            'post' => $post,
            'commentForm' => $commentForm,
            'commentsByParent' => $commentsByParent,
            'totalComments' => $totalComments,
        ]) ?>
        
    </div>

    <div class="col-lg-4">
        <?= $this->render('_sidebar', [
            'categories' => $categories,
            'tags' => $tags,
        ]) ?>
    </div>
</div>

<?php
$this->registerJs(<<<JS
document.getElementById('copy-share-link')?.addEventListener('click', function () {
    const url = this.getAttribute('data-url');
    if (navigator.clipboard && url) {
        navigator.clipboard.writeText(url).then(() => {
            const original = this.textContent;
            this.textContent = 'Посилання скопійовано!';
            setTimeout(() => { this.textContent = original; }, 2000);
        });
    }
});
JS);
?>