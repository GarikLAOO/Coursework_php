<?php

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */
/** @var array<int, string|int> $postCounts */
/** @var string $role */
/** @var string $search */

use app\models\User;
use yii\bootstrap5\LinkPager;
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Адмінпанель — Користувачі';
$this->params['breadcrumbs'][] = ['label' => 'Адмінпанель', 'url' => ['/admin-post/index']];
$this->params['breadcrumbs'][] = 'Користувачі';

$users = $dataProvider->getModels();
$totalCount = $dataProvider->getTotalCount();
$pagination = $dataProvider->pagination;
$currentUserId = (int) Yii::$app->user->id;
?>

<div class="admin-user-index">
    <div class="ab-admin-header">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <span class="ab-admin-eyebrow">Керування доступом</span>
                <h1><?= Html::encode($this->title) ?></h1>
                <div class="ab-admin-meta">
                    Зареєстровано облікових записів: <strong class="text-white"><?= $totalCount ?></strong>
                </div>
            </div>

            <?= Html::beginForm(Url::to(['index']), 'get', ['class' => 'd-flex flex-wrap gap-2']) ?>
                <?= Html::dropDownList('role', $role, [
                    '' => 'Усі ролі',
                    User::ROLE_AUTHOR => 'Автори',
                    User::ROLE_READER => 'Читачі',
                ], ['class' => 'form-select form-select-sm', 'style' => 'width: 135px;']) ?>
                <?= Html::textInput('q', $search, [
                    'class' => 'form-control form-control-sm',
                    'placeholder' => 'Логін або email...',
                    'style' => 'min-width: 190px;',
                ]) ?>
                <?= Html::submitButton('Фільтр', ['class' => 'btn btn-ab-accent btn-sm px-3']) ?>
                <?php if ($role !== '' || $search !== ''): ?>
                    <?= Html::a('Скинути', ['index'], ['class' => 'btn btn-ab-ghost-light btn-sm']) ?>
                <?php endif; ?>
            <?= Html::endForm() ?>
        </div>
    </div>

    <?= $this->render('/admin-post/_tabs') ?>

    <?php if (empty($users)): ?>
        <div class="ab-admin-card p-5 text-center text-muted">
            Користувачів не знайдено.
        </div>
    <?php else: ?>
        <div class="ab-admin-card">
            <div class="table-responsive">
                <table class="table ab-admin-table">
                    <thead>
                        <tr>
                            <th style="width: 64px;">ID</th>
                            <th>Користувач</th>
                            <th>Email</th>
                            <th style="width: 120px;">Роль</th>
                            <th class="text-center" style="width: 100px;">Статей</th>
                            <th style="width: 145px;">Реєстрація</th>
                            <th class="text-end" style="width: 245px;">Дії</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                            <?php
                            $isSelf = (int) $user->id === $currentUserId;
                            $isAuthor = $user->role === User::ROLE_AUTHOR;
                            $userPosts = (int) ($postCounts[$user->id] ?? 0);
                            ?>
                            <tr>
                                <td><span class="ab-admin-id">#<?= $user->id ?></span></td>
                                <td>
                                    <span class="fw-bold text-dark"><?= Html::encode($user->username) ?></span>
                                    <?php if ($isSelf): ?>
                                        <span class="badge bg-light text-muted border ms-1">Ви</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-muted small"><?= Html::encode($user->email) ?></td>
                                <td>
                                    <?php if ($isAuthor): ?>
                                        <span class="ab-admin-cat-badge">Автор</span>
                                    <?php else: ?>
                                        <span class="badge bg-light text-dark border rounded-pill px-3 py-1">Читач</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center fw-semibold"><?= $userPosts ?></td>
                                <td><span class="ab-admin-date"><?= Html::encode($user->created_at ?? '—') ?></span></td>
                                <td class="text-end">
                                    <?php if ($isSelf): ?>
                                        <span class="text-muted small">Поточний акаунт</span>
                                    <?php else: ?>
                                        <div class="ab-admin-actions">
                                            <?= Html::a(
                                                $isAuthor ? 'Зробити читачем' : 'Зробити автором',
                                                ['toggle-role', 'id' => $user->id],
                                                [
                                                    'class' => 'ab-action-btn ab-action-edit',
                                                    'data' => [
                                                        'confirm' => 'Змінити роль користувача «' . $user->username . '»?',
                                                        'method' => 'post',
                                                    ],
                                                ]
                                            ) ?>
                                            <?= Html::a('Видалити', ['delete', 'id' => $user->id], [
                                                'class' => 'ab-action-btn ab-action-delete',
                                                'data' => [
                                                    'confirm' => 'Видалити користувача «' . $user->username . '»?',
                                                    'method' => 'post',
                                                ],
                                            ]) ?>
                                        </div>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="ab-admin-footer">
                <div class="text-muted small">
                    Сторінка <strong><?= $pagination->getPage() + 1 ?></strong> із <strong><?= max(1, $pagination->getPageCount()) ?></strong>
                </div>
                <?= LinkPager::widget(['pagination' => $pagination]) ?>
            </div>
        </div>
    <?php endif; ?>
</div>