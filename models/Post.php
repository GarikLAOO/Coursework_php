<?php

namespace app\models;

use yii\db\ActiveRecord;
use yii\helpers\HtmlPurifier;

class Post extends ActiveRecord
{
    /**
     * Рядок із мітками через кому для форми адмінпанелі.
     */
    public $tagNames = '';

    public static function tableName(): string
    {
        return '{{%posts}}';
    }

    public function rules(): array
    {
        return [
            ['title', 'filter', 'filter' => function ($value) {
                $trimmed = trim((string) $value);
                return preg_replace('/\s+/u', ' ', $trimmed);
            }],

            ['content', 'filter', 'filter' => function ($value) {
                $normalized = str_replace(["\r\n", "\r"], "\n", (string) $value);
                $trimmed = trim($normalized);
                return trim(HtmlPurifier::process($trimmed));
            }],

            [['title', 'content', 'date', 'category_id'], 'required',
                'message' => 'Поле «{attribute}» є обов’язковим для заповнення.',
            ],

            ['title', 'validateTitleLength'],

            ['content', 'validateMinWords'],

            ['date', 'date', 'format' => 'php:Y-m-d',
                'message' => 'Дата має бути у форматі РРРР-ММ-ДД (наприклад, 2026-12-13).',
            ],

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
            'date' => 'Дата публікації',
            'category_id' => 'Категорія',
            'author_id' => 'Автор',
            'tagNames' => 'Мітки (через кому)',
            'created_at' => 'Створено',
            'updated_at' => 'Оновлено',
        ];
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
}