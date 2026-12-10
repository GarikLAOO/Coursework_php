<?php

namespace app\models;

use yii\db\ActiveRecord;

class Review extends ActiveRecord
{
    public const STATUS_PENDING = 'pending_review';
    public const STATUS_PASSED = 'preliminary_check_passed';

    public static function tableName(): string
    {
        return '{{%reviews}}';
    }

    public function rules(): array
    {
        return [
            [['post_id', 'author_name', 'rating', 'content'], 'required'],
            [['post_id'], 'integer'],
            [['rating'], 'integer', 'min' => 1, 'max' => 5],
            [['author_name'], 'string', 'min' => 2, 'max' => 50],
            [['content'], 'string', 'min' => 10, 'max' => 1000],
            [['moderation_status'], 'in', 'range' => [self::STATUS_PENDING, self::STATUS_PASSED]],
            [['post_id'], 'exist', 'targetClass' => Post::class, 'targetAttribute' => ['post_id' => 'id']],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'post_id' => 'Публікація',
            'author_name' => 'Ім’я автора відгуку',
            'rating' => 'Оцінка',
            'content' => 'Текст відгуку',
            'moderation_status' => 'Статус модерації',
            'created_at' => 'Дата створення',
        ];
    }

    public function getPost()
    {
        return $this->hasOne(Post::class, ['id' => 'post_id']);
    }
}