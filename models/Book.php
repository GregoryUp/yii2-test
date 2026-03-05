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
    /** @var UploadedFile|null */
    public $coverFile = null;

    /** @var int[] */
    public $authorIds = [];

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
            ['authorIds', 'validateAuthorIds'],
        ];
    }

    public function validateAuthorIds($attribute): void
    {
        if (empty($this->authorIds)) {
            return;
        }

        $ids = array_map('intval', $this->authorIds);
        $existCount = Author::find()->where(['id' => $ids])->count();

        if ((int)$existCount !== count($ids)) {
            $this->addError($attribute, 'Один или несколько авторов не найдены.');
        }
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

    public function loadAuthorIds(): void
    {
        $this->authorIds = BookAuthor::find()
            ->select('author_id')
            ->where(['book_id' => $this->id])
            ->column();
    }

    public function uploadCover(): bool
    {
        if (!($this->coverFile instanceof UploadedFile)) {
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
            $this->coverFile = null;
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

    public function saveWithAuthors(): bool
    {
        $transaction = Yii::$app->db->beginTransaction();

        try {
            if (!$this->save()) {
                $transaction->rollBack();
                return false;
            }

            $oldAuthorIds = BookAuthor::find()
                ->select('author_id')
                ->where(['book_id' => $this->id])
                ->column();

            BookAuthor::deleteAll(['book_id' => $this->id]);

            foreach ($this->authorIds as $authorId) {
                $ba = new BookAuthor();
                $ba->book_id = $this->id;
                $ba->author_id = (int)$authorId;
                if (!$ba->save()) {
                    $transaction->rollBack();
                    return false;
                }
            }

            $transaction->commit();

            $newAuthorIds = array_map('intval', array_diff($this->authorIds, $oldAuthorIds));
            if (!empty($newAuthorIds)) {
                $this->notifySubscribers($newAuthorIds);
            }

            return true;
        } catch (\Throwable $e) {
            $transaction->rollBack();
            Yii::error($e->getMessage(), __METHOD__);
            return false;
        }
    }

    private function notifySubscribers(array $authorIds): void
    {
        try {
            Yii::$app->smsPilot->notifySubscribers($authorIds, $this->title);
        } catch (\Throwable $e) {
            Yii::error("SMS notification failed: " . $e->getMessage(), __METHOD__);
        }
    }
}
