<?php

namespace app\models;

use yii\db\ActiveRecord;
use yii\db\ActiveQuery;

/**
 * @property int $book_id
 * @property int $author_id
 *
 * @property-read Book $book
 * @property-read Author $author
 */
class BookAuthor extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%book_author}}';
    }

    public static function primaryKey(): array
    {
        return ['book_id', 'author_id'];
    }

    public function rules(): array
    {
        return [
            [['book_id', 'author_id'], 'required'],
            [['book_id', 'author_id'], 'integer'],
            ['book_id', 'exist', 'targetClass' => Book::class, 'targetAttribute' => 'id'],
            ['author_id', 'exist', 'targetClass' => Author::class, 'targetAttribute' => 'id'],
        ];
    }

    public function getBook(): ActiveQuery
    {
        return $this->hasOne(Book::class, ['id' => 'book_id']);
    }

    public function getAuthor(): ActiveQuery
    {
        return $this->hasOne(Author::class, ['id' => 'author_id']);
    }
}
