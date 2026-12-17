<?php

namespace app\models;

use yii\db\Expression;
use yii\db\Query;

class ReviewStatistics
{
    /**
     * Повертає детальну статистику по кожній публікації:
     * кількість відгуків, середню, мінімальну, максимальну оцінки та розподіл від 1 до 5.
     *
     * @param bool $orderByRating Якщо true — сортує як рейтинг (за середньою оцінкою, потім за кількістю відгуків).
     * @return array<int, array<string, mixed>>
     */
    public static function getPostsStatistics(bool $orderByRating = false): array
    {
        $query = (new Query())
            ->select([
                'post_id' => 'p.id',
                'title' => 'p.title',
                'date' => 'p.date',
                'category_name' => 'c.name',
                'category_slug' => 'c.slug',
                'reviews_count' => new Expression('COUNT(r.id)'),
                'avg_rating' => new Expression('ROUND(AVG(r.rating), 2)'),
                'min_rating' => new Expression('MIN(r.rating)'),
                'max_rating' => new Expression('MAX(r.rating)'),
                'star_1' => new Expression('COALESCE(SUM(CASE WHEN r.rating = 1 THEN 1 ELSE 0 END), 0)'),
                'star_2' => new Expression('COALESCE(SUM(CASE WHEN r.rating = 2 THEN 1 ELSE 0 END), 0)'),
                'star_3' => new Expression('COALESCE(SUM(CASE WHEN r.rating = 3 THEN 1 ELSE 0 END), 0)'),
                'star_4' => new Expression('COALESCE(SUM(CASE WHEN r.rating = 4 THEN 1 ELSE 0 END), 0)'),
                'star_5' => new Expression('COALESCE(SUM(CASE WHEN r.rating = 5 THEN 1 ELSE 0 END), 0)'),
            ])
            ->from(['p' => '{{%posts}}'])
            ->leftJoin(['c' => '{{%categories}}'], 'c.id = p.category_id')
            ->leftJoin(['r' => '{{%reviews}}'], 'r.post_id = p.id')
            ->groupBy(['p.id', 'p.title', 'p.date', 'c.name', 'c.slug']);

        if ($orderByRating) {
            // Публікації з відгуками завжди вище за статті без відгуків
            $query->orderBy([
                new Expression('CASE WHEN COUNT(r.id) = 0 THEN 1 ELSE 0 END ASC'),
                new Expression('AVG(r.rating) DESC'),
                new Expression('COUNT(r.id) DESC'),
                'p.date' => SORT_DESC,
            ]);
        } else {
            $query->orderBy([
                'p.date' => SORT_DESC,
                'p.id' => SORT_DESC,
            ]);
        }

        $rows = $query->all();

        foreach ($rows as &$row) {
            $count = (int) $row['reviews_count'];
            $row['post_id'] = (int) $row['post_id'];
            $row['reviews_count'] = $count;
            $row['avg_rating'] = $count > 0 && $row['avg_rating'] !== null ? (float) $row['avg_rating'] : null;
            $row['min_rating'] = $count > 0 && $row['min_rating'] !== null ? (int) $row['min_rating'] : null;
            $row['max_rating'] = $count > 0 && $row['max_rating'] !== null ? (int) $row['max_rating'] : null;
            $row['distribution'] = [
                1 => (int) $row['star_1'],
                2 => (int) $row['star_2'],
                3 => (int) $row['star_3'],
                4 => (int) $row['star_4'],
                5 => (int) $row['star_5'],
            ];
        }
        unset($row);

        return $rows;
    }

    /**
     * Повертає зведену статистику по всьому блогу (для верхніх KPI-карток).
     *
     * @return array<string, mixed>
     */
    public static function getOverallSummary(): array
    {
        $totalPosts = (int) (new Query())->from('{{%posts}}')->count();

        $reviewStats = (new Query())
            ->select([
                'total_reviews' => new Expression('COUNT(id)'),
                'overall_avg' => new Expression('ROUND(AVG(rating), 2)'),
                'overall_min' => new Expression('MIN(rating)'),
                'overall_max' => new Expression('MAX(rating)'),
                'star_1' => new Expression('COALESCE(SUM(CASE WHEN rating = 1 THEN 1 ELSE 0 END), 0)'),
                'star_2' => new Expression('COALESCE(SUM(CASE WHEN rating = 2 THEN 1 ELSE 0 END), 0)'),
                'star_3' => new Expression('COALESCE(SUM(CASE WHEN rating = 3 THEN 1 ELSE 0 END), 0)'),
                'star_4' => new Expression('COALESCE(SUM(CASE WHEN rating = 4 THEN 1 ELSE 0 END), 0)'),
                'star_5' => new Expression('COALESCE(SUM(CASE WHEN rating = 5 THEN 1 ELSE 0 END), 0)'),
            ])
            ->from('{{%reviews}}')
            ->one();

        $totalReviews = (int) ($reviewStats['total_reviews'] ?? 0);

        return [
            'total_posts' => $totalPosts,
            'total_reviews' => $totalReviews,
            'overall_avg' => $totalReviews > 0 ? (float) $reviewStats['overall_avg'] : null,
            'overall_min' => $totalReviews > 0 ? (int) $reviewStats['overall_min'] : null,
            'overall_max' => $totalReviews > 0 ? (int) $reviewStats['overall_max'] : null,
            'distribution' => [
                1 => (int) ($reviewStats['star_1'] ?? 0),
                2 => (int) ($reviewStats['star_2'] ?? 0),
                3 => (int) ($reviewStats['star_3'] ?? 0),
                4 => (int) ($reviewStats['star_4'] ?? 0),
                5 => (int) ($reviewStats['star_5'] ?? 0),
            ],
        ];
    }
}