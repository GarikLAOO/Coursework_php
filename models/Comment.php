<?php

namespace app\models;

use yii\db\ActiveRecord;

class Comment extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%comments}}';
    }

    public function rules(): array
    {
        return [
            [['author_name', 'content'], 'filter', 'filter' => static fn($value) => trim((string) $value)],
            [['post_id', 'author_name', 'content'], 'required',
                'message' => 'Поле «{attribute}» є обов’язковим для заповнення.',
            ],
            [['post_id', 'user_id', 'parent_id'], 'integer'],
            [['author_name'], 'string', 'min' => 2, 'max' => 50,
                'tooShort' => 'Ім’я має містити щонайменше 2 символи.',
                'tooLong' => 'Ім’я не може перевищувати 50 символів.',
            ],
            [['content'], 'string', 'min' => 2, 'max' => 1000,
                'tooShort' => 'Коментар занадто короткий (мінімум 2 символи).',
                'tooLong' => 'Коментар не може перевищувати 1000 символів.',
            ],
            [['post_id'], 'exist', 'targetClass' => Post::class, 'targetAttribute' => ['post_id' => 'id']],
            [['parent_id'], 'validateParentBelongsToPost'],
        ];
    }

    /**
     * Перевіряє, що коментар, на який відповідають, існує та належить цій же статті.
     */
    public function validateParentBelongsToPost(string $attribute): void
    {
        if (empty($this->$attribute)) {
            $this->$attribute = null;
            return;
        }

        $exists = self::find()
            ->where(['id' => (int) $this->$attribute, 'post_id' => (int) $this->post_id])
            ->exists();

        if (!$exists) {
            $this->addError($attribute, 'Коментар, на який ви намагаєтеся відповісти, не знайдено.');
        }
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'post_id' => 'Стаття',
            'author_name' => 'Ваше ім’я',
            'content' => 'Текст коментаря',
            'parent_id' => 'Відповідь на коментар',
            'created_at' => 'Дата створення',
        ];
    }

    /**
     * Групує всі коментарі статті за parent_id одним запитом (уникає N+1 запитів).
     *
     * @return array<int, self[]>
     */
    public static function getGroupedByParent(int $postId): array
    {
        $comments = self::find()
            ->with('user')
            ->where(['post_id' => $postId])
            ->orderBy(['created_at' => SORT_ASC, 'id' => SORT_ASC])
            ->all();

        $grouped = [];
        foreach ($comments as $comment) {
            $parentKey = (int) ($comment->parent_id ?? 0);
            $grouped[$parentKey][] = $comment;
        }

        return $grouped;
    }

    public function getPost()
    {
        return $this->hasOne(Post::class, ['id' => 'post_id']);
    }

    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }

    public function getParent()
    {
        return $this->hasOne(self::class, ['id' => 'parent_id']);
    }

    public function getReplies()
    {
        return $this->hasMany(self::class, ['parent_id' => 'id'])
            ->orderBy(['created_at' => SORT_ASC]);
    }
}