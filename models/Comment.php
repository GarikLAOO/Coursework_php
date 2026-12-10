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
            [['post_id', 'author_name', 'content'], 'required'],
            [['post_id', 'user_id', 'parent_id'], 'integer'],
            [['author_name'], 'string', 'min' => 2, 'max' => 50],
            [['content'], 'string', 'min' => 2, 'max' => 1000],
            [['post_id'], 'exist', 'targetClass' => Post::class, 'targetAttribute' => ['post_id' => 'id']],
            [['parent_id'], 'exist', 'targetClass' => self::class, 'targetAttribute' => ['parent_id' => 'id']],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'post_id' => 'Стаття',
            'author_name' => 'Ім’я',
            'content' => 'Коментар',
            'parent_id' => 'Відповідь на коментар',
            'created_at' => 'Дата створення',
        ];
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