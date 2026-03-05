<?php

namespace app\models;

use yii\db\ActiveRecord;
use yii\db\ActiveQuery;
use yii\behaviors\TimestampBehavior;

/**
 * @property int $id
 * @property string $phone
 * @property int $author_id
 * @property int $created_at
 *
 * @property-read Author $author
 */
class Subscription extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%subscription}}';
    }

    public function behaviors(): array
    {
        return [
            [
                'class' => TimestampBehavior::class,
                'updatedAtAttribute' => false,
            ],
        ];
    }

    public function rules(): array
    {
        return [
            [['phone', 'author_id'], 'required'],
            ['phone', 'string', 'max' => 20],
            ['phone', 'match', 'pattern' => '/^\+?[0-9]{10,15}$/', 'message' => 'Введите корректный номер телефона.'],
            ['author_id', 'integer'],
            ['author_id', 'exist', 'targetClass' => Author::class, 'targetAttribute' => 'id'],
            [
                ['phone', 'author_id'],
                'unique',
                'targetAttribute' => ['phone', 'author_id'],
                'message' => 'Вы уже подписаны на этого автора.',
            ],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'phone' => 'Номер телефона',
            'author_id' => 'Автор',
            'created_at' => 'Дата подписки',
        ];
    }

    public function getAuthor(): ActiveQuery
    {
        return $this->hasOne(Author::class, ['id' => 'author_id']);
    }
}
