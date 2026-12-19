<?php

namespace tests\functional;

use app\models\Category;
use app\models\Post;
use app\models\User;
use App\tests\Support\FunctionalTester;
use yii\helpers\Url;

class AdminPostCest
{
    private User $author;
    private User $reader;
    private Category $category;

    public function _before(FunctionalTester $I): void
    {
        $this->author = User::findOne(['role' => User::ROLE_AUTHOR]) ?? $this->createUser('author_func', User::ROLE_AUTHOR);
        $this->reader = $this->createUser('reader_func_' . uniqid(), User::ROLE_READER);
        $this->category = Category::find()->one() ?? $this->createCategory();
    }

    private function createUser(string $username, string $role): User
    {
        $user = new User([
            'username' => $username,
            'email' => $username . '@example.com',
            'role' => $role,
            'created_at' => date('Y-m-d H:i:s'),
        ]);
        $user->setPassword('Password123');
        $user->generateAuthKey();
        $user->save(false);

        return $user;
    }

    private function createCategory(): Category
    {
        $cat = new Category([
            'name' => 'Огляди ' . uniqid(),
            'slug' => 'reviews-' . uniqid(),
            'description' => 'Тестова категорія',
        ]);
        $cat->save(false);

        return $cat;
    }

    public function guestCannotAccessAdminPanel(FunctionalTester $I): void
    {
        $I->amOnRoute('admin-post/index');
        $I->dontSee('Адмінпанель — Публікації');
        $I->see('Вхід');
    }

    public function readerReceivesForbiddenOnAdminPanel(FunctionalTester $I): void
    {
        $I->amLoggedInAs($this->reader->id);
        $I->amOnRoute('admin-post/index');
        $I->seeResponseCodeIs(403);
    }

    public function authorCanCreateReadUpdateAndDeletePost(FunctionalTester $I): void
    {
        $I->amLoggedInAs($this->author->id);

        // Create
        $I->amOnRoute('admin-post/create');
        $I->submitForm('#admin-post-form', [
            'Post[title]' => 'Функціональний тест огляду Toyota Camry',
            'Post[category_id]' => $this->category->id,
            'Post[date]' => '2026-12-19',
            'Post[tagNames]' => 'Toyota, тест',
            'Post[content]' => 'Цей функціональний тест перевіряє повний цикл створення та збереження автомобільної статті у базі даних.',
        ]);

        $I->see('Публікацію успішно створено.');
        $I->see('Функціональний тест огляду Toyota Camry');

        $post = Post::findOne(['title' => 'Функціональний тест огляду Toyota Camry']);
        $I->assertNotNull($post);

        // Read
        $I->amOnRoute('admin-post/view', ['id' => $post->id]);
        $I->seeResponseCodeIs(200);
        $I->see('Функціональний тест огляду Toyota Camry');

        // Update
        $I->amOnRoute('admin-post/update', ['id' => $post->id]);
        $I->submitForm('#admin-post-form', [
            'Post[title]' => 'Оновлений огляд Toyota Camry Hybrid',
            'Post[category_id]' => $this->category->id,
            'Post[date]' => '2026-12-19',
            'Post[tagNames]' => 'Toyota, гібрид',
            'Post[content]' => 'Оновлений текст публікації містить достатньо українських слів для успішного проходження серверної валідації у тесті.',
        ]);

        $I->see('Публікацію успішно оновлено.');
        $I->see('Оновлений огляд Toyota Camry Hybrid');

        // Delete (POST)
        $I->sendAjaxPostRequest(Url::to(['admin-post/delete', 'id' => $post->id]));
        $I->dontSeeRecord(Post::class, ['id' => $post->id]);
    }

    public function nonExistentPostReturnsNotFound(FunctionalTester $I): void
    {
        $I->amLoggedInAs($this->author->id);

        $I->amOnRoute('admin-post/view', ['id' => 999999]);
        $I->seeResponseCodeIs(404);

        $I->amOnRoute('admin-post/update', ['id' => 999999]);
        $I->seeResponseCodeIs(404);

        $I->sendAjaxPostRequest(Url::to(['admin-post/delete', 'id' => 999999]));
        $I->seeResponseCodeIs(404);
    }
}