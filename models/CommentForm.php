<?php

namespace app\models;

use yii\base\Model;

class CommentForm extends Model
{
    public const STATUS_PENDING_REVIEW = 'pending_review';
    public const STATUS_PRELIMINARY_PASSED = 'preliminary_check_passed';

    /**
     * Тестовий список небажаних слів і словосполучень для попередньої авто-модерації.
     */
    public const BANNED_WORDS = [
        'спам',
        'шахрайство',
        'лохотрон',
        'купити диплом',
        'казино',
        'образа',
        'ідіот',
        'дурень',
        'нецензурне',
        'spam',
        'scam',
        'fake',
    ];

    public $post_id;
    public $author_name;
    public $rating;
    public $content;

    public function rules(): array
    {
        return [
            [['author_name', 'content'], 'filter', 'filter' => static fn($value) => trim((string) $value)],

            [['author_name', 'rating', 'content'], 'required',
                'message' => 'Поле «{attribute}» є обов’язковим для заповнення.',
            ],

            ['author_name', 'string', 'min' => 2, 'max' => 50, 'encoding' => 'UTF-8',
                'tooShort' => 'Ім’я автора має містити щонайменше 2 символи.',
                'tooLong' => 'Ім’я автора не може перевищувати 50 символів.',
            ],

            ['rating', 'integer', 'min' => 1, 'max' => 5,
                'message' => 'Оцінка має бути цілим числом від 1 до 5.',
                'tooSmall' => 'Мінімальна оцінка — 1 зірка.',
                'tooBig' => 'Максимальна оцінка — 5 зірок.',
            ],

            ['content', 'string', 'min' => 10, 'max' => 1000, 'encoding' => 'UTF-8',
                'tooShort' => 'Текст відгуку має містити щонайменше 10 символів.',
                'tooLong' => 'Текст відгуку не може перевищувати 1000 символів.',
            ],

            ['post_id', 'integer'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'post_id' => 'Публікація',
            'author_name' => 'Ваше ім’я',
            'rating' => 'Оцінка допису (1–5 зірок)',
            'content' => 'Текст відгуку',
        ];
    }

    /**
     * Визначає текстову категорію оцінки:
     * 1–2 зірки — низька, 3 зірки — середня, 4–5 зірок — висока.
     */
    public static function getRatingCategory(int $rating): string
    {
        if ($rating <= 2) {
            return 'Низька';
        }
        if ($rating === 3) {
            return 'Середня';
        }

        return 'Висока';
    }

    /**
     * Виконує попередню автоматизовану модерацію тексту без урахування регістру символів.
     *
     * @return array{status: string, label: string, message: string, matched_words: string[]}
     */
    public static function moderateContent(string $text): array
    {
        $matched = [];
        foreach (self::BANNED_WORDS as $word) {
            if (mb_stripos($text, $word, 0, 'UTF-8') !== false) {
                $matched[] = $word;
            }
        }

        if (!empty($matched)) {
            return [
                'status' => self::STATUS_PENDING_REVIEW,
                'label' => 'Потребує додаткової перевірки (pending_review)',
                'message' => 'У тексті виявлено слова або словосполучення зі списку небажаного вмісту. Відгук збережено зі статусом «pending_review» і передано на ручну перевірку модератору.',
                'matched_words' => $matched,
            ];
        }

        return [
            'status' => self::STATUS_PRELIMINARY_PASSED,
            'label' => 'Попередню перевірку пройдено (preliminary_check_passed)',
            'message' => 'Відгук пройшов попередню автоматизовану перевірку за списком слів. Зверніть увагу: це спрощений механізм фільтрації, тому статус «preliminary_check_passed» не означає остаточного схвалення до публікації.',
            'matched_words' => [],
        ];
    }

    /**
     * Валідує форму, виконує числове опрацювання оцінки й модерацію,
     * зберігає відгук у data/comments.json та (за наявності статті в БД) у таблицю reviews.
     *
     * @return array<string, mixed>|null Дані результату для представлення comment-result.php або null при помилці валідації
     */
    public function processAndSave(?ReviewJsonStorage $storage = null, bool $syncToDatabase = true): ?array
    {
        if (!$this->validate()) {
            return null;
        }

        $storage = $storage ?? new ReviewJsonStorage();
        $numericRating = (int) $this->rating;
        $postId = $this->post_id !== null && $this->post_id !== '' ? (int) $this->post_id : null;
        $createdAt = date('Y-m-d H:i:s');

        $ratingCategory = self::getRatingCategory($numericRating);
        $moderation = self::moderateContent((string) $this->content);

        $record = [
            'id' => uniqid('rev_', true),
            'post_id' => $postId,
            'author_name' => (string) $this->author_name,
            'rating' => $numericRating,
            'rating_category' => $ratingCategory,
            'content' => (string) $this->content,
            'moderation_status' => $moderation['status'],
            'created_at' => $createdAt,
        ];

        $allReviews = $storage->append($record);
        $postReviews = $postId !== null
            ? array_values(array_filter(
                $allReviews,
                static fn(array $item) => isset($item['post_id']) && (int) $item['post_id'] === $postId
            ))
            : $allReviews;

        $averageRating = ReviewJsonStorage::calculateAverageRating($postReviews);

        // Дублюємо відгук у таблицю reviews у SQLite для Модуля 4 (статистика оцінок)
        if ($syncToDatabase && $postId !== null && Post::find()->where(['id' => $postId])->exists()) {
            $review = new Review();
            $review->post_id = $postId;
            $review->author_name = (string) $this->author_name;
            $review->rating = $numericRating;
            $review->content = (string) $this->content;
            $review->moderation_status = $moderation['status'];
            $review->created_at = $createdAt;
            $review->save();
        }

        return [
            'post_id' => $postId,
            'author_name' => (string) $this->author_name,
            'rating' => $numericRating,
            'rating_category' => $ratingCategory,
            'content' => (string) $this->content,
            'average_rating' => $averageRating,
            'reviews_count' => count($postReviews),
            'moderation_status' => $moderation['status'],
            'moderation_label' => $moderation['label'],
            'moderation_message' => $moderation['message'],
            'created_at' => $createdAt,
        ];
    }
}