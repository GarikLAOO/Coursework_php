<?php

namespace tests\unit\models;

use app\models\CommentForm;
use app\models\ReviewJsonStorage;
use Codeception\Test\Unit;
use Yii;

class CommentFormAndJsonTest extends Unit
{
    private string $tempJsonPath;

    protected function _before(): void
    {
        $this->tempJsonPath = Yii::getAlias('@runtime/unit_comments_' . uniqid() . '.json');
    }

    protected function _after(): void
    {
        if (is_file($this->tempJsonPath)) {
            @unlink($this->tempJsonPath);
        }
    }

    public function testEmptyFormValidation(): void
    {
        $form = new CommentForm();

        $this->assertFalse($form->validate());
        $this->assertArrayHasKey('author_name', $form->errors);
        $this->assertArrayHasKey('rating', $form->errors);
        $this->assertArrayHasKey('content', $form->errors);
    }

    public function testOutOfRangeRatingAndTooShortTextValidation(): void
    {
        $tooLow = new CommentForm([
            'author_name' => 'А',
            'rating' => 0,
            'content' => 'Коротко',
        ]);
        $this->assertFalse($tooLow->validate());
        $this->assertArrayHasKey('author_name', $tooLow->errors);
        $this->assertArrayHasKey('rating', $tooLow->errors);
        $this->assertArrayHasKey('content', $tooLow->errors);

        $tooHigh = new CommentForm([
            'author_name' => 'Олександр',
            'rating' => 6,
            'content' => 'Достатньо довгий текст відгуку для перевірки оцінки.',
        ]);
        $this->assertFalse($tooHigh->validate());
        $this->assertArrayHasKey('rating', $tooHigh->errors);
    }

    public function testCaseInsensitiveModerationAndCategories(): void
    {
        $clean = CommentForm::moderateContent('Чудовий технічний огляд підвіски та двигуна!');
        $this->assertSame(CommentForm::STATUS_PRELIMINARY_PASSED, $clean['status']);

        $flagged = CommentForm::moderateContent('Це якийсь СпАм і ЛоХоТрОн замість чесного огляду.');
        $this->assertSame(CommentForm::STATUS_PENDING_REVIEW, $flagged['status']);
        $this->assertNotEmpty($flagged['matched_words']);

        $this->assertSame('Низька', CommentForm::getRatingCategory(1));
        $this->assertSame('Низька', CommentForm::getRatingCategory(2));
        $this->assertSame('Середня', CommentForm::getRatingCategory(3));
        $this->assertSame('Висока', CommentForm::getRatingCategory(4));
        $this->assertSame('Висока', CommentForm::getRatingCategory(5));
    }

    public function testJsonPersistenceCyrillicSupportAndAverageRating(): void
    {
        $storage = new ReviewJsonStorage($this->tempJsonPath);

        $form1 = new CommentForm([
            'post_id' => 10,
            'author_name' => 'Євгенія Їжаченко',
            'rating' => 5,
            'content' => 'Прекрасна стаття про їзду гірськими дорогами та роботу підвіски!',
        ]);
        $res1 = $form1->processAndSave($storage, false);
        $this->assertNotNull($res1);
        $this->assertSame(5.0, $res1['average_rating']);
        $this->assertSame(CommentForm::STATUS_PRELIMINARY_PASSED, $res1['moderation_status']);

        // Перевірка збереження кирилиці у файлі без \uXXXX
        $rawJson = file_get_contents($this->tempJsonPath);
        $this->assertStringContainsString('Євгенія Їжаченко', $rawJson);
        $this->assertStringNotContainsString('\u0404', $rawJson);

        // Другий відгук із нижчою оцінкою та стоп-словом у змішаному регістрі
        $form2 = new CommentForm([
            'post_id' => 10,
            'author_name' => 'Максим',
            'rating' => 2,
            'content' => 'Мені не сподобалось, виглядає як ФаКтИчНиЙ ScAm у тексті.',
        ]);
        $res2 = $form2->processAndSave($storage, false);
        $this->assertNotNull($res2);
        $this->assertSame(3.5, $res2['average_rating']);
        $this->assertSame(CommentForm::STATUS_PENDING_REVIEW, $res2['moderation_status']);

        // Повторне читання з JSON
        $reloaded = $storage->readByPost(10);
        $this->assertCount(2, $reloaded);
        $this->assertSame('Євгенія Їжаченко', $reloaded[0]['author_name']);
        $this->assertSame(3.5, ReviewJsonStorage::calculateAverageRating($reloaded));
    }

    public function testMissingAndCorruptedJsonFileHandling(): void
    {
        $storage = new ReviewJsonStorage($this->tempJsonPath);

        // 1. Відсутній файл
        $this->assertFileDoesNotExist($this->tempJsonPath);
        $this->assertSame([], $storage->readAll());
        $this->assertFalse($storage->wasLastReadCorrupted());

        // 2. Пошкоджений JSON-файл
        file_put_contents($this->tempJsonPath, '{broken json ::: [[[ ');
        $this->assertSame([], $storage->readAll());
        $this->assertTrue($storage->wasLastReadCorrupted());

        // 3. Відновлення файлу при наступному записі
        $form = new CommentForm([
            'post_id' => 15,
            'author_name' => 'Ігор',
            'rating' => 4,
            'content' => 'Перевірка відновлення пошкодженого JSON-файлу після помилки.',
        ]);
        $result = $form->processAndSave($storage, false);
        $this->assertNotNull($result);
        $this->assertCount(1, $storage->readByPost(15));
        $this->assertFalse($storage->wasLastReadCorrupted());
    }
}