<?php

namespace app\models;

use RuntimeException;
use Yii;
use yii\db\ActiveRecord;
use yii\helpers\FileHelper;
use yii\helpers\HtmlPurifier;
use yii\web\UploadedFile;

class Post extends ActiveRecord
{
    /**
     * Рядок із мітками через кому для форми адмінпанелі.
     */
    public $tagNames = '';

    /**
     * Віртуальне поле для завантаження зображення через UploadedFile.
     * @var UploadedFile|null
     */
    public $imageFile;

    public static function tableName(): string
    {
        return '{{%posts}}';
    }

    public function rules(): array
    {
        return [
            // 1. Очищення заголовка: trim() + заміна послідовностей пробільних символів одним пробілом
            ['title', 'filter', 'filter' => function ($value) {
                $trimmed = trim((string) $value);
                return preg_replace('/\s+/u', ' ', $trimmed);
            }],

            // 2. Очищення тексту: trim() зі збереженням абзаців + санітизація від XSS
            ['content', 'filter', 'filter' => function ($value) {
                $cleaned = HtmlPurifier::process(trim((string) $value));
                $normalized = str_replace(["\r\n", "\r"], "\n", $cleaned);
                return trim($normalized);
            }],

            // 3. Обов'язкові поля
            [['title', 'content', 'date', 'category_id'], 'required',
                'message' => 'Поле «{attribute}» є обов’язковим для заповнення.',
            ],

            // 4. Довжина заголовка (5–150 символів із урахуванням Unicode через mb_strlen)
            ['title', 'validateTitleLength'],

            // 5. Мінімальний обсяг тексту — не менше 10 слів (Unicode)
            ['content', 'validateMinWords'],

            // 6. Формат дати Y-m-d
            ['date', 'date', 'format' => 'php:Y-m-d',
                'message' => 'Дата має бути у форматі РРРР-ММ-ДД (наприклад, 2026-12-13).',
            ],

            // 7. Безпечне завантаження зображення
            ['imageFile', 'file',
                'skipOnEmpty' => true,
                'extensions' => ['jpg', 'jpeg', 'png', 'webp'],
                'checkExtensionByMimeType' => true,
                'maxSize' => 5 * 1024 * 1024, // 5 МБ
                'wrongExtension' => 'Дозволені лише зображення у форматах: jpg, jpeg, png, webp.',
                'tooBig' => 'Розмір зображення не повинен перевищувати 5 МБ.',
            ],

            [['viewed'], 'default', 'value' => 0],
            [['viewed'], 'integer', 'min' => 0],

            // 8. Інші поля та перевірка існування категорії/автора
            [['category_id', 'author_id'], 'integer'],
            [['image'], 'string', 'max' => 255],
            [['tagNames'], 'string', 'max' => 255],
            [['category_id'], 'exist', 'targetClass' => Category::class, 'targetAttribute' => ['category_id' => 'id']],
            [['author_id'], 'exist', 'targetClass' => User::class, 'targetAttribute' => ['author_id' => 'id']],
        ];
    }

    public function validateTitleLength(string $attribute): void
    {
        $length = mb_strlen((string) $this->$attribute, 'UTF-8');

        if ($length < 5) {
            $this->addError($attribute, "Заголовок занадто короткий (зараз {$length} симв.). Мінімум — 5 символів.");
        } elseif ($length > 150) {
            $this->addError($attribute, "Заголовок занадто довгий (зараз {$length} симв.). Максимум — 150 символів.");
        }
    }

    public function validateMinWords(string $attribute): void
    {
        $plainText = strip_tags((string) $this->$attribute);
        preg_match_all('/[\p{L}\p{N}]+(?:[\'\-’][\p{L}\p{N}]+)*/u', $plainText, $matches);
        $wordCount = count($matches[0]);

        if ($wordCount < 10) {
            $this->addError(
                $attribute,
                "Текст публікації містить лише {$wordCount} слів. Будь ласка, доповніть текст (мінімум 10 слів)."
            );
        }
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'title' => 'Заголовок статті',
            'content' => 'Текст публікації',
            'image' => 'Зображення',
            'imageFile' => 'Зображення статті (.jpg, .jpeg, .png, .webp, до 5 МБ)',
            'date' => 'Дата публікації',
            'category_id' => 'Категорія',
            'author_id' => 'Автор',
            'tagNames' => 'Мітки (через кому)',
            'created_at' => 'Створено',
            'updated_at' => 'Оновлено',
        ];
    }

    /**
     * Генерує унікальне ім'я файлу, зберігає його у web/uploads/ і записує шлях у $this->image.
     * Повертає повний шлях до збереженого файлу (для можливого відкату при помилці транзакції).
     */
    public function uploadImage(): ?string
    {
        if (!$this->imageFile instanceof UploadedFile) {
            return null;
        }

        $uploadDir = Yii::getAlias('@webroot/uploads');
        FileHelper::createDirectory($uploadDir);

        $extension = strtolower($this->imageFile->extension);
        $uniqueName = 'post_' . date('Ymd_His') . '_' . Yii::$app->security->generateRandomString(8) . '.' . $extension;
        $fullPath = $uploadDir . DIRECTORY_SEPARATOR . $uniqueName;

        if (!$this->imageFile->saveAs($fullPath)) {
            throw new RuntimeException('Не вдалося зберегти файл зображення на сервері.');
        }

        $this->image = 'uploads/' . $uniqueName;

        return $fullPath;
    }

    /**
     * Безпечно видаляє файл зображення з директорії web/uploads/.
     */
    public static function deleteImageFile(?string $relativePath): void
    {
        if (empty($relativePath)) {
            return;
        }

        $fileName = basename($relativePath);
        $fullPath = Yii::getAlias('@webroot/uploads') . DIRECTORY_SEPARATOR . $fileName;

        if (is_file($fullPath)) {
            @unlink($fullPath);
        }
    }

    public function loadTagNames(): void
    {
        $names = array_map(static fn(Tag $tag) => $tag->name, $this->tags);
        $this->tagNames = implode(', ', $names);
    }

    public function saveTags(): void
    {
        $this->unlinkAll('tags', true);

        $rawTags = explode(',', (string) $this->tagNames);
        $uniqueNames = [];

        foreach ($rawTags as $rawTag) {
            $name = preg_replace('/\s+/u', ' ', trim($rawTag));
            if ($name === '' || isset($uniqueNames[mb_strtolower($name, 'UTF-8')])) {
                continue;
            }
            $uniqueNames[mb_strtolower($name, 'UTF-8')] = $name;

            $tag = Tag::findOne(['name' => $name]);
            if ($tag === null) {
                $tag = new Tag(['name' => $name]);
                $tag->save();
            }

            if ($tag->id) {
                $this->link('tags', $tag);
            }
        }
    }

    public function getCategory()
    {
        return $this->hasOne(Category::class, ['id' => 'category_id']);
    }

    public function getAuthor()
    {
        return $this->hasOne(User::class, ['id' => 'author_id']);
    }

    public function getTags()
    {
        return $this->hasMany(Tag::class, ['id' => 'tag_id'])
            ->viaTable('{{%post_tags}}', ['post_id' => 'id']);
    }

    public function getComments()
    {
        return $this->hasMany(Comment::class, ['post_id' => 'id'])
            ->orderBy(['created_at' => SORT_ASC]);
    }

    public function getReviews()
    {
        return $this->hasMany(Review::class, ['post_id' => 'id'])
            ->orderBy(['created_at' => SORT_DESC]);
    }

    public function getReviewsCount(): int
    {
        return count($this->reviews);
    }

    public function getAverageRating(): ?float
    {
        $reviews = $this->reviews;
        if (empty($reviews)) {
            return null;
        }

        $sum = 0;
        foreach ($reviews as $review) {
            $sum += (int) $review->rating;
        }

        return round($sum / count($reviews), 2);
    }

    public function incrementViewed(): void
    {
        $this->updateCounters(['viewed' => 1]);
    }

    public static function getPopularPosts(int $limit = 3): array
    {
        return static::find()
            ->with(['category'])
            ->orderBy(['viewed' => SORT_DESC, 'date' => SORT_DESC, 'id' => SORT_DESC])
            ->limit($limit)
            ->all();
    }

    public static function getRecentPosts(int $limit = 3): array
    {
        return static::find()
            ->with(['category'])
            ->orderBy(['date' => SORT_DESC, 'id' => SORT_DESC])
            ->limit($limit)
            ->all();
    }
}