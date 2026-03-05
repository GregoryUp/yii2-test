<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\db\ActiveQuery;
use yii\behaviors\TimestampBehavior;
use yii\web\UploadedFile;

/**
 * @property int $id
 * @property string $title
 * @property int $year
 * @property string|null $description
 * @property string $isbn
 * @property string|null $cover_image
 * @property int $created_at
 * @property int $updated_at
 *
 * @property-read Author[] $authors
 * @property-read string $authorsString
 */
class Book extends ActiveRecord
{
    public ?UploadedFile $coverFile = null;

    public array $authorIds = [];

    public static function tableName(): string
    {
        return '{{%book}}';
    }

    public function behaviors(): array
    {
        return [
            TimestampBehavior::class,
        ];
    }

    public function rules(): array
    {
        return [
            [['title', 'year', 'isbn'], 'required'],
            ['title', 'string', 'max' => 255],
            ['year', 'integer', 'min' => 1000, 'max' => (int)date('Y')],
            ['description', 'string'],
            ['isbn', 'string', 'max' => 20],
            ['isbn', 'unique'],
            ['cover_image', 'string', 'max' => 255],
            ['coverFile', 'file', 'extensions' => 'png, jpg, jpeg, gif', 'maxSize' => 5 * 1024 * 1024],
            ['authorIds', 'each', 'rule' => ['integer']],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'title' => 'Название',
            'year' => 'Год выпуска',
            'description' => 'Описание',
            'isbn' => 'ISBN',
            'cover_image' => 'Обложка',
            'coverFile' => 'Фото обложки',
            'authorIds' => 'Авторы',
            'created_at' => 'Создано',
            'updated_at' => 'Обновлено',
        ];
    }

    public function getAuthors(): ActiveQuery
    {
        return $this->hasMany(Author::class, ['id' => 'author_id'])
            ->viaTable('{{%book_author}}', ['book_id' => 'id']);
    }

    public function getAuthorsString(): string
    {
        return implode(', ', array_map(fn(Author $a) => $a->fullName, $this->authors));
    }

    public function uploadCover(): bool
    {
        if ($this->coverFile === null) {
            return true;
        }

        $dir = Yii::getAlias('@webroot/uploads');
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        $fileName = Yii::$app->security->generateRandomString(10) . '.' . $this->coverFile->extension;

        if ($this->coverFile->saveAs($dir . '/' . $fileName)) {
            $this->deleteCoverFile();
            $this->cover_image = $fileName;
            return true;
        }

        return false;
    }

    public function deleteCoverFile(): void
    {
        if ($this->cover_image) {
            $path = Yii::getAlias('@webroot/uploads/') . $this->cover_image;
            if (file_exists($path)) {
                @unlink($path);
            }
        }
    }

    public function saveAuthors(): void
    {
        BookAuthor::deleteAll(['book_id' => $this->id]);

        foreach ($this->authorIds as $authorId) {
            $ba = new BookAuthor();
            $ba->book_id = $this->id;
            $ba->author_id = (int)$authorId;
            $ba->save(false);
        }
    }

    public function afterFind(): void
    {
        parent::afterFind();
        $this->authorIds = BookAuthor::find()
            ->select('author_id')
            ->where(['book_id' => $this->id])
            ->column();
    }
}
