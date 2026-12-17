<?php

/** @var yii\web\View $this */
/** @var array<string, mixed> $summary */
/** @var array<int, array<string, mixed>> $ratingRanking */
/** @var array<int, array<string, mixed>> $postsStats */

use yii\helpers\Html;

$this->title = 'Статистика відгуків та рейтинг публікацій';
$this->params['breadcrumbs'][] = $this->title;

$topPost = !empty($ratingRanking) && $ratingRanking[0]['reviews_count'] > 0 ? $ratingRanking[0] : null;
?>

<div class="statistics-index">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h2 fw-bold mb-1"><?= Html::encode($this->title) ?></h1>
            <p class="text-muted mb-0">
                Аналіз оцінок читачів із таблиці <code>reviews</code> (SQL-агрегація: COUNT, AVG, MIN, MAX, GROUP BY).
            </p>
        </div>
        <?= Html::a('★ Залишити відгук', ['/site/comment'], ['class' => 'btn btn-ab-accent']) ?>
    </div>

    <!-- Зведені показники по блогу -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-lg-3">
            <div class="ab-stat-kpi">
                <div class="text-muted small">Усього публікацій</div>
                <div class="fs-2 fw-bold text-dark"><?= (int) $summary['total_posts'] ?></div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="ab-stat-kpi">
                <div class="text-muted small">Усього відгуків</div>
                <div class="fs-2 fw-bold text-danger"><?= (int) $summary['total_reviews'] ?></div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="ab-stat-kpi">
                <div class="text-muted small">Середня оцінка блогу</div>
                <div class="fs-2 fw-bold text-warning-emphasis">
                    <?php if ($summary['overall_avg'] !== null): ?>
                        ★ <?= number_format((float) $summary['overall_avg'], 2) ?>
                    <?php else: ?>
                        <span class="fs-5 text-muted">Відгуків ще немає</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="ab-stat-kpi">
                <div class="text-muted small">Лідер рейтингу</div>
                <?php if ($topPost !== null): ?>
                    <div class="fw-bold text-truncate" title="<?= Html::encode($topPost['title']) ?>">
                        <?= Html::a(Html::encode($topPost['title']), ['/post/view', 'id' => $topPost['post_id']], ['class' => 'text-dark text-decoration-none']) ?>
                    </div>
                    <div class="small text-muted">
                        ★ <?= number_format((float) $topPost['avg_rating'], 2) ?> (<?= (int) $topPost['reviews_count'] ?> відг.)
                    </div>
                <?php else: ?>
                    <div class="text-muted small mt-2">Недостатньо оцінок</div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php if (empty($postsStats)): ?>
        <div class="alert alert-info">
            У базі даних поки немає публікацій. Додайте статті в адмінпанелі, щоб переглянути статистику.
        </div>
    <?php else: ?>
        <!-- Блок 1: Рейтинг публікацій за середньою оцінкою -->
        <section class="ab-article-box mb-4">
            <h2 class="h4 fw-bold mb-3">Рейтинг публікацій за середньою оцінкою</h2>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th style="width: 70px;">Місце</th>
                            <th>Публікація</th>
                            <th>Категорія</th>
                            <th class="text-center">Середня оцінка</th>
                            <th class="text-center">Кількість відгуків</th>
                            <th class="text-end">Дія</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $rank = 1; ?>
                        <?php foreach ($ratingRanking as $row): ?>
                            <?php $hasReviews = $row['reviews_count'] > 0; ?>
                            <tr>
                                <td>
                                    <?php if ($hasReviews): ?>
                                        <span class="badge <?= $rank === 1 ? 'bg-warning text-dark' : ($rank === 2 ? 'bg-secondary' : ($rank === 3 ? 'bg-danger' : 'bg-light text-dark border')) ?> fs-6">
                                            #<?= $rank++ ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="text-muted">—</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?= Html::a(Html::encode($row['title']), ['/post/view', 'id' => $row['post_id']], [
                                        'class' => 'fw-semibold text-dark text-decoration-none',
                                    ]) ?>
                                    <div class="text-muted small"><?= Html::encode($row['date']) ?></div>
                                </td>
                                <td>
                                    <?php if (!empty($row['category_name'])): ?>
                                        <?= Html::a(Html::encode($row['category_name']), ['/post/index', 'slug' => $row['category_slug']], [
                                            'class' => 'ab-category-badge',
                                        ]) ?>
                                    <?php else: ?>
                                        <span class="text-muted">—</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <?php if ($hasReviews): ?>
                                        <?php $rounded = (int) round((float) $row['avg_rating']); ?>
                                        <div class="ab-stars-display">
                                            <?= str_repeat('★', $rounded) . str_repeat('☆', 5 - $rounded) ?>
                                        </div>
                                        <strong><?= number_format((float) $row['avg_rating'], 2) ?> / 5</strong>
                                    <?php else: ?>
                                        <span class="badge bg-light text-muted border">Відгуків ще немає</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <span class="badge <?= $hasReviews ? 'bg-dark' : 'bg-secondary' ?> rounded-pill px-3">
                                        <?= (int) $row['reviews_count'] ?>
                                    </span>
                                </td>
                                <td class="text-end">
                                    <?= Html::a('Оцінити', ['/site/comment', 'post_id' => $row['post_id']], [
                                        'class' => 'btn btn-sm btn-outline-danger',
                                    ]) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Блок 2: Детальна статистика (MIN/MAX) та розподіл оцінок від 1 до 5 -->
        <section class="ab-article-box">
            <h2 class="h4 fw-bold mb-3">Детальна статистика та розподіл оцінок (1–5 зірок)</h2>
            <div class="table-responsive">
                <table class="table table-bordered align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>Публікація</th>
                            <th class="text-center">Відгуків</th>
                            <th class="text-center">Середня</th>
                            <th class="text-center">Мін.</th>
                            <th class="text-center">Макс.</th>
                            <th class="text-center">1★</th>
                            <th class="text-center">2★</th>
                            <th class="text-center">3★</th>
                            <th class="text-center">4★</th>
                            <th class="text-center">5★</th>
                            <th style="min-width: 190px;">Наочний розподіл</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($postsStats as $row): ?>
                            <?php
                            $count = (int) $row['reviews_count'];
                            $dist = $row['distribution'];
                            ?>
                            <tr>
                                <td>
                                    <?= Html::a(Html::encode($row['title']), ['/post/view', 'id' => $row['post_id']], [
                                        'class' => 'fw-semibold text-dark text-decoration-none',
                                    ]) ?>
                                </td>
                                <td class="text-center fw-bold"><?= $count ?></td>
                                <td class="text-center">
                                    <?php if ($count > 0): ?>
                                        <span class="fw-bold text-danger"><?= number_format((float) $row['avg_rating'], 2) ?></span>
                                    <?php else: ?>
                                        <span class="text-muted small">Немає відгуків</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <?= $row['min_rating'] !== null ? $row['min_rating'] . '★' : '<span class="text-muted">—</span>' ?>
                                </td>
                                <td class="text-center">
                                    <?= $row['max_rating'] !== null ? $row['max_rating'] . '★' : '<span class="text-muted">—</span>' ?>
                                </td>
                                <?php for ($star = 1; $star <= 5; $star++): ?>
                                    <td class="text-center <?= $dist[$star] > 0 ? 'fw-semibold' : 'text-muted' ?>">
                                        <?= $dist[$star] ?>
                                    </td>
                                <?php endfor; ?>
                                <td>
                                    <?php if ($count === 0): ?>
                                        <span class="text-muted small">Оцінки відсутні</span>
                                    <?php else: ?>
                                        <div class="d-flex flex-column gap-1">
                                            <?php for ($star = 5; $star >= 1; $star--): ?>
                                                <?php $pct = (int) round(($dist[$star] / $count) * 100); ?>
                                                <div class="d-flex align-items-center gap-2 small">
                                                    <span class="text-muted" style="width: 24px;"><?= $star ?>★</span>
                                                    <div class="ab-dist-bar flex-grow-1">
                                                        <div class="ab-dist-fill" style="width: <?= $pct ?>%;"></div>
                                                    </div>
                                                    <span class="text-muted" style="width: 32px; text-align: right;"><?= $pct ?>%</span>
                                                </div>
                                            <?php endfor; ?>
                                        </div>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    <?php endif; ?>
</div>