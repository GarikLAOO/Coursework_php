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
use yii\db\Expression;
use yii\db\Query;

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

    public function actionIndex(?string $slug = null, ?string $tag = null, ?string $q = null): string
    {
        $request = Yii::$app->request;

        $slug = trim((string) ($slug ?? $request->get('slug', '')));
        $searchQuery = trim((string) ($q ?? $request->get('q', '')));

        // Збираємо всі вибрані мітки (підтримка і ?tags[]=..., і старого ?tag=...)
        $rawTags = $request->get('tags', []);
        if (!is_array($rawTags)) {
            $rawTags = [$rawTags];
        }
        $singleTag = trim((string) ($tag ?? $request->get('tag', '')));
        if ($singleTag !== '') {
            $rawTags[] = $singleTag;
        }
        $selectedTags = array_values(array_unique(array_filter(
            array_map(static fn($item) => trim((string) $item), $rawTags),
            static fn($item) => $item !== ''
        )));

        $query = Post::find()
            ->alias('p')
            ->with(['category', 'author', 'tags', 'reviews'])
            ->orderBy(['p.date' => SORT_DESC, 'p.id' => SORT_DESC]);

        // 1. Фільтр за категорією
        $activeCategory = null;
        if ($slug !== '') {
            $activeCategory = Category::findOne(['slug' => $slug]);
            if ($activeCategory === null) {
                throw new NotFoundHttpException('Категорію не знайдено.');
            }
            $query->andWhere(['p.category_id' => $activeCategory->id]);
        }

        // 2. Фільтр за кількома мітками одночасно (AND — стаття має містити всі вибрані мітки)
        if (!empty($selectedTags)) {
            $tagsSubQuery = (new Query())
                ->select('pt.post_id')
                ->from(['pt' => '{{%post_tags}}'])
                ->innerJoin(['t' => '{{%tags}}'], 't.id = pt.tag_id')
                ->where(['t.name' => $selectedTags])
                ->groupBy('pt.post_id')
                ->having(['=', new Expression('COUNT(DISTINCT t.name)'), count($selectedTags)]);

            $query->andWhere(['p.id' => $tagsSubQuery]);
        }

        // 3. Пошук за назвою, текстом або назвою мітки (з урахуванням регістру кирилиці для SQLite)
        if ($searchQuery !== '') {
            $qLower = mb_strtolower($searchQuery, 'UTF-8');
            $qUpperFirst = mb_strtoupper(mb_substr($qLower, 0, 1, 'UTF-8'), 'UTF-8')
                . mb_substr($qLower, 1, null, 'UTF-8');
            $variants = array_values(array_unique([$searchQuery, $qLower, $qUpperFirst]));

            $searchOr = ['or'];
            foreach ($variants as $term) {
                $searchOr[] = ['like', 'p.title', $term];
                $searchOr[] = ['like', 'p.content', $term];
            }

            $tagSearchSubQuery = (new Query())
                ->select('pt.post_id')
                ->from(['pt' => '{{%post_tags}}'])
                ->innerJoin(['t' => '{{%tags}}'], 't.id = pt.tag_id');

            $tagOr = ['or'];
            foreach ($variants as $term) {
                $tagOr[] = ['like', 't.name', $term];
            }
            $tagSearchSubQuery->where($tagOr);

            $searchOr[] = ['p.id' => $tagSearchSubQuery];
            $query->andWhere($searchOr);
        }

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 6,
            ],
        ]);

        $categories = Category::find()
            ->with('posts')
            ->orderBy(['name' => SORT_ASC])
            ->all();

        $tags = Tag::find()
            ->orderBy(['name' => SORT_ASC])
            ->all();

        return $this->render('index', [
            'dataProvider' => $dataProvider,
            'categories' => $categories,
            'tags' => $tags,
            'activeCategory' => $activeCategory,
            'popularPosts' => Post::getPopularPosts(3),
            'recentPosts' => Post::getRecentPosts(3),
            'selectedTags' => $selectedTags,
            'searchQuery' => $searchQuery,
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

        $post->incrementViewed();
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
            'popularPosts' => Post::getPopularPosts(3),
            'recentPosts' => Post::getRecentPosts(3),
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