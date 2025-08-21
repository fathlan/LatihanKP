<?php

use app\models\Registrasi;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Data Registrasi';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="registrasi-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Tambah Registrasi', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'tableOptions' => ['class' => 'table table-striped table-bordered'],
        'columns' => [
            [
                'class' => 'yii\grid\SerialColumn',
                'header' => 'No', // Mengubah nama header kolom SerialColumn menjadi "No"
            ],

            [
                'attribute' => 'id_registrasi',
                'header' => 'Id Registrasi', // Mengubah nama header kolom id_registrasi
            ],
            [
                'attribute' => 'no_rekam_medis',
                'header' => 'No Rekamedis', // Mengubah nama header kolom no_rekam_medis
            ],
            [
                'attribute' => 'nama_pasien',
                'header' => 'Nama Pasien', // Mengubah nama header kolom nama_pasien
            ],
            [
                'attribute' => 'tanggal_lahir',
                'header' => 'Tanggal Lahir', // Mengubah nama header kolom tanggal_lahir
                'format' => ['date', 'php:d-m-Y'],
            ],

            // Tombol aksi
            [
                'class' => ActionColumn::class,
                'header' => 'Aksi',
                'template' => '{view} {update} {delete} {dataform}',
                'buttons' => [
                    // Tombol tambahan untuk Input Form
                    'dataform' => function ($url, $model, $key) {
                        // Anda perlu menentukan id_form yang sesuai di sini.
                        // Contoh: Kita asumsikan id_form = 1
                        $id_form = 1;

                        return Html::a(
                            'Input Form',
                            // Mengarahkan ke formulir/index dengan parameter id_registrasi dan id_form
                            ['formulir/index', 'id_registrasi' => $model->id_registrasi, 'id_form' => $id_form],
                            ['class' => 'btn btn-sm btn-warning']
                        );
                    },
                ],
                'urlCreator' => function ($action, Registrasi $model, $key, $index, $column) {
                    if ($action === 'dataform') {
                        return Url::to(['formulir/index', 'id_registrasi' => $model->id_registrasi, 'id_form' => 1]);
                    }
                    return Url::toRoute([$action, 'id_registrasi' => $model->id_registrasi]);
                }
            ],
        ],
    ]); ?>

</div>
