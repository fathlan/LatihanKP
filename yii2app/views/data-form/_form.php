<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
?>

<div class="data-form-form">

    <?php $form = ActiveForm::begin(); ?>

    <!-- Berat badan -->
    <div class="form-group">
        <label for="berat">Berat Badan (kg)</label>
        <input type="number" id="berat" class="form-control" name="FormInput[berat]" oninput="hitungIMT()">
    </div>

    <!-- Tinggi badan -->
    <div class="form-group">
        <label for="tinggi">Tinggi Badan (cm)</label>
        <input type="number" id="tinggi" class="form-control" name="FormInput[tinggi]" oninput="hitungIMT()">
    </div>

    <!-- Hasil IMT -->
    <div class="form-group">
        <label for="imt">IMT (Indeks Massa Tubuh)</label>
        <input type="text" id="imt" class="form-control" name="FormInput[imt]" readonly>
    </div>

    <!-- Pertanyaan 9 -->
    <div class="form-group">
        <label>Apakah pasien pernah mengalami penyakit kronis?</label><br>
        <label><input type="radio" name="FormInput[penyakit_kronis]" value="Ya" onclick="togglePenyakit(true)"> Ya</label>
        <label><input type="radio" name="FormInput[penyakit_kronis]" value="Tidak" onclick="togglePenyakit(false)"> Tidak</label>
    </div>

    <div class="form-group" id="detail-penyakit" style="display:none;">
        <label for="keterangan_penyakit">Jelaskan jenis penyakit</label>
        <input type="text" class="form-control" name="FormInput[keterangan_penyakit]">
    </div>

    <!-- Pertanyaan 10 -->
    <div class="form-group">
        <label>Apakah pasien sedang dalam pengobatan?</label><br>
        <label><input type="radio" name="FormInput[pengobatan]" value="Ya" onclick="toggleObat(true)"> Ya</label>
        <label><input type="radio" name="FormInput[pengobatan]" value="Tidak" onclick="toggleObat(false)"> Tidak</label>
    </div>

    <div class="form-group" id="detail-obat" style="display:none;">
        <label for="jenis_obat">Jenis Obat</label>
        <input type="text" class="form-control" name="FormInput[jenis_obat]">
    </div>

    <!-- Field untuk JSON data -->
    <?= $form->field($model, 'data')->hiddenInput(['id' => 'json_data'])->label(false) ?>

    <div class="form-group mt-3">
        <?= Html::submitButton('Simpan', ['class' => 'btn btn-success', 'onclick' => 'prepareJson()']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>

<?php
// JS untuk interaktivitas
$js = <<<JS
function hitungIMT() {
    let berat = parseFloat(document.getElementById("berat").value);
    let tinggi = parseFloat(document.getElementById("tinggi").value) / 100;
    if (berat > 0 && tinggi > 0) {
        let imt = (berat / (tinggi * tinggi)).toFixed(2);
        document.getElementById("imt").value = imt;
    }
}

function togglePenyakit(show) {
    document.getElementById("detail-penyakit").style.display = show ? "block" : "none";
}

function toggleObat(show) {
    document.getElementById("detail-obat").style.display = show ? "block" : "none";
}

function prepareJson() {
    const data = {
        berat: document.getElementById("berat").value,
        tinggi: document.getElementById("tinggi").value,
        imt: document.getElementById("imt").value,
        penyakit_kronis: document.querySelector('input[name="FormInput[penyakit_kronis]"]:checked')?.value || '',
        keterangan_penyakit: document.querySelector('input[name="FormInput[keterangan_penyakit]"]')?.value || '',
        pengobatan: document.querySelector('input[name="FormInput[pengobatan]"]:checked')?.value || '',
        jenis_obat: document.querySelector('input[name="FormInput[jenis_obat]"]')?.value || ''
    };
    document.getElementById("json_data").value = JSON.stringify(data);
}
JS;

$this->registerJs($js);
?>
