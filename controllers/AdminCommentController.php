<?php

namespace app\controllers;

use app\models\Comment;
use app\models\User;
use Yii;
use yii\data\ActiveDataProvider;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;

class AdminCommentController extends Controller
{
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                        'matchCallback' => static fn(): bool =>
                            Yii::$app->user->identity->role === User::ROLE_AUTHOR,
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ];
    }

    public function actionIndex(?string $q = null): string
    {
        $search = trim((string) $q);

        $query = Comment::find()
            ->with(['post', 'user'])
            ->orderBy(['id' => SORT_DESC]);

        if ($search !== '') {
            $lower = mb_strtolower($search, 'UTF-8');
            $upperFirst = mb_strtoupper(mb_substr($lower, 0, 1, 'UTF-8'), 'UTF-8')
                . mb_substr($lower, 1, null, 'UTF-8');
            $variants = array_values(array_unique([$search, $lower, $upperFirst]));

            $or = ['or'];
            foreach ($variants as $term) {
                $or[] = ['like', 'content', $term];
                $or[] = ['like', 'author_name', $term];
            }
            $query->andWhere($or);
        }

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => ['pageSize' => 15],
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
            'search' => $search,
        ]);
    }

    public function actionDelete(int $id): Response
    {
        $comment = $this->findModel($id);
        $comment->delete();

        Yii::$app->session->setFlash('success', 'Коментар видалено.');
        return $this->redirect(['index']);
    }

    protected function findModel(int $id): Comment
    {
        $model = Comment::findOne($id);
        if ($model === null) {
            throw new NotFoundHttpException('Коментар не знайдено.');
        }

        return $model;
    }
}