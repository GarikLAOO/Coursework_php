<?php

namespace app\controllers;

use app\models\Category;
use app\models\Post;
use RuntimeException;
use Throwable;
use Yii;
use yii\data\ActiveDataProvider;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\UploadedFile;

class AdminPostController extends Controller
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
                        'matchCallback' => static function () {
                            return Yii::$app->user->identity && Yii::$app->user->identity->isAuthor();
                        },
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

    public function actionIndex(): string
    {
        $dataProvider = new ActiveDataProvider([
            'query' => Post::find()->with(['category', 'author', 'tags'])->orderBy(['date' => SORT_DESC, 'id' => SORT_DESC]),
            'pagination' => ['pageSize' => 10],
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionView(int $id): string
    {
        $model = $this->findModel($id);

        return $this->render('view', [
            'model' => $model,
        ]);
    }

    public function actionCreate()
    {
        $model = new Post();
        $model->date = date('Y-m-d');

        if ($model->load(Yii::$app->request->post())) {
            $model->author_id = Yii::$app->user->id;
            $model->created_at = date('Y-m-d H:i:s');
            $model->updated_at = date('Y-m-d H:i:s');
            $model->imageFile = UploadedFile::getInstance($model, 'imageFile');

            $transaction = Yii::$app->db->beginTransaction();
            $uploadedFullPath = null;

            try {
                if (!$model->validate()) {
                    $transaction->rollBack();
                } else {
                    if ($model->imageFile !== null) {
                        $uploadedFullPath = $model->uploadImage();
                    }

                    if (!$model->save(false)) {
                        throw new RuntimeException('Не вдалося зберегти публікацію у базі даних.');
                    }

                    $model->saveTags();
                    $transaction->commit();

                    Yii::$app->session->setFlash('success', 'Публікацію успішно створено.');
                    return $this->redirect(['index']);
                }
            } catch (Throwable $e) {
                $transaction->rollBack();

                if ($uploadedFullPath !== null && is_file($uploadedFullPath)) {
                    @unlink($uploadedFullPath);
                }
                $model->image = null;

                Yii::error($e->getMessage(), __METHOD__);
                Yii::$app->session->setFlash('error', 'Сталася помилка під час збереження публікації. Операцію скасовано.');
            }
        }

        return $this->render('create', [
            'model' => $model,
            'categories' => $this->getCategoryList(),
        ]);
    }

    public function actionUpdate(int $id)
    {
        $model = $this->findModel($id);
        $model->loadTagNames();
        $oldImage = $model->image;

        if ($model->load(Yii::$app->request->post())) {
            $model->updated_at = date('Y-m-d H:i:s');
            $model->imageFile = UploadedFile::getInstance($model, 'imageFile');

            $transaction = Yii::$app->db->beginTransaction();
            $uploadedFullPath = null;

            try {
                if (!$model->validate()) {
                    $transaction->rollBack();
                } else {
                    if ($model->imageFile !== null) {
                        $uploadedFullPath = $model->uploadImage();
                    }

                    if (!$model->save(false)) {
                        throw new RuntimeException('Не вдалося оновити публікацію у базі даних.');
                    }

                    $model->saveTags();
                    $transaction->commit();

                    // Якщо завантажено нове фото — прибираємо старе з диска
                    if ($uploadedFullPath !== null && $oldImage && $oldImage !== $model->image) {
                        Post::deleteImageFile($oldImage);
                    }

                    Yii::$app->session->setFlash('success', 'Публікацію успішно оновлено.');
                    return $this->redirect(['view', 'id' => $model->id]);
                }
            } catch (Throwable $e) {
                $transaction->rollBack();

                if ($uploadedFullPath !== null && is_file($uploadedFullPath)) {
                    @unlink($uploadedFullPath);
                }
                $model->image = $oldImage;

                Yii::error($e->getMessage(), __METHOD__);
                Yii::$app->session->setFlash('error', 'Сталася помилка під час оновлення публікації. Операцію скасовано.');
            }
        }

        return $this->render('update', [
            'model' => $model,
            'categories' => $this->getCategoryList(),
        ]);
    }

    public function actionDelete(int $id)
    {
        $model = $this->findModel($id);
        $imageToDelete = $model->image;

        $transaction = Yii::$app->db->beginTransaction();
        try {
            $model->delete();
            $transaction->commit();
            Post::deleteImageFile($imageToDelete);

            Yii::$app->session->setFlash('success', 'Публікацію видалено.');
        } catch (Throwable $e) {
            $transaction->rollBack();
            Yii::error($e->getMessage(), __METHOD__);
            Yii::$app->session->setFlash('error', 'Не вдалося видалити публікацію.');
        }

        return $this->redirect(['index']);
    }

    protected function findModel(int $id): Post
    {
        $model = Post::find()->with(['category', 'author', 'tags'])->where(['id' => $id])->one();

        if ($model === null) {
            throw new NotFoundHttpException('Запитану публікацію не знайдено.');
        }

        return $model;
    }

    protected function getCategoryList(): array
    {
        return ArrayHelper::map(Category::find()->orderBy(['name' => SORT_ASC])->all(), 'id', 'name');
    }
}