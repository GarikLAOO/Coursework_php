<?php

namespace app\controllers;

use app\models\Post;
use app\models\User;
use Yii;
use yii\data\ActiveDataProvider;
use yii\db\Query;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;

class AdminUserController extends Controller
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
                    'toggle-role' => ['POST'],
                    'delete' => ['POST'],
                ],
            ],
        ];
    }

    public function actionIndex(?string $role = null, ?string $q = null): string
    {
        $role = trim((string) $role);
        $search = trim((string) $q);

        $query = User::find()->orderBy(['role' => SORT_ASC, 'id' => SORT_DESC]);

        if (in_array($role, [User::ROLE_AUTHOR, User::ROLE_READER], true)) {
            $query->andWhere(['role' => $role]);
        } else {
            $role = '';
        }

        if ($search !== '') {
            $lower = mb_strtolower($search, 'UTF-8');
            $variants = array_values(array_unique([$search, $lower]));
            $or = ['or'];
            foreach ($variants as $term) {
                $or[] = ['like', 'username', $term];
                $or[] = ['like', 'email', $term];
            }
            $query->andWhere($or);
        }

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => ['pageSize' => 15],
        ]);

        // Кількість статей кожного користувача одним SQL-запитом
        $postCounts = (new Query())
            ->select(['author_id', 'cnt' => 'COUNT(*)'])
            ->from('{{%posts}}')
            ->groupBy('author_id')
            ->indexBy('author_id')
            ->column();

        return $this->render('index', [
            'dataProvider' => $dataProvider,
            'postCounts' => $postCounts,
            'role' => $role,
            'search' => $search,
        ]);
    }

    public function actionToggleRole(int $id): Response
    {
        $user = $this->findModel($id);

        if ((int) $user->id === (int) Yii::$app->user->id) {
            Yii::$app->session->setFlash('error', 'Не можна змінити роль власного облікового запису.');
            return $this->redirect(['index']);
        }

        $user->role = $user->role === User::ROLE_AUTHOR ? User::ROLE_READER : User::ROLE_AUTHOR;
        $user->save(false, ['role']);

        $roleLabel = $user->role === User::ROLE_AUTHOR ? 'Автор' : 'Читач';
        Yii::$app->session->setFlash('success', "Роль користувача «{$user->username}» змінено на «{$roleLabel}».");

        return $this->redirect(['index']);
    }

    public function actionDelete(int $id): Response
    {
        $user = $this->findModel($id);

        if ((int) $user->id === (int) Yii::$app->user->id) {
            Yii::$app->session->setFlash('error', 'Не можна видалити власний обліковий запис.');
            return $this->redirect(['index']);
        }

        $postsCount = (int) Post::find()->where(['author_id' => $user->id])->count();
        if ($postsCount > 0) {
            Yii::$app->session->setFlash(
                'error',
                "Користувач «{$user->username}» має публікації ({$postsCount}). Спочатку перенесіть або видаліть їх."
            );
            return $this->redirect(['index']);
        }

        try {
            $user->delete();
            Yii::$app->session->setFlash('success', "Користувача «{$user->username}» видалено.");
        } catch (\Throwable $e) {
            Yii::$app->session->setFlash('error', 'Не вдалося видалити користувача через пов’язані записи в БД.');
        }

        return $this->redirect(['index']);
    }

    protected function findModel(int $id): User
    {
        $model = User::findOne($id);
        if ($model === null) {
            throw new NotFoundHttpException('Користувача не знайдено.');
        }

        return $model;
    }
}