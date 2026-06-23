<?php

namespace app\controllers;

use app\models\Articles;
use app\models\Comments;
use Yii;
use yii\data\ActiveDataProvider;
use yii\db\Exception;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\UploadedFile;
use yii\widgets\InputWidget;

/**
 * ArticlesController implements the CRUD actions for Articles model.
 */
class ArticlesController extends Controller
{
    /**
     * @inheritDoc
     */
    public function behaviors()
    {
        return array_merge(
            parent::behaviors(),
            [
                'access' => [
                    'class' => AccessControl::class,
                    'only' => ['logout', 'create', 'update', 'delete', 'index', 'view',],
                    'rules' => [
                        [
                            'actions' => ['create', 'update', 'index', 'view', 'delete'],
                            'allow' => true,
                            'roles' => ['admin'],
                        ],
                        [
                            'actions' => [ 'update', 'index', 'view',],
                            'allow' => true,
                            'roles' => ['editor'],
                        ],
                        [
                            'actions' => ['create', 'update', 'index', 'view',],
                            'allow' => true,
                            'roles' => ['author'],
                        ],
                    ],
                ],
                'verbs' => [
                    'class' => VerbFilter::className(),
                    'actions' => [
                        'delete' => ['POST'],
                    ],
                ],
            ]
        );
    }

    /**
     * Lists all Articles models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => Articles::find(),

            'pagination' => [
                'pageSize' => 50
            ],
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_DESC,
                ]
            ],

        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Articles model.
     * @param int $id ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        $model = $this->findModel($id);
        $commentModel = new Comments();

        return $this->render('view', [
            'model' => $model,
            'commentModel' => $commentModel,
        ]);
    }

    /**
     * Creates a new Articles model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new Articles();
        $model->author_id = Yii::$app->user->id;
        $model->created_at = date('Y-m-d H:i:s');
        $model->updated_at = date('Y-m-d H:i:s');

        if ($this->request->isPost) {

            if ($model->load($this->request->post())) {
                $model->imageFile = UploadedFile::getInstance($model,'imageFile');
                $model->pdfFile = UploadedFile::getInstance($model,'pdfFile');

                $model->uploadImage();
                $model->uploadPdf();

                if ($model->save(false)) {
                    return $this->redirect(['view', 'id' => $model->id]);
                }
            }
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing Articles model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $model->updated_at = date('Y-m-d H:i:s');
        $canUpdate =
            Yii::$app->user->can('updateOwnPost', ['article' => $model]) ||
            Yii::$app->user->can('updatePost', ['article' => $model]);

        if ($canUpdate) {

            if ($this->request->isPost && $model->load($this->request->post())) {

                $model->imageFile = UploadedFile::getInstance($model, 'imageFile');
                $model->pdfFile = UploadedFile::getInstance($model, 'pdfFile');

                if ($model->imageFile) {
                    $model->uploadImage();
                }

                if ($model->pdfFile) {
                    $model->uploadPdf();
                }

                if ($model->save(false)) {
                    return $this->redirect(['view', 'id' => $model->id]);
                }
            }

            return $this->render('update', [
                'model' => $model,
            ]);
        }else{
            throw new ForbiddenHttpException("شما دسترسي ويرايش اين مقاله را نداريد",1);
        }
    }

    /**
     * Deletes an existing Articles model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    public function actionAddComment($id)
    {
        $model = new Comments();
        if ($this->request->isPost && $model->load($this->request->post())) {
            $model->user_id = Yii::$app->user->id;
            $model->article_id = $id;
            $model->created_at = date('Y-m-d H:i:s');

            if ($model->save(false)) {
                return $this->redirect(['view', 'id' => $model->article_id]);
            }
        }
        return $this->redirect(['view', 'id' => $id]);
    }

    /**
     * Finds the Articles model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return Articles the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Articles::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
