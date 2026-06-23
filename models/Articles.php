<?php

namespace app\models;

use Yii;
use yii\web\UploadedFile;

/**
 * This is the model class for table "articles".
 *
 * @property int $id
 * @property string $title
 * @property string $content
 * @property int $category_id
 * @property int $author_id
 * @property string|null $pdf_file
 * @property string|null $image
 * @property string $created_at
 * @property string $updated_at
 *
 * @property Categories $categories
 * @property Comments[] $comments
 * @property Favorites[] $favorites
 * @property User $users
 */
class Articles extends \yii\db\ActiveRecord
{
    public $pdfFile;
    public $imageFile;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'articles';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['pdf_file', 'image'], 'default', 'value' => null],
            [['pdfFile', 'imageFile'], 'file', 'skipOnEmpty' => true, 'extensions' => 'pdf, jpg, jpeg, png'],
            [['title', 'content', 'category_id', 'author_id', 'created_at', 'updated_at'], 'required'],
            [['content'], 'string'],
            [['category_id', 'author_id'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
            [['title'], 'string', 'max' => 255],
            [['author_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['author_id' => 'id']],
            [['category_id'], 'exist', 'skipOnError' => true, 'targetClass' => Categories::class, 'targetAttribute' => ['category_id' => 'id']],
        ];
    }

    public function uploadImage()
    {
        if ($this->imageFile) {
            $fileName = uniqid('img_'). '.' . $this->imageFile->extension;

            $this->imageFile->saveAs(
                Yii::getAlias('@webroot/uploads/') . $fileName
            );

            $this->image = $fileName;
            return true;
        }
        return false;
    }

    public function uploadPdf()
    {
        if ($this->pdfFile) {
            $fileName = uniqid('pdf_'). '.pdf';

            $this->pdfFile->saveAs(
                Yii::getAlias('@webroot/uploads/') . $fileName
            );

            $this->pdf_file = $fileName;
            return true;
        }
        return false;
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'title' => 'Title',
            'content' => 'Content',
            'category_id' => 'Category ID',
            'author_id' => 'Author ID',
            'pdf_file' => 'Pdf File',
            'image' => 'Image',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[Categories]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCategory()
    {
        return $this->hasOne(Categories::class, ['id' => 'category_id']);
    }

    /**
     * Gets query for [[Comments]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getComments()
    {
        return $this->hasMany(Comments::class, ['article_id' => 'id']);
    }

    /**
     * Gets query for [[Favorites]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getFavorites()
    {
        return $this->hasMany(Favorites::class, ['article_id' => 'id']);
    }

    /**
     * Gets query for [[Users]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAuthor()
    {
        return $this->hasOne(User::class, ['id' => 'author_id']);
    }

}
