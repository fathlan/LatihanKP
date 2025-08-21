<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\models\Formulir */
/* @var $form yii\widgets\ActiveForm */

$this->title = 'Isi Forms';
$this->params['breadcrumbs'][] = $this->title;

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PENGKAJIAN KEPERAWATAN POLIKLINIK KEBIDANAN</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f3f4f6;
        }
        .form-group .form-check {
            margin-right: 1.5rem;
            display: inline-flex;
            align-items: center;
        }
        .form-group .form-check input[type="radio"],
        .form-group .form-check input[type="checkbox"] {
            margin-right: 0.5rem;
        }
        .form-group .control-label {
            display: none;
        }
        .form-group .help-block {
            display: none;
        }
        .form-control-static {
            display: inline-block;
            width: auto;
            border-bottom: 1px solid #ccc;
            padding: 0 5px;
        }
        .form-group.field-formulir-no_rm {
            margin-bottom: 0;
        }
        .form-group.field-formulir-nama_lengkap label,
        .form-group.field-formulir-tanggal_lahir label,
        .form-group.field-formulir-no_rm label {
            display: inline-block;
            width: auto;
            margin-right: 0.5rem;
        }
    </style>
</head>
<body class="p-4 sm:p-8">
    <?php $form = ActiveForm::begin([
        'id' => 'pengkajian-form',
        'options' => ['class' => 'container mx-auto max-w-4xl bg-white p-6 sm:p-10 rounded-lg shadow-lg'],
    ]); ?>
    
    <!-- Header -->
    <!-- Header -->
<div class="flex justify-between items-start mb-6 border-b-2 border-gray-800 pb-2">
    <!-- Left: Title -->
    <div class="text-left">
        <h2 class="text-lg font-bold leading-tight">PENGKAJIAN KEPERAWATAN</h2>
        <h2 class="text-lg font-bold leading-tight">POLIKLINIK KEBIDANAN</h2>
    </div>
    
    <!-- Right: Patient Info -->
    <div class="text-right text-sm">
        <div class="flex items-center justify-end mb-1">
            <label class="mr-2">Nama Lengkap:</label>
            <span class="font-medium">PASIEN CONTOH</span>
        </div>
        <div class="flex items-center justify-end mb-1">
            <label class="mr-2">Tanggal Lahir:</label>
            <span class="font-medium">20 April 1998</span>
        </div>
        <div class="flex items-center justify-end">
            <label class="mr-2">No. RM:</label>
            <span class="font-medium">00-17-XX-XX</span>
        </div>
    </div>
</div>

<!-- Sub Header with Date Info -->
<div class="flex justify-between items-center mb-4 text-sm">
    <div class="space-y-1">
        <div class="flex items-center">
            <label class="w-24">Tanggal Pengkajian</label>
            <span class="mx-2">:</span>
            <?= $form->field($model, 'tanggal_pengkajian')->textInput([
                'type' => 'date',
                'value' => $model->tanggal_pengkajian ?: '2024-11-13',
                'class' => 'border-b border-gray-400 p-1 text-sm bg-transparent'
            ])->label(false) ?>
        </div>
        
        <div class="flex items-center">
            <label class="w-24">Jam Pengkajian</label>
            <span class="mx-2">:</span>
            <?= $form->field($model, 'jam_pengkajian')->textInput([
                'type' => 'time',
                'value' => $model->jam_pengkajian ?: '13:40',
                'class' => 'border-b border-gray-400 p-1 text-sm bg-transparent'
            ])->label(false) ?>
        </div>
        
        <div class="flex items-center">
            <label class="w-24">Ruang</label>
            <span class="mx-2">:</span>
            <?= $form->field($model, 'ruang')->textInput([
                'value' => $model->ruang ?: '',
                'class' => 'border-b border-gray-400 p-1 text-sm bg-transparent'
            ])->label(false) ?>
        </div>
    </div>
</div>

    <!-- Section 1: Pengkajian saat datang -->
    <div class="bg-gray-200 text-sm sm:text-base font-bold p-2 mb-4 rounded-md">
        Pengkajian saat datang (diisi oleh perawat)
    </div>
    <div class="space-y-4 mb-6 text-sm">
        <div class="flex items-center space-x-4">
            <p class="w-1/4">1. Cara masuk</p>
            <div class="flex-1 flex flex-wrap gap-4">
                <?= $form->field($model, 'cara_masuk')->checkboxList(
                    ['Jalan' => 'Jalan tanpa bantuan', 'Kursi' => 'Kursi tanpa bantuan', 'Tidur' => 'Tidur dorong', 'Lain-lain' => 'Lain-lain']
                )->label(false); ?>
            </div>
        </div>
        <div class="flex items-center space-x-4">
            <p class="w-1/4">2. Anamnesis</p>
            <div class="flex-1 flex flex-wrap gap-4 items-center">
                <?= $form->field($model, 'anamnesis')->checkboxList(
                    ['Autoanamnesis' => 'Autoanamnesis', 'Aloanamnesis' => 'Aloanamnesis']
                )->label(false); ?>
                <div class="flex items-center space-x-2">
                    <label>Diperoleh:</label>
                    <?= $form->field($model, 'diperoleh')->textInput(['class' => 'border-b border-gray-400 p-1 text-xs w-24'])->label(false) ?>
                    <label>Hubungan:</label>
                    <?= $form->field($model, 'hubungan')->textInput(['class' => 'border-b border-gray-400 p-1 text-xs w-24'])->label(false) ?>
                </div>
            </div>
        </div>
        <div class="flex items-center space-x-4">
            <p class="w-1/4">Alergi</p>
            <?= $form->field($model, 'alergi')->textInput(['placeholder' => '', 'class' => 'flex-1 border-b border-gray-400 p-1 text-xs'])->label(false) ?>
        </div>
        <div class="flex items-center space-x-4">
            <p class="w-1/4">3. Keluhan utama saat ini</p>
            <?= $form->field($model, 'keluhan_utama')->textInput(['class' => 'flex-1 border-b border-gray-400 p-1 text-xs'])->label(false) ?>
        </div>
        <div class="flex items-center space-x-4">
            <p class="w-1/4">4. Pemeriksaan Fisik</p>
        
    </div>
    </div>

    <!-- Section 2: Pemeriksaan Fisik -->
    
    <div class="space-y-4 mb-6 text-sm">
        <div class="flex items-center space-x-4">
            <p class="w-1/4">a. Keadaan umum</p>
            <div class="flex-1 flex flex-wrap gap-4">
                <?= $form->field($model, 'keadaan_umum')->checkboxList(
                    ['Tidak tampak sakit' => 'Tidak tampak sakit', 'Sakit' => 'Sakit', 'Sedang' => 'Sedang', 'Berat' => 'Berat']
                )->label(false); ?>
            </div>
        </div>
        <div class="flex items-center space-x-4">
            <p class="w-1/4">b. Warna kulit</p>
            <div class="flex-1 flex flex-wrap gap-4">
                <?= $form->field($model, 'warna_kulit')->checkboxList(
                    ['Normal' => 'Normal', 'Sianosis' => 'Sianosis', 'Pucat' => 'Pucat', 'Kemerahan' => 'Kemerahan']
                )->label(false); ?>
            </div>
        </div>
    </div>
    
    <!-- Section 3: Detailed Tables -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6 text-xs">
        <!-- Kesadaran -->
        <div class="border border-gray-400 rounded-lg p-2">
            <div class="bg-gray-200 font-bold text-center mb-2 rounded-md py-1">Kesadaran</div>
            <div class="space-y-1">
                <?= $form->field($model, 'kesadaran')->radioList(
                    [
                        'Compos mentis' => 'Compos mentis', 
                        'Apatis' => 'Apatis', 
                        'Somnolen' => 'Somnolen', 
                        'Sopor' => 'Sopor', 
                        'Soporokoma' => 'Soporokoma', 
                        'Koma' => 'Koma'
                    ],
                    [
                        'item' => function ($index, $label, $name, $checked, $value) {
                            $checked = $checked ? 'checked' : '';
                            return "<div class='flex items-center space-x-1 text-xs'><input type='radio' name='{$name}' value='{$value}' {$checked} class='w-3 h-3'><label class='text-xs'>{$label}</label></div>";
                        }
                    ]
                )->label(false); ?>
            </div>
        </div>

        <!-- Tanda Vital -->
        <div class="border border-gray-400 rounded-lg p-2">
            <div class="bg-gray-200 font-bold text-center mb-2 rounded-md py-1">Tanda vital</div>
            <div class="space-y-2">
                <div class="flex items-center">
                    <p class="font-bold w-8">TD</p>
                    <span class="mx-1">:</span>
                    <?= $form->field($model, 'td')->textInput([
                        'value' => is_array($model->td) ? implode(', ', $model->td) : $model->td, 
                        'class' => 'flex-1 border-b border-gray-400 p-1 text-xs bg-transparent',
                        'placeholder' => '120/80 mmHg'
                    ])->label(false) ?>
                </div>
                
                <div class="flex items-center">
                    <p class="font-bold w-8">N</p>
                    <span class="mx-1">:</span>
                    <?= $form->field($model, 'n')->textInput([
                        'value' => is_array($model->n) ? implode(', ', $model->n) : $model->n, 
                        'class' => 'flex-1 border-b border-gray-400 p-1 text-xs bg-transparent',
                        'placeholder' => 'x/menit'
                    ])->label(false) ?>
                </div>
                
                <div class="flex items-center">
                    <p class="font-bold w-8">P</p>
                    <span class="mx-1">:</span>
                    <?= $form->field($model, 'p')->textInput([
                        'value' => is_array($model->p) ? implode(', ', $model->p) : $model->p, 
                        'class' => 'flex-1 border-b border-gray-400 p-1 text-xs bg-transparent',
                        'placeholder' => 'x/menit'
                    ])->label(false) ?>
                </div>
                <!-- tes -->
                <div class="flex items-center">
                    <p class="font-bold w-8">S</p>
                    <span class="mx-1">:</span>
                    <?= $form->field($model, 's')->textInput([
                        'value' => is_array($model->s) ? implode(', ', $model->s) : $model->s, 
                        'class' => 'flex-1 border-b border-gray-400 p-1 text-xs bg-transparent',
                        'placeholder' => '°C'
                    ])->label(false) ?>
                </div>
            </div>
        </div>

        <!-- Fungsional -->
        <div class="border border-gray-400 rounded-lg p-2">
            <div class="bg-gray-200 font-bold text-center mb-2 rounded-md py-1">Fungsional</div>
            <div class="space-y-1 text-xs">
                <div class="flex items-center">
                    <p class="w-10 text-xs">1. Alat bantu</p>
                    <span class="mx-1">:</span>
                    <?= $form->field($model, 'alat_bantu')->textInput([
                        'value' => is_array($model->alat_bantu) ? implode(', ', $model->alat_bantu) : $model->alat_bantu, 
                        'class' => 'flex-1 border-b border-gray-400 p-1 text-xs bg-transparent w-28'
                    ])->label(false) ?>
                </div>
                
                <div class="flex items-center">
                    <p class="w-10 text-xs">2. Prothesa</p>
                    <span class="mx-1">:</span>
                    <?= $form->field($model, 'prothesa')->textInput([
                        'value' => is_array($model->prothesa) ? implode(', ', $model->prothesa) : $model->prothesa, 
                        'class' => 'flex-1 border-b border-gray-400 p-1 text-xs bg-transparent w-28'
                    ])->label(false) ?>
                </div>
                
                <div class="flex items-center">
                    <p class="w-10 text-xs">3. Cacat tubuh</p>
                    <span class="mx-1">:</span>
                    <?= $form->field($model, 'cacat_tubuh')->textInput([
                        'value' => is_array($model->cacat_tubuh) ? implode(', ', $model->cacat_tubuh) : $model->cacat_tubuh, 
                        'class' => 'flex-1 border-b border-gray-400 p-1 text-xs bg-transparent w-28'
                    ])->label(false) ?>
                </div>
                
                <div class="mt-2">
                    <p class="text-xs mb-1">4. ADL:</p>
                    <div class="ml-2">
                        <?= $form->field($model, 'adl')->checkboxList(
                            [
                                'Mandi-Mandiri' => 'Mandi - Mandiri', 
                                'Mandi-Dibantu' => 'Mandi - Dibantu'
                            ],
                            [
                                'item' => function ($index, $label, $name, $checked, $value) {
                                    $checked = $checked ? 'checked' : '';
                                    return "<div class='flex items-center space-x-1 text-xs mb-1'><input type='checkbox' name='{$name}[]' value='{$value}' {$checked} class='w-3 h-3'><label class='text-xs'>{$label}</label></div>";
                                }
                            ]
                        )->label(false); ?>
                    </div>
                </div>
                
                <div class="flex items-center">
                    <p class="w-10 text-xs">5. Riwayat jatuh</p>
                    <span class="mx-1">:</span>
                    <?= $form->field($model, 'riwayat_jatuh')->textInput([
                        'value' => is_array($model->riwayat_jatuh) ? implode(', ', $model->riwayat_jatuh) : $model->riwayat_jatuh, 
                        'class' => 'flex-1 border-b border-gray-400 p-1 text-xs bg-transparent w-28'
                    ])->label(false) ?>
                </div>
            </div>
        </div>

        <!-- Antropometri -->
        <div class="border border-gray-400 rounded-lg p-2">
            <div class="bg-gray-200 font-bold text-center mb-2 rounded-md py-1">Antropometri</div>
            <div class="space-y-1 text-xs">
                <div class="flex items-center">
                    <p class="w-16 text-xs">Berat badan</p>
                    <span class="mx-1">:</span>
                    <?= $form->field($model, 'berat_badan')->textInput([
                        'value' => is_array($model->berat_badan) ? implode(', ', $model->berat_badan) : $model->berat_badan, 
                        'class' => 'flex-1 border-b border-gray-400 p-1 text-xs bg-transparent w-16'
                    ])->label(false) ?>
                    <span class="ml-1 text-xs">Kg</span>
                </div>
                
                <div class="flex items-center">
                    <p class="w-16 text-xs">Tinggi badan</p>
                    <span class="mx-1">:</span>
                    <?= $form->field($model, 'tinggi_badan')->textInput([
                        'value' => is_array($model->tinggi_badan) ? implode(', ', $model->tinggi_badan) : $model->tinggi_badan, 
                        'class' => 'flex-1 border-b border-gray-400 p-1 text-xs bg-transparent w-16'
                    ])->label(false) ?>
                    <span class="ml-1 text-xs">Cm</span>
                </div>
                
                <div class="flex items-center">
                    <p class="w-16 text-xs">Panjang badan</p>
                    <span class="mx-1">:</span>
                    <?= $form->field($model, 'panjang_badan')->textInput([
                        'value' => is_array($model->panjang_badan) ? implode(', ', $model->panjang_badan) : $model->panjang_badan, 
                        'class' => 'flex-1 border-b border-gray-400 p-1 text-xs bg-transparent w-16'
                    ])->label(false) ?>
                    <span class="ml-1 text-xs">Cm</span>
                </div>
                
                <div class="flex items-center">
                    <p class="w-16 text-xs">Lingkar kepala (LK)</p>
                    <span class="mx-1">:</span>
                    <?= $form->field($model, 'lingkar_kepala')->textInput([
                        'value' => is_array($model->lingkar_kepala) ? implode(', ', $model->lingkar_kepala) : $model->lingkar_kepala, 
                        'class' => 'flex-1 border-b border-gray-400 p-1 text-xs bg-transparent w-16'
                    ])->label(false) ?>
                    <span class="ml-1 text-xs">Cm</span>
                </div>
                
                <div class="flex items-center">
                    <p class="w-16 text-xs">Lingkar lengan</p>
                    <span class="mx-1">:</span>
                    <?= $form->field($model, 'lingkar_lengan')->textInput([
                        'value' => is_array($model->lingkar_lengan) ? implode(', ', $model->lingkar_lengan) : $model->lingkar_lengan, 
                        'class' => 'flex-1 border-b border-gray-400 p-1 text-xs bg-transparent w-16'
                    ])->label(false) ?>
                    <span class="ml-1 text-xs">Cm</span>
                </div>
                
                <div class="mt-2 pt-1 border-t border-gray-300">
                    <p class="text-[10px] text-gray-600">IMT</p>
                    <p class="text-[10px] text-gray-600 mt-1">Catatan:</p>
                    <p class="text-[10px] text-gray-600">PB & LK Khusus Pediatri</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Section 4: Riwayat Penyakit -->
    <div class="bg-gray-200 text-sm sm:text-base font-bold p-2 mb-4 rounded-md">
        Riwayat Penyakit
    </div>
    <div class="space-y-4 mb-6 text-sm">
        <div class="flex items-center space-x-4">
            <p class="w-1/4">c. Status gizi</p>
            <span class="mx-1">:</span>
            <div class="flex-1 flex flex-wrap gap-4">
                <?= $form->field($model, 'status_gizi')->checkboxList(
                    ['Ideal' => 'Ideal', 'Kurang' => 'Kurang', 'Obesitas' => 'Obesitas/overweight']
                )->label(false); ?>
            </div>
        </div>
        <div class="flex items-center space-x-4">
            <p class="w-1/4">5. Riwayat penyakit sekarang</p>
                        <span class="mx-1">:</span>

            <?= $form->field($model, 'riwayat_penyakit_sekarang')->textInput(['value' => is_array($model->riwayat_penyakit_sekarang) ? implode(', ', $model->riwayat_penyakit_sekarang) : $model->riwayat_penyakit_sekarang, 'class' => 'flex-1 border-b border-gray-400 p-1 text-xs'])->label(false) ?>
        </div>
        <div class="flex items-center space-x-4">
            <p class="w-1/4">6. Penyakit umum</p>
                        <span class="mx-1">:</span>

            <div class="flex-1 flex flex-wrap gap-4">
                <?= $form->field($model, 'penyakit_umum')->checkboxList(
                    ['DM' => 'DM', 'Hipertensi' => 'Hipertensi', 'Jantung' => 'Jantung', 'Lain-lain' => 'Lain-lain']
                )->label(false); ?>
            </div>
        </div>
        <div class="flex items-center space-x-4">
            <p class="w-1/4">7. Riwayat penyakit</p>
                        <span class="mx-1">:</span>

            <div class="flex-1 flex flex-wrap gap-4">
                <?= $form->field($model, 'riwayat_penyakit')->radioList(
                    ['Ya' => 'Ya', 'Tidak' => 'Tidak']
                )->label(false); ?>
            </div>
        </div>
        <div class="flex items-center space-x-4">
            <p class="w-1/4">8. Riwayat penyakit keluarga</p>
                        <span class="mx-1">:</span>

            <div class="flex-1 flex flex-wrap gap-4">
                <?= $form->field($model, 'riwayat_keluarga')->radioList(
                    ['Ya' => 'Ya', 'Tidak' => 'Tidak']
                )->label(false); ?>
            </div>
        </div>
 <!-- 9. Riwayat operasi -->
<div class="flex items-center space-x-4">
    <p class="w-1/4">9. Riwayat operasi</p>
    <span class="mx-1">:</span>

    <div class="flex-1 flex flex-col gap-2">
        <?= $form->field($model, 'riwayat_operasi')->radioList(
            ['Ya' => 'Ya', 'Tidak' => 'Tidak'],
            [
                'class' => 'flex gap-4',
                'item' => function ($index, $label, $name, $checked, $value) {
                    $checked = $checked ? 'checked' : '';
                    return "<div class='flex items-center space-x-1'>
                        <input type='radio' name='{$name}' value='{$value}' {$checked} 
                               onclick='document.getElementById(\"operasi-fields\").style.display = this.value === \"Ya\" ? \"flex\" : \"none\"'>
                        <label>{$label}</label>
                    </div>";
                }
            ]
        )->label(false); ?>

        <!-- Field tambahan operasi -->
        <div id="operasi-fields" class="flex gap-4 items-center flex-wrap" style="display: none;">
            <div class="flex items-center space-x-2">
                <label>Operasi apa?</label>
                <?= $form->field($model, 'operasi_apa', ['template' => '{input}'])->textInput([
                    'class' => 'border-b border-gray-400 p-1 text-xs'
                ])->label(false) ?>
            </div>
            <div class="flex items-center space-x-2">
                <label>Kapan?</label>
                <?= $form->field($model, 'kapan_operasi', ['template' => '{input}'])->textInput([
                    'class' => 'border-b border-gray-400 p-1 text-xs w-16'
                ])->label(false) ?>
            </div>
        </div>
    </div>
</div>

<!-- 10. Riwayat dirawat di RS -->
<div class="flex items-center space-x-4">
    <p class="w-1/4">10. Riwayat pernah dirawat di RS</p>
    <span class="mx-1">:</span>

    <div class="flex-1 flex flex-col gap-2">
        <?= $form->field($model, 'riwayat_dirawat')->radioList(
            ['Ya' => 'Ya', 'Tidak' => 'Tidak'],
            [
                'class' => 'flex gap-4',
                'item' => function ($index, $label, $name, $checked, $value) {
                    $checked = $checked ? 'checked' : '';
                    return "<div class='flex items-center space-x-1'>
                        <input type='radio' name='{$name}' value='{$value}' {$checked} 
                               onclick='document.getElementById(\"dirawat-fields\").style.display = this.value === \"Ya\" ? \"flex\" : \"none\"'>
                        <label>{$label}</label>
                    </div>";
                }
            ]
        )->label(false); ?>

        <!-- Field tambahan dirawat -->
        <div id="dirawat-fields" class="flex gap-4 items-center flex-wrap" style="display: none;">
            <div class="flex items-center space-x-2">
                <label>Penyakit apa?</label>
                <?= $form->field($model, 'penyakit_dirawat', ['template' => '{input}'])->textInput([
                    'class' => 'border-b border-gray-400 p-1 text-xs'
                ])->label(false) ?>
            </div>
            <div class="flex items-center space-x-2">
                <label>Kapan?</label>
                <?= $form->field($model, 'kapan_dirawat', ['template' => '{input}'])->textInput([
                    'class' => 'border-b border-gray-400 p-1 text-xs w-16'
                ])->label(false) ?>
            </div>
        </div>
    </div>
</div>

    <!-- Section 5: Pengkajian risiko jatuh -->
    <div class="bg-gray-200 text-sm sm:text-base font-bold p-2 mb-4 rounded-md">
        Pengkajian risiko jatuh
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-6 py-3 text-left font-bold text-gray-500 uppercase tracking-wider w-10">No</th>
                    <th class="px-6 py-3 text-left font-bold text-gray-500 uppercase tracking-wider">Risiko</th>
                    <th class="px-6 py-3 text-left font-bold text-gray-500 uppercase tracking-wider w-24">Skala</th>
                    <th class="px-6 py-3 text-left font-bold text-gray-500 uppercase tracking-wider w-16">Hasil</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <tr>
                    <td class="px-6 py-4 font-medium text-gray-900 text-center">1</td>
                    <td class="px-6 py-4 text-gray-900">Riwayat jatuh yang baru atau dalam 3 bulan terakhir</td>
                    <td class="px-6 py-4 text-gray-500"><p>Tidak = 0</p><p>Ya = 25</p></td>
                    <td class="px-6 py-4 text-gray-500 text-center"><?= $form->field($model, 'hasil_risiko_1', ['template' => '{input}'])->textInput(['value' => is_array($model->hasil_risiko_1) ? implode(', ', $model->hasil_risiko_1) : $model->hasil_risiko_1, 'class' => 'w-12 border border-gray-400 rounded-md p-1 text-center text-xs'])->label(false) ?></td>
                </tr>
                <tr>
                    <td class="px-6 py-4 font-medium text-gray-900 text-center">2</td>
                    <td class="px-6 py-4 text-gray-900">Diagnosa medis sekunder > 1</td>
                    <td class="px-6 py-4 text-gray-500"><p>Tidak = 0</p><p>Ya = 15</p></td>
                    <td class="px-6 py-4 text-gray-500 text-center"><?= $form->field($model, 'hasil_risiko_2', ['template' => '{input}'])->textInput(['value' => is_array($model->hasil_risiko_2) ? implode(', ', $model->hasil_risiko_2) : $model->hasil_risiko_2, 'class' => 'w-12 border border-gray-400 rounded-md p-1 text-center text-xs'])->label(false) ?></td>
                </tr>
                <tr>
                    <td class="px-6 py-4 font-medium text-gray-900 text-center">3</td>
                    <td class="px-6 py-4 text-gray-900">Alat bantu jalan</td>
                    <td class="px-6 py-4 text-gray-500"><p>Mandiri, bedrets, dibantu perawat, kursi roda = 0</p><p>Mencengkeram furniture/sesuatu untuk topangan = 15</p></td>
                    <td class="px-6 py-4 text-gray-500 text-center"><?= $form->field($model, 'hasil_risiko_3', ['template' => '{input}'])->textInput(['value' => is_array($model->hasil_risiko_3) ? implode(', ', $model->hasil_risiko_3) : $model->hasil_risiko_3, 'class' => 'w-12 border border-gray-400 rounded-md p-1 text-center text-xs'])->label(false) ?></td>
                </tr>
                <tr>
                    <td class="px-6 py-4 font-medium text-gray-900 text-center">4</td>
                    <td class="px-6 py-4 text-gray-900">Ad akses IV atau terapi heparin lock</td>
                    <td class="px-6 py-4 text-gray-500"><p>Tidak = 0</p><p>Ya = 20</p></td>
                    <td class="px-6 py-4 text-gray-500 text-center"><?= $form->field($model, 'hasil_risiko_4', ['template' => '{input}'])->textInput(['value' => is_array($model->hasil_risiko_4) ? implode(', ', $model->hasil_risiko_4) : $model->hasil_risiko_4, 'class' => 'w-12 border border-gray-400 rounded-md p-1 text-center text-xs'])->label(false) ?></td>
                </tr>
                <tr>
                    <td class="px-6 py-4 font-medium text-gray-900 text-center">5</td>
                    <td class="px-6 py-4 text-gray-900">Cara berjalan/berpindah</td>
                    <td class="px-6 py-4 text-gray-500"><p>Normal = 0</p><p>Lemah, langkah, diseret = 10</p><p>Terganggu, perlu bantuan, keseimbangan buruk = 20</p></td>
                    <td class="px-6 py-4 text-gray-500 text-center"><?= $form->field($model, 'hasil_risiko_5', ['template' => '{input}'])->textInput(['value' => is_array($model->hasil_risiko_5) ? implode(', ', $model->hasil_risiko_5) : $model->hasil_risiko_5, 'class' => 'w-12 border border-gray-400 rounded-md p-1 text-center text-xs'])->label(false) ?></td>
                </tr>
                <tr>
                    <td class="px-6 py-4 font-medium text-gray-900 text-center">6</td>
                    <td class="px-6 py-4 text-gray-900">Status mental</td>
                    <td class="px-6 py-4 text-gray-500"><p>Orientasi sesuai kemampuan diri = 0</p><p>Lupa keterbatasan diri = 15</p></td>
                    <td class="px-6 py-4 text-gray-500 text-center"><?= $form->field($model, 'hasil_risiko_6', ['template' => '{input}'])->textInput(['value' => is_array($model->hasil_risiko_6) ? implode(', ', $model->hasil_risiko_6) : $model->hasil_risiko_6, 'class' => 'w-12 border border-gray-400 rounded-md p-1 text-center text-xs'])->label(false) ?></td>
                </tr>
                <tr>
                    <td colspan="3" class="px-6 py-4 text-right font-bold text-gray-900">Nilai total</td>
                    <td class="px-6 py-4 text-center font-bold text-gray-900"><?= $form->field($model, 'nilai_total', ['template' => '{input}'])->textInput(['value' => is_array($model->nilai_total) ? implode(', ', $model->nilai_total) : $model->nilai_total, 'class' => 'w-16 border border-gray-400 rounded-md p-1 text-center text-xs'])->label(false) ?></td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Risk Categories -->
    <div class="mt-3 border border-gray-400 rounded-lg overflow-hidden">
        <table class="w-full text-xs sm:text-sm">
            <tbody>
                <tr class="bg-white border-b border-gray-400">
                    <td class="p-4 font-bold text-left">Tidak berisiko: 0-24</td>
                    <td class="p-4 text-left font-bold">Perawatan yang baik</td>
                </tr>
                <tr class="bg-white border-b border-gray-400">
                    <td class="p-4 font-bold text-left">Risiko rendah: 25-44</td>
                    <td class="p-4 text-left">Lakukan intervensi jatuh standar</td>
                </tr>
                <tr class="bg-white">
                    <td class="p-4 font-bold text-left">Risiko tinggi: >=45</td>
                    <td class="p-4 text-left">Lakukan intervensi jatuh risiko tinggi</td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Form buttons -->
    <div class="form-group mt-6 text-right">
        <?= Html::submitButton('Simpan', ['class' => 'bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded']) ?>
    </div>
    
    <?php ActiveForm::end(); ?>
</body>
</html>
