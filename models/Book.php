<?php

declare(strict_types=1);

namespace app\models;

use Throwable;
use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;
use yii\helpers\FileHelper;
use yii\web\UploadedFile;

class Book extends ActiveRecord
{
    public $authorIds = [];
    public $coverFile = null;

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
            [['title', 'isbn'], 'trim'],
            ['description', 'default', 'value' => null],
            ['authorIds', 'default', 'value' => []],
            ['title', 'string', 'max' => 255],
            ['year', 'integer', 'min' => 0, 'max' => (int) date('Y') + 1],
            ['description', 'string'],
            ['isbn', 'string', 'max' => 32],
            ['isbn', 'unique'],
            ['authorIds', 'each', 'rule' => ['integer']],
            ['authorIds', 'each', 'rule' => ['exist', 'targetClass' => Author::class, 'targetAttribute' => 'id']],
            ['coverFile', 'image', 'extensions' => ['jpg', 'jpeg', 'png', 'webp'], 'maxSize' => 2 * 1024 * 1024, 'skipOnEmpty' => true],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'title' => 'Название',
            'year' => 'Год выпуска',
            'description' => 'Описание',
            'isbn' => 'ISBN',
            'coverFile' => 'Обложка',
            'authorIds' => 'Авторы',
            'created_at' => 'Создана',
            'updated_at' => 'Обновлена',
        ];
    }

    public function getAuthors(): ActiveQuery
    {
        return $this->hasMany(Author::class, ['id' => 'author_id'])
            ->viaTable('{{%book_author}}', ['book_id' => 'id'])
            ->orderBy(['full_name' => SORT_ASC]);
    }

    public function beforeValidate(): bool
    {
        if (!parent::beforeValidate()) {
            return false;
        }

        $this->authorIds = $this->normalizedAuthorIds();

        return true;
    }

    public function getCoverUrl(): ?string
    {
        if (!$this->cover) {
            return null;
        }

        $baseUrl = Yii::getAlias('@web', false) ?: '';

        return rtrim($baseUrl, '/') . '/' . ltrim($this->cover, '/');
    }

    public function loadAuthorIds(): void
    {
        $this->authorIds = array_map('intval', $this->getAuthors()->select('{{%author}}.id')->column());
    }

    public function saveWithAuthors(): bool
    {
        $this->coverFile = UploadedFile::getInstance($this, 'coverFile');
        $oldCover = $this->getOldAttribute('cover');
        $newCover = null;
        $this->cover = $oldCover;

        if ($this->coverFile) {
            $newCover = $this->newCoverPath();
            $this->cover = $newCover;
        }

        $transaction = static::getDb()->beginTransaction();

        try {
            if (!$this->validate()) {
                $this->cover = $oldCover;
                $transaction->rollBack();

                return false;
            }

            if ($this->coverFile && !$this->saveCoverFile()) {
                $this->cover = $oldCover;
                $transaction->rollBack();

                return false;
            }

            if (!$this->save(false)) {
                $this->deleteCoverFile($newCover);
                $this->cover = $oldCover;
                $transaction->rollBack();

                return false;
            }

            $this->syncAuthors();
            $transaction->commit();
        } catch (Throwable $exception) {
            $this->deleteCoverFile($newCover);
            $this->cover = $oldCover;
            $transaction->rollBack();

            throw $exception;
        }

        if ($newCover && $oldCover && $oldCover !== $newCover) {
            $this->deleteCoverFile($oldCover);
        }

        return true;
    }

    public function afterDelete(): void
    {
        parent::afterDelete();
        $this->deleteCoverFile($this->cover);
    }

    private function syncAuthors(): void
    {
        $ids = $this->normalizedAuthorIds();
        static::getDb()->createCommand()->delete('{{%book_author}}', ['book_id' => $this->id])->execute();

        if ($ids === []) {
            return;
        }

        $rows = array_map(fn (int $id): array => [$this->id, $id], $ids);
        static::getDb()->createCommand()->batchInsert('{{%book_author}}', ['book_id', 'author_id'], $rows)->execute();
    }

    private function normalizedAuthorIds(): array
    {
        $ids = array_map('intval', (array) $this->authorIds);

        return array_values(array_unique(array_filter($ids, fn (int $id): bool => $id > 0)));
    }

    private function newCoverPath(): string
    {
        return 'uploads/books/' . Yii::$app->security->generateRandomString(24) . '.' . $this->coverFile->extension;
    }

    private function saveCoverFile(): bool
    {
        $path = Yii::getAlias('@app/web/' . $this->cover);
        FileHelper::createDirectory(dirname($path));

        if ($this->coverFile->saveAs($path, false)) {
            return true;
        }

        $this->addError('coverFile', 'Не удалось загрузить файл.');

        return false;
    }

    private function deleteCoverFile(?string $cover): void
    {
        $cover = ltrim((string) $cover, '/');

        if ($cover === '' || !str_starts_with($cover, 'uploads/books/')) {
            return;
        }

        $path = Yii::getAlias('@app/web/' . $cover);

        if (is_file($path)) {
            @unlink($path);
        }
    }
}
