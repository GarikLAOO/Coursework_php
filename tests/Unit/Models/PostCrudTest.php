<?php

namespace tests\unit\models;

use app\models\Category;
use app\models\Post;
use app\models\User;
use Codeception\Test\Unit;

class PostCrudTest extends Unit
{
    private User $author;
    private Category $category;

    protected function _before(): void
    {
        $this->author = User::findOne(['role' => User::ROLE_AUTHOR]) ?? $this->createAuthor();
        $this->category = Category::find()->one() ?? $this->createCategory();
    }

    private function createAuthor(): User
    {
        $user = new User([
            'username' => 'test_author_' . uniqid(),
            'email' => 'test_author_' . uniqid() . '@example.com',
            'role' => User::ROLE_AUTHOR,
            'created_at' => date('Y-m-d H:i:s'),
        ]);
        $user->setPassword('Author1234');
        $user->generateAuthKey();
        $user->save(false);

        return $user;
    }

    private function createCategory(): Category
    {
        $category = new Category([
            'name' => 'Тестова категорія ' . uniqid(),
            'slug' => 'test-cat-' . uniqid(),
            'description' => 'Опис категорії для тестів',
        ]);
        $category->save(false);

        return $category;
    }

    public function testValidationRulesWordCountAndXssSanitization(): void
    {
        $invalidPost = new Post([
            'title' => 'Авто', // менше 5 символів
            'content' => 'Занадто короткий текст статті.', // менше 10 слів
            'date' => '19-12-2026', // неправильний формат дати
            'category_id' => $this->category->id,
            'author_id' => $this->author->id,
        ]);

        $this->assertFalse($invalidPost->validate());
        $this->assertArrayHasKey('title', $invalidPost->errors);
        $this->assertArrayHasKey('content', $invalidPost->errors);
        $this->assertArrayHasKey('date', $invalidPost->errors);

        // Перевірка очищення пробілів, збереження абзаців та видалення <script>
        $sanitizedPost = new Post([
            'title' => "   Огляд    нового   Porsche   911   ",
            'content' => "  Перший абзац детального огляду сучасного спортивного автомобіля для українських доріг.\n\nДругий абзац із тестом безпеки <script>alert('XSS')</script> та висновками.  ",
            'date' => '2026-12-19',
            'category_id' => $this->category->id,
            'author_id' => $this->author->id,
        ]);

        $this->assertTrue($sanitizedPost->validate());
        $this->assertSame('Огляд нового Porsche 911', $sanitizedPost->title);
        $this->assertStringNotContainsString('<script>', $sanitizedPost->content);
        $this->assertStringContainsString("\n\n", $sanitizedPost->content);
    }

    public function testForeignKeyIntegrityValidation(): void
    {
        $post = new Post([
            'title' => 'Перевірка цілісності зовнішніх ключів',
            'content' => 'Цей текст містить більше десяти українських слів для перевірки обмежень цілісності бази даних.',
            'date' => '2026-12-19',
            'category_id' => 999999,
            'author_id' => 999999,
        ]);

        $this->assertFalse($post->validate());
        $this->assertArrayHasKey('category_id', $post->errors);
        $this->assertArrayHasKey('author_id', $post->errors);
    }

    public function testCreateReadUpdateDeleteLifecycle(): void
    {
        // Create
        $post = new Post([
            'title' => 'Тест-драйв нового електрокросовера взимку',
            'content' => 'Сучасний електромобіль впевнено тримає дорогу під час зимових поїздок українськими трасами та міськими вулицями.',
            'date' => '2026-12-19',
            'category_id' => $this->category->id,
            'author_id' => $this->author->id,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        $this->assertTrue($post->save());
        $postId = $post->id;
        $this->assertNotNull($postId);

        // Read
        $found = Post::findOne($postId);
        $this->assertNotNull($found);
        $this->assertSame('Тест-драйв нового електрокросовера взимку', $found->title);

        // Update
        $found->title = 'Оновлений тест-драйв електрокросовера';
        $this->assertTrue($found->save());
        $reloaded = Post::findOne($postId);
        $this->assertSame('Оновлений тест-драйв електрокросовера', $reloaded->title);

        // Delete
        $this->assertSame(1, $reloaded->delete());
        $this->assertNull(Post::findOne($postId));
    }
}