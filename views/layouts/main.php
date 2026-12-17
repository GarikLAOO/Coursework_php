<?php

/** @var yii\web\View $this */
/** @var string $content */

use app\assets\AppAsset;
use app\widgets\Alert;
use yii\bootstrap5\Breadcrumbs;
use yii\bootstrap5\Html;
use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;

AppAsset::register($this);

$this->registerCsrfMetaTags();
$this->registerMetaTag(['charset' => Yii::$app->charset], 'charset');
$this->registerMetaTag(['name' => 'viewport', 'content' => 'width=device-width, initial-scale=1, shrink-to-fit=no']);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>" class="h-100">
<head>
    <title><?= Html::encode($this->title ? $this->title . ' — AutoBlog' : 'AutoBlog — Блог про автомобілі') ?></title>
    <?php $this->head() ?>
</head>
<body class="d-flex flex-column h-100">
<?php $this->beginBody() ?>

<header id="header">
    <?php
    NavBar::begin([
        'brandLabel' => 'Auto<span>Blog</span>',
        'brandUrl' => Yii::$app->homeUrl,
        'options' => ['class' => 'navbar-expand-lg navbar-dark fixed-top ab-navbar'],
    ]);
    echo Nav::widget([
        'options' => ['class' => 'navbar-nav ms-auto align-items-lg-center'],
        'items' => array_filter([
            ['label' => 'Головна', 'url' => ['/site/index']],
            ['label' => 'Усі статті', 'url' => ['/post/index']],
            ['label' => 'Про блог', 'url' => ['/site/about']],
            ['label' => 'Статистика', 'url' => ['/statistics/index']],

            (!Yii::$app->user->isGuest && Yii::$app->user->identity->isAuthor())
                ? ['label' => 'Адмінпанель', 'url' => ['/admin-post/index']]
                : null,
            Yii::$app->user->isGuest
                ? ['label' => 'Реєстрація', 'url' => ['/site/signup']]
                : null,
            Yii::$app->user->isGuest
                ? ['label' => 'Вхід', 'url' => ['/site/login']]
                : '<li class="nav-item">'
                    . Html::beginForm(['/site/logout'])
                    . Html::submitButton(
                        'Вихід (' . Html::encode(Yii::$app->user->identity->username) . ')',
                        ['class' => 'nav-link btn btn-link logout']
                    )
                    . Html::endForm()
                    . '</li>',
        ]),
    ]);
    NavBar::end();
    ?>
</header>

<main id="main" class="flex-shrink-0" role="main">
    <div class="container">
        <?php if (!empty($this->params['breadcrumbs'])): ?>
            <?= Breadcrumbs::widget([
                'homeLink' => ['label' => 'Головна', 'url' => Yii::$app->homeUrl],
                'links' => $this->params['breadcrumbs'],
            ]) ?>
        <?php endif ?>
        <?= Alert::widget() ?>
        <?= $content ?>
    </div>
</main>

<footer id="footer" class="mt-auto py-4 ab-footer">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6 text-center text-md-start mb-2 mb-md-0">
                <strong>AutoBlog</strong> &copy; <?= date('Y') ?> — Веборієнтована інформаційна система про автомобілі
            </div>
            <div class="col-md-6 text-center text-md-end">
                Створено на базі MVC та Yii2 Framework
            </div>
        </div>
    </div>
</footer>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>