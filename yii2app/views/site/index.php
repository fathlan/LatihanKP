<?php

/** @var yii\web\View $this */

use yii\helpers\Html;

$this->title = 'Selamat Datang di Aplikasi Registrasi Kesehatan';
?>
<div class="site-index">

    <div class="jumbotron text-center bg-transparent mt-5 mb-5">
        <h1 class="display-4">Selamat Datang!</h1>

        <p class="lead">Aplikasi ini membantu Anda mengelola data registrasi pasien dan pemeriksaan kesehatan secara mudah dan cepat.</p>

        <?= Html::a('Mulai Registrasi', ['registrasi/index'], ['class' => 'btn btn-lg btn-success']) ?>
        <?= Html::a('Lihat Data Pemeriksaan', ['data-form/index'], ['class' => 'btn btn-lg btn-primary ml-2']) ?>
        <?= Html::a('Isi Formulir', ['formulir/index'], ['class' => 'btn btn-lg btn-warning ml-2']) ?>

    </div>

    
</div>
