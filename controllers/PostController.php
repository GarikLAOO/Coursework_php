<?php

namespace app\controllers;

use app\models\Category;
use app\models\Comment;
use app\models\Post;
use app\models\Tag;
use Yii;
use yii\data\ActiveDataProvider;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;

class PostController extends Controller
{
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['delete-comment'],
                'rules' => [
                    [
                        'actions' => ['delete-comment'],
                        'allow' => true,
                        'roles' => ['@'],
                        'matchCallback' => static function () {
                            return Yii::$app->user->identity && Yii::$app->user->identity->isAuthor();
                        },
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete-comment' => ['POST'],
                ],
            ],
        ];
    }

    public function actionIndex(?string $slug = null, ?string $tag = null): string
    {
        $query = Post::find()
            ->with(['category', 'author', 'tags', 'reviews'])            
            ->orderBy(['date' => SORT_DESC, 'id' => SORT_DESC]);

        $currentCategory = null;
        if ($slug !== null && trim($slug) !== '') {
            $currentCategory = Category::findOne(['slug' => $slug]);
            if ($currentCategory === null) {
                throw new NotFoundHttpException('Категорію не знайдено.');
            }
            $query->andWhere(['{{%posts}}.category_id' => $currentCategory->id]);
        }

        $tagQuery = $tag !== null ? trim($tag) : '';
        if ($tagQuery !== '') {
            $allTags = Tag::find()->all();
            $matchedTagIds = [];
            foreach ($allTags as $tagModel) {
                if (mb_stripos($tagModel->name, $tagQuery, 0, 'UTF-8') !== false) {
                    $matchedTagIds[] = $tagModel->id;
                }
            }

            if (empty($matchedTagIds)) {
                $query->andWhere('0=1');
            } else {
                $query->innerJoin('{{%post_tags}} pt', 'pt.post_id = {{%posts}}.id')
                    ->andWhere(['pt.tag_id' => $matchedTagIds])
                    ->distinct();
            }
        }

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => ['pageSize' => 6],
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
            'currentCategory' => $currentCategory,
            'tagQuery' => $tagQuery,
            'categories' => Category::find()->with('posts')->orderBy(['name' => SORT_ASC])->all(),
            'tags' => Tag::find()->orderBy(['name' => SORT_ASC])->all(),
        ]);
    }

    public function actionView(int $id): Response|string
    {
        $post = Post::find()
            ->with(['category', 'author', 'tags', 'reviews'])
            ->where(['id' => $id])
            ->one();

        if ($post === null) {
            throw new NotFoundHttpException('Публікацію не знайдено.');
        }

        $commentForm = new Comment();
        $commentForm->post_id = $post->id;

        if (!Yii::$app->user->isGuest) {
            $commentForm->author_name = Yii::$app->user->identity->username;
        }

        if ($commentForm->load(Yii::$app->request->post())) {
            $commentForm->post_id = $post->id;
            $commentForm->created_at = date('Y-m-d H:i:s');

            if (!Yii::$app->user->isGuest) {
                $commentForm->user_id = Yii::$app->user->id;
                $commentForm->author_name = Yii::$app->user->identity->username;
            } else {
                $commentForm->user_id = null;
            }

            if ($commentForm->parent_id === '') {
                $commentForm->parent_id = null;
            }

            if ($commentForm->save()) {
                Yii::$app->session->setFlash('success', $commentForm->parent_id
                    ? 'Вашу відповідь на коментар додано.'
                    : 'Ваш коментар успішно додано.');
                return $this->redirect(['/post/view', 'id' => $post->id, '#' => 'comment-' . $commentForm->id]);
            }
        }

        $commentsByParent = Comment::getGroupedByParent($post->id);
        $totalComments = (int) Comment::find()->where(['post_id' => $post->id])->count();

        return $this->render('view', [
            'post' => $post,
            'commentForm' => $commentForm,
            'commentsByParent' => $commentsByParent,
            'totalComments' => $totalComments,
            'categories' => Category::find()->with('posts')->orderBy(['name' => SORT_ASC])->all(),
            'tags' => Tag::find()->orderBy(['name' => SORT_ASC])->all(),
        ]);
    }

    public function actionDeleteComment(int $id): Response
    {
        $comment = Comment::findOne($id);
        if ($comment === null) {
            throw new NotFoundHttpException('Коментар не знайдено.');
        }

        $postId = $comment->post_id;
        $comment->delete();

        Yii::$app->session->setFlash('success', 'Коментар видалено.');
        return $this->redirect(['/post/view', 'id' => $postId, '#' => 'comments-section']);
    }
}