<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use app\models\Formulir;
use app\models\DataForm;

/**
 * FormulirController implements the CRUD actions for Formulir model.
 */
class FormulirController extends Controller
{
    /**
     * Action untuk halaman formulir.
     * @param int|null $id_registrasi ID registrasi dari URL
     * @param int|null $id_form ID form dari URL
     * @return string
     * @throws NotFoundHttpException jika data registrasi tidak ditemukan
     */
    public function actionIndex($id_registrasi = null, $id_form = null)
    {
        $model = new Formulir();
        
        // Memproses data formulir yang disubmit
        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            
            // Langkah 1: Kumpulkan semua data form ke dalam sebuah array
            $formData = $model->attributes;
            
            // Langkah 2: Ubah array data menjadi string JSON
            $jsonData = json_encode($formData, JSON_PRETTY_PRINT);
            
            // Langkah 3: Buat instance model database DataForm
            $dataFormModel = new DataForm();
            
            // Langkah 4: Isi atribut model DataForm secara dinamis
            $dataFormModel->id_registrasi = $id_registrasi;
            $dataFormModel->id_form = $id_form;
            $dataFormModel->data = $jsonData;
            $dataFormModel->create_by = Yii::$app->user->identity->id ?? 0;
            $dataFormModel->create_time_at = date('Y-m-d H:i:s');
            
            // Langkah 5: Simpan data ke database
            if ($dataFormModel->save()) {
                Yii::$app->session->setFlash('success', 'Data formulir berhasil disimpan!');
                // Arahkan ke halaman view dengan id_form_data yang baru
                return $this->redirect(['view', 'id' => $dataFormModel->id_form_data]);
            } else {
                Yii::$app->session->setFlash('error', 'Gagal menyimpan data ke database.');
                // Tampilkan pesan error dari model untuk debugging
                Yii::error('Failed to save DataForm model: ' . json_encode($dataFormModel->errors));
            }
        }
        
        // Render view 'formulir' dengan model
        return $this->render('formulir', [
            'model' => $model,
            'id_registrasi' => $id_registrasi,
            'id_form' => $id_form,
        ]);
    }

    /**
     * Action untuk menampilkan data formulir yang sudah tersimpan.
     * @param int $id ID dari model DataForm
     * @return string
     * @throws NotFoundHttpException jika data tidak ditemukan
     */
    public function actionView($id)
    {
        // Temukan data dari database berdasarkan ID
        $dataFormModel = DataForm::findOne($id);

        if ($dataFormModel === null) {
            throw new NotFoundHttpException('Data formulir tidak ditemukan.');
        }

        // Dekode data JSON menjadi array PHP
        $formData = json_decode($dataFormModel->data, true);

        return $this->render('view', [
            'model' => $formData,
            'dataFormModel' => $dataFormModel,
        ]);
    }
}
