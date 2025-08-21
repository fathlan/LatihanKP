<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\DataForm $model */
/** @var array $data */

$this->title = 'Cetak Pemeriksaan';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= Html::encode($this->title) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            body {
                margin: 1cm;
                font-size: 14px;
            }
            .no-print {
                display: none;
            }
        }
        th {
            width: 40%;
        }
    </style>
</head>
<body>

<div class="container mt-4">
    <div class="text-center mb-4">
        <h4>Hasil Pemeriksaan Pasien</h4>
    </div>

    <table class="table table-bordered">
        <tr>
            <th>Berat Badan</th>
            <td><?= Html::encode($data['berat'] ?? '-') ?> kg</td>
        </tr>
        <tr>
            <th>Tinggi Badan</th>
            <td><?= Html::encode($data['tinggi'] ?? '-') ?> cm</td>
        </tr>
        <tr>
            <th>IMT</th>
            <td><?= Html::encode($data['imt'] ?? '-') ?></td>
        </tr>
        <tr>
            <th>Penyakit Kronis</th>
            <td><?= Html::encode($data['penyakit_kronis'] ?? '-') ?></td>
        </tr>
        <tr>
            <th>Keterangan Penyakit</th>
            <td><?= Html::encode($data['keterangan_penyakit'] ?? '-') ?></td>
        </tr>
        <tr>
            <th>Pengobatan</th>
            <td><?= Html::encode($data['pengobatan'] ?? '-') ?></td>
        </tr>
        <tr>
            <th>Jenis Obat</th>
            <td><?= Html::encode($data['jenis_obat'] ?? '-') ?></td>
        </tr>
    </table>

    <div class="text-right mt-5">
        <p>Dicetak tanggal: <?= date('d-m-Y H:i') ?></p>
    </div>

    <div class="no-print mt-3">
        <?= Html::a('Kembali', ['view', 'id_form_data' => $model->id_form_data], ['class' => 'btn btn-secondary']) ?>
        <?= Html::a('Cetak Ulang', ['print', 'id_form_data' => $model->id_form_data], ['class' => 'btn btn-primary']) ?>
    </div>
</div>

<script>
    window.print();
</script>

</body>
</html>
