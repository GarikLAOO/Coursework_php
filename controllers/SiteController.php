<?php

declare(strict_types=1);

namespace app\controllers;

use Yii;
use app\models\Category;
use app\models\Post;
use app\models\Tag;
use app\models\ContactForm;
use app\models\LoginForm;
use yii\captcha\CaptchaAction;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\base\Security;
use yii\mail\MailerInterface;
use yii\web\Controller;
use yii\web\ErrorAction;
use yii\web\Response;
use app\models\SignupForm;
use app\models\CommentForm;
use app\models\ReviewJsonStorage;

class SiteController extends Controller
{
    public function __construct(
        $id,
        $module,
        private readonly MailerInterface $mailer,
        private readonly Security $security,
        $config = [],
    ) {
        parent::__construct($id, $module, $config);
    }

    /**
     * {@inheritdoc}
     */
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['logout'],
                'rules' => [
                    [
                        'actions' => ['logout'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                    [
                        'actions' => ['signup'],
                        'allow' => true,
                        'roles' => ['?'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function actions(): array
    {
        return [
            'error' => [
                'class' => ErrorAction::class,
            ],
            'captcha' => [
                'class' => CaptchaAction::class,
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
                'transparent' => true,
            ],
        ];
    }

    /**
     * Displays homepage.
     *
     * @return string
     */
    public function actionIndex(): string
    {
        $latestPosts = Post::find()
            ->with(['category', 'author', 'tags', 'reviews'])            
            ->orderBy(['date' => SORT_DESC, 'id' => SORT_DESC])
            ->limit(6)
            ->all();

        $categories = Category::find()
            ->with('posts')
            ->orderBy(['name' => SORT_ASC])
            ->all();

        $tags = Tag::find()
            ->orderBy(['name' => SORT_ASC])
            ->all();

        return $this->render('index', [
            'latestPosts' => $latestPosts,
            'categories' => $categories,
            'tags' => $tags,
        ]);
    }

    public function actionComment(?int $post_id = null): string
    {
        $posts = Post::find()->orderBy(['date' => SORT_DESC, 'id' => SORT_DESC])->all();

        $post = null;
        if ($post_id !== null) {
            $post = Post::find()->with(['category', 'author', 'tags'])->where(['id' => $post_id])->one();
        }
        if ($post === null && !empty($posts)) {
            $post = Post::find()->with(['category', 'author', 'tags'])->where(['id' => $posts[0]->id])->one();
        }

        $model = new CommentForm();
        $model->post_id = $post?->id;

        if (!Yii::$app->user->isGuest && !Yii::$app->request->isPost) {
            $model->author_name = Yii::$app->user->identity->username;
        }

        $storage = new ReviewJsonStorage();

        if ($model->load($this->request->post())) {
            // Якщо користувач обрав іншу статтю у формі — оновлюємо активний $post
            if (!empty($model->post_id)) {
                $selectedPost = Post::find()->with(['category', 'author', 'tags'])->where(['id' => (int) $model->post_id])->one();
                if ($selectedPost !== null) {
                    $post = $selectedPost;
                }
            }

            $result = $model->processAndSave($storage);
            if ($result !== null) {
                Yii::$app->session->setFlash('success', 'Ваш відгук успішно збережено!');

                return $this->render('comment-result', [
                    'post' => $post,
                    'result' => $result,
                ]);
            }
        }

        $existingReviews = $storage->readByPost($post?->id);
        $currentAverage = ReviewJsonStorage::calculateAverageRating($existingReviews);

        return $this->render('comment', [
            'model' => $model,
            'post' => $post,
            'posts' => $posts,
            'existingReviews' => array_reverse($existingReviews),
            'currentAverage' => $currentAverage,
        ]);
    }

    /**
     * Login action.
     *
     * @return Response|string
     */
    public function actionLogin(): Response|string
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $model = new LoginForm();

        if ($model->load($this->request->post()) && $model->login()) {
            return $this->goBack();
        }

        $model->password = '';

        return $this->render('login', ['model' => $model]);
    }

    public function actionSignup()
{
    if (!Yii::$app->user->isGuest) {
        return $this->goHome();
    }

    $model = new SignupForm();
    if ($model->load(Yii::$app->request->post()) && $model->signup()) {
        Yii::$app->session->setFlash('success', 'Реєстрація успішна! Тепер ви можете увійти, використовуючи свій логін і пароль.');
        return $this->redirect(['site/login']);
    }

    return $this->render('signup', [
        'model' => $model,
    ]);
}
    /**
     * Logout action.
     *
     * @return Response
     */
    public function actionLogout(): Response
    {
        Yii::$app->user->logout();

        return $this->goHome();
    }

    /**
     * Displays contact page.
     *
     * @return Response|string
     */
    public function actionContact(): Response|string
    {
        $model = new ContactForm();

        $contact = $model->load($this->request->post()) && $model->contact(
            $this->mailer,
            Yii::$app->params['adminEmail'],
            Yii::$app->params['senderEmail'],
            Yii::$app->params['senderName'],
        );

        if ($contact) {
            Yii::$app->session->setFlash(
                'success',
                'Thank you for contacting us. We will respond to you as soon as possible.',
            );

            return $this->refresh();
        }

        return $this->render('contact', ['model' => $model]);
    }

    /**
     * Displays about page.
     *
     * @return string
     */
    public function actionAbout(): string
    {
        return $this->render('about');
    }
}
