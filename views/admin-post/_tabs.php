<?php

/** @var yii\web\View $this */

use app\models\Category;
use app\models\Comment;
use app\models\Post;
use app\models\User;
use yii\helpers\Html;

$controllerId = Yii::$app->controller->id;

$tabs = [
    [
        'id' => 'admin-post',
        'label' => 'Публікації',
        'url' => ['/admin-post/index'],
        'count' => (int) Post::find()->count(),
    ],
    [
        'id' => 'admin-category',
        'label' => 'Категорії',
        'url' => ['/admin-category/index'],
        'count' => (int) Category::find()->count(),
    ],
    [
        'id' => 'admin-comment',
        'label' => 'Коментарі',
        'url' => ['/admin-comment/index'],
        'count' => (int) Comment::find()->count(),
    ],
    [
        'id' => 'admin-user',
        'label' => 'Користувачі',
        'url' => ['/admin-user/index'],
        'count' => (int) User::find()->count(),
    ],
];
?>

<nav class="ab-admin-tabs mb-4" aria-label="Розділи адмінпанелі">
    <?php foreach ($tabs as $tab): ?>
        <?php $isActive = $controllerId === $tab['id']; ?>
        <?= Html::a(
            Html::encode($tab['label']) . ' <span class="ab-tab-count">' . $tab['count'] . '</span>',
            $tab['url'],
            ['class' => 'ab-admin-tab' . ($isActive ? ' active' : '')]
        ) ?>
    <?php endforeach; ?>
</nav>