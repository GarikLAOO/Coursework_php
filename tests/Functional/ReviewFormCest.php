<?php

namespace tests\functional;

use app\models\Category;
use app\models\Post;
use app\models\User;
use App\tests\Support\FunctionalTester;
use Yii;

class ReviewFormCest
{
    private int $postId;

    public function _before(FunctionalTester $I): void
    {
        $testJsonPath = Yii::$app->params['commentsJsonPath'] ?? Yii::getAlias('@runtime/test_comments.json');
        if (is_file($testJsonPath)) {
            @unlink($testJsonPath);
        }

        $author = User::findOne(['role' => User::ROLE_AUTHOR]);
        $category = Category::find()->one();

        $post = new Post([
            'title' => 'Стаття для тестування форми відгуків',
            'content' => 'Детальний опис автомобіля для перевірки роботи форми оцінювання та попередньої автоматизованої модерації відгуків.',
            'date' => '2026-12-19',
            'category_id' => $category->id,
            'author_id' => $author->id,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        $post->save(false);
        $this->postId = (int) $post->id;
    }

    public function submitEmptyFormShowsValidationErrors(FunctionalTester $I): void
    {
        $I->amOnRoute('site/comment', ['post_id' => $this->postId]);
        $I->submitForm('#review-comment-form', [
            'CommentForm[post_id]' => $this->postId,
            'CommentForm[author_name]' => '',
            'CommentForm[content]' => '',
        ]);

        $I->see('Поле «Ваше ім’я» є обов’язковим для заповнення.');
        $I->see('Поле «Оцінка допису (1–5 зірок)» є обов’язковим для заповнення.');
        $I->see('Поле «Текст відгуку» є обов’язковим для заповнення.');
    }

    public function submitTooShortTextShowsValidationError(FunctionalTester $I): void
    {
        $I->amOnRoute('site/comment', ['post_id' => $this->postId]);
        $I->submitForm('#review-comment-form', [
            'CommentForm[post_id]' => $this->postId,
            'CommentForm[author_name]' => 'Олег',
            'CommentForm[rating]' => '4',
            'CommentForm[content]' => 'Норм',
        ]);

        $I->see('Текст відгуку має містити щонайменше 10 символів.');
    }

    public function submitValidReviewDisplaysResultAndEscapesHtml(FunctionalTester $I): void
    {
        $I->amOnRoute('site/comment', ['post_id' => $this->postId]);
        $I->submitForm('#review-comment-form', [
            'CommentForm[post_id]' => $this->postId,
            'CommentForm[author_name]' => '<b>Іван</b>',
            'CommentForm[rating]' => '5',
            'CommentForm[content]' => "<script>alert('XSS')</script> Чудова стаття про керованість автомобіля!",
        ]);

        $I->seeResponseCodeIs(200);
        $I->see('Відгук успішно збережено!');
        $I->see('preliminary_check_passed');
        $I->see('Висока');

        // Перевірка безпечного відображення HTML-символів (екранування через Html::encode)
        $I->dontSeeInSource("<script>alert('XSS')</script>");
        $I->seeInSource('&lt;script&gt;');
        $I->dontSeeInSource('<b>Іван</b>');
        $I->seeInSource('&lt;b&gt;Іван&lt;/b&gt;');
    }

    public function submitBannedWordTriggersPendingReview(FunctionalTester $I): void
    {
        $I->amOnRoute('site/comment', ['post_id' => $this->postId]);
        $I->submitForm('#review-comment-form', [
            'CommentForm[post_id]' => $this->postId,
            'CommentForm[author_name]' => 'Марія',
            'CommentForm[rating]' => '2',
            'CommentForm[content]' => 'Цей матеріал виглядає як СпАм і відверте ШаХрАйСтВо.',
        ]);

        $I->seeResponseCodeIs(200);
        $I->see('pending_review');
        $I->see('Низька');
    }
}