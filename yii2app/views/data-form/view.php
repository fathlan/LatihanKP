<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\DataForm $model */

$this->title = 'Data Form #' . $model->id_form_data;
$this->params['breadcrumbs'][] = ['label' => 'Data Form', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

$data = json_decode($model->data, true); // parsing json
?>
<div class="data-form-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'id_form_data' => $model->id_form_data], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'id_form_data' => $model->id_form_data], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Yakin ingin menghapus data ini?',
                'method' => 'post',
            ],
        ]) ?>
        <?= Html::a('Print', ['print', 'id_form_data' => $model->id_form_data], [
            'class' => 'btn btn-secondary',
            'target' => '_blank'
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id_form_data',
            'id_registrasi',
            [
                'label' => 'Data Pemeriksaan',
                'format' => 'ntext',
                'value' => print_r($data, true),
            ],
            'create_time_at',
        ],
    ]) ?>

</div>
