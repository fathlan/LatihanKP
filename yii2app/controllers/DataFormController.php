<?php

namespace app\controllers;

use Yii;
use app\models\DataForm;
use yii\data\ActiveDataProvider;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * DataFormController implements the CRUD actions for DataForm model.
 */
class DataFormController extends Controller
{
    /**
     * @inheritDoc
     */
    public function behaviors()
    {
        return array_merge(parent::behaviors(), [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ]);
    }

    /**
     * Lists all DataForm models.
     * @return string
     */
    public function actionIndex()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => DataForm::find(),
            'sort' => [
                'defaultOrder' => ['id_form_data' => SORT_DESC],
            ],
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single DataForm model.
     * @param int $id_form_data
     * @return string
     * @throws NotFoundHttpException
     */
    public function actionView($id_form_data)
    {
        return $this->render('view', [
            'model' => $this->findModel($id_form_data),
        ]);
    }

    /**
     * Creates a new DataForm model.
     * @param int|null $id_registrasi
     * @return string|\yii\web\Response
     * @throws \yii\web\BadRequestHttpException
     */
    public function actionCreate($id_registrasi = null)
    {
        $model = new DataForm();

        if ($id_registrasi === null) {
            throw new \yii\web\BadRequestHttpException('Parameter "id_registrasi" diperlukan.');
        }

        $model->id_registrasi = $id_registrasi;

        if (Yii::$app->request->isPost && $model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id_form_data' => $model->id_form_data]);
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing DataForm model.
     * @param int $id_form_data
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException
     */
    public function actionUpdate($id_form_data)
    {
        $model = $this->findModel($id_form_data);

        if (Yii::$app->request->isPost && $model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id_form_data' => $model->id_form_data]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing DataForm model.
     * @param int $id_form_data
     * @return \yii\web\Response
     * @throws NotFoundHttpException
     */
    public function actionDelete($id_form_data)
    {
        $this->findModel($id_form_data)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the DataForm model based on its primary key value.
     * @param int $id_form_data
     * @return DataForm the loaded model
     * @throws NotFoundHttpException
     */
    protected function findModel($id_form_data)
    {
        if (($model = DataForm::findOne($id_form_data)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('Data form tidak ditemukan.');
    }

    /**
     * Print the DataForm to printable view.
     * @param int $id_form_data
     * @return string
     * @throws NotFoundHttpException
     */
    public function actionPrint($id_form_data)
    {
        $model = $this->findModel($id_form_data);
        $data = json_decode($model->data, true);

        return $this->renderPartial('print', [
    'model' => $model,
    'data' => $data,
]);

    }
    
}
