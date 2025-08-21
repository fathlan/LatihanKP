<?php

namespace app\controllers;

use app\models\Registrasi;
use yii\data\ActiveDataProvider;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter; // Digunakan untuk memfilter request berdasarkan verb HTTP

/**
 * RegistrasiController implements the CRUD actions for Registrasi model.
 */
class RegistrasiController extends Controller
{
    /**
     * @inheritDoc
     * Metode ini mendefinisikan perilaku (behaviors) untuk controller ini.
     * Contoh: VerbFilter memastikan action 'delete' hanya bisa diakses via POST.
     */
    public function behaviors()
    {
        return array_merge(
            parent::behaviors(), // Menggabungkan dengan behaviors parent class
            [
                'verbs' => [
                    'class' => VerbFilter::class, // Menggunakan kelas VerbFilter
                    'actions' => [
                        'delete' => ['POST'], // Action 'delete' hanya menerima metode POST
                    ],
                ],
            ]
        );
    }

    /**
     * Lists all Registrasi models.
     * Halaman ini menampilkan daftar semua data registrasi dalam bentuk tabel.
     *
     * @return string
     */
    public function actionIndex()
    {
        // ActiveDataProvider digunakan untuk menyediakan data ke GridView di view 'index'.
        $dataProvider = new ActiveDataProvider([
            'query' => Registrasi::find(), // Mengambil semua data dari model Registrasi
            /*
            'pagination' => [
                'pageSize' => 50 // Contoh: Mengatur jumlah item per halaman
            ],
            'sort' => [
                'defaultOrder' => [
                    'id_registrasi' => SORT_DESC, // Contoh: Mengurutkan berdasarkan id_registrasi secara descending
                ]
            ],
            */
        ]);

        // Merender view 'index' dan meneruskan $dataProvider ke dalamnya.
        return $this->render('index', [
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Registrasi model.
     * Halaman ini menampilkan detail dari satu data registrasi tertentu berdasarkan id_registrasi.
     * @param int $id_registrasi Id Registrasi dari data yang akan ditampilkan
     * @return string
     * @throws NotFoundHttpException jika model tidak ditemukan (data dengan id_registrasi tersebut tidak ada)
     */
    public function actionView($id_registrasi)
    {
        // Merender view 'view' dan meneruskan model yang ditemukan ke dalamnya.
        return $this->render('view', [
            'model' => $this->findModel($id_registrasi), // Memanggil fungsi findModel untuk mencari data
        ]);
    }

    /**
     * Creates a new Registrasi model.
     * Fungsi ini menangani pembuatan data registrasi baru.
     * Jika pembuatan berhasil, browser akan diarahkan ke halaman 'view' data yang baru dibuat.
     * @return string|\yii\web\Response
     */
    // app/controllers/RegistrasiController.php

public function actionCreate()
{
    $model = new Registrasi();

    if ($this->request->isPost) {
        if ($model->load($this->request->post())) {
            if ($model->save()) {
                return $this->redirect(['view', 'id_registrasi' => $model->id_registrasi]);
            } else {
                // Tambahkan kode ini untuk melihat error validasi
                \Yii::error("Model errors: " . print_r($model->errors, true));
                echo "<h2>Validasi Gagal!</h2>";
                echo "<pre>";
                print_r($model->errors);
                echo "</pre>";
                // Hentikan eksekusi untuk melihat hasilnya
                \Yii::$app->end();
            }   
        }
    } else {
        $model->loadDefaultValues();
    }

    return $this->render('create', [
        'model' => $model,
    ]);
}

    /**
     * Updates an existing Registrasi model.
     * Fungsi ini menangani pembaruan data registrasi yang sudah ada.
     * Jika pembaruan berhasil, browser akan diarahkan ke halaman 'view' data yang diperbarui.
     * @param int $id_registrasi Id Registrasi dari data yang akan diperbarui
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException jika model tidak ditemukan
     */
    public function actionUpdate($id_registrasi)
    {
        $model = $this->findModel($id_registrasi); // Mencari model yang akan diperbarui

        // Memeriksa apakah request adalah POST dan data form berhasil diload serta disimpan
        if ($this->request->isPost && $model->load($this->request->post())) {
            // Logika update_by dan update_time_at otomatis di model (beforeSave()).
            // Oleh karena itu, kita hanya perlu memanggil metode save().
            if ($model->save()) {
                // Jika penyimpanan berhasil, redirect ke halaman view data yang diperbarui.
                return $this->redirect(['view', 'id_registrasi' => $model->id_registrasi]);
            }
        }

        // Merender view 'update' dan meneruskan model ke dalamnya (model akan berisi data lama untuk diedit).
        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing Registrasi model.
     * Fungsi ini menangani penghapusan data registrasi.
     * Jika penghapusan berhasil, browser akan diarahkan kembali ke halaman 'index'.
     * @param int $id_registrasi Id Registrasi dari data yang akan dihapus
     * @return \yii\web\Response
     * @throws NotFoundHttpException jika model tidak ditemukan
     */
    public function actionDelete($id_registrasi)
    {
        $this->findModel($id_registrasi)->delete(); // Mencari dan menghapus model

        // Redirect kembali ke halaman index setelah penghapusan.
        return $this->redirect(['index']);
    }

    /**
     * Finds the Registrasi model based on its primary key value.
     * Fungsi helper ini digunakan untuk mencari satu model Registrasi berdasarkan ID-nya.
     * Jika model tidak ditemukan, sebuah 404 HTTP exception akan dilemparkan.
     * @param int $id_registrasi Id Registrasi yang dicari
     * @return Registrasi the loaded model
     * @throws NotFoundHttpException jika model tidak ditemukan
     */
    protected function findModel($id_registrasi)
    {
        // Mencari satu record berdasarkan id_registrasi
        if (($model = Registrasi::findOne(['id_registrasi' => $id_registrasi])) !== null) {
            return $model; // Jika ditemukan, kembalikan model
        }

        // Jika tidak ditemukan, lemparkan exception NotFoundHttpException (yang menghasilkan error 404).
        throw new NotFoundHttpException('The requested page does not exist.');
    }
}