<?php

namespace app\controllers;

use app\models\ReviewStatistics;
use yii\web\Controller;

class StatisticsController extends Controller
{
    public function actionIndex(): string
    {
        $summary = ReviewStatistics::getOverallSummary();
        $ratingRanking = ReviewStatistics::getPostsStatistics(true);
        $postsStats = ReviewStatistics::getPostsStatistics(false);

        return $this->render('index', [
            'summary' => $summary,
            'ratingRanking' => $ratingRanking,
            'postsStats' => $postsStats,
        ]);
    }
}