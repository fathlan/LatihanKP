<?php

namespace app\models;

use yii\base\Model;

/**
 * Model untuk formulir Pengkajian Keperawatan
 */
class Formulir extends Model
{
    // Header info (ditambahkan dari form yang dibuat)
    public $tanggal_pengkajian;
    public $jam_pengkajian;
    public $ruang;
    
    // Identitas pasien
    public $nama_lengkap;
    public $tanggal_lahir;
    public $no_rm;
    
    // Pengkajian saat datang
    public $cara_masuk = [];
    public $anamnesis = [];
    public $diperoleh;
    public $hubungan;
    public $alergi;
    public $keluhan_utama;
    
    // Pemeriksaan Fisik
    public $keadaan_umum = [];
    public $warna_kulit = [];
    public $kesadaran;
    
    // Tanda Vital
    public $td;
    public $n;
    public $p;
    public $s;
    
    // Fungsional
    public $alat_bantu;
    public $prothesa;
    public $cacat_tubuh;
    public $adl = [];
    public $riwayat_jatuh;
    
    // Antropometri
    public $berat_badan;
    public $tinggi_badan;
    public $panjang_badan;
    public $lingkar_kepala;
    public $lingkar_lengan;
    
    // Riwayat Penyakit
    public $status_gizi = [];
    public $riwayat_penyakit_sekarang;
    public $penyakit_umum = [];
    public $riwayat_penyakit;
    public $riwayat_keluarga;
    public $riwayat_operasi;
    public $operasi_apa;
    public $kapan_operasi;
    public $riwayat_dirawat;
    public $penyakit_dirawat;
    public $kapan_dirawat;
    
    // Risiko jatuh
    public $hasil_risiko_1;
    public $hasil_risiko_2;
    public $hasil_risiko_3;
    public $hasil_risiko_4;
    public $hasil_risiko_5;
    public $hasil_risiko_6;
    public $nilai_total;
    public $perawatan_baik = [];

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            // Header info
            [['tanggal_pengkajian', 'jam_pengkajian', 'ruang'], 'safe'],
            [['tanggal_pengkajian'], 'date', 'format' => 'php:Y-m-d'],
            [['jam_pengkajian'], 'match', 'pattern' => '/^([01]?[0-9]|2[0-3]):[0-5][0-9]$/'],
            
            // Identitas - wajib diisi
            [['nama_lengkap', 'no_rm'], 'required'],
            [['nama_lengkap', 'no_rm'], 'string', 'max' => 255],
            
            // Format tanggal lahir
            [['tanggal_lahir'], 'date', 'format' => 'php:Y-m-d'],
            
            // Field teks bebas
            [['diperoleh', 'hubungan', 'alergi', 'keluhan_utama', 'alat_bantu', 'prothesa',
              'cacat_tubuh', 'riwayat_jatuh', 'riwayat_penyakit_sekarang', 'riwayat_penyakit',
              'riwayat_keluarga', 'operasi_apa', 'kapan_operasi', 'penyakit_dirawat', 
              'kapan_dirawat', 'ruang'], 'string'],

            // Pilihan array (checkbox) - validasi setiap item
            [['cara_masuk'], 'each', 'rule' => ['in', 'range' => ['Jalan', 'Kursi', 'Tidur', 'Lain-lain']]],
            [['anamnesis'], 'each', 'rule' => ['in', 'range' => ['Autoanamnesis', 'Aloanamnesis']]],
            [['keadaan_umum'], 'each', 'rule' => ['in', 'range' => ['Tidak tampak sakit', 'Sakit ringan', 'Sakit sedang', 'Sakit berat']]],
            [['warna_kulit'], 'each', 'rule' => ['in', 'range' => ['Normal', 'Sianosis', 'Pucat', 'Kemerahan']]],
            [['adl'], 'each', 'rule' => ['in', 'range' => ['Mandi-Mandiri', 'Mandi-Dibantu']]],
            [['status_gizi'], 'each', 'rule' => ['in', 'range' => ['Ideal', 'Kurang', 'Obesitas']]],
            [['penyakit_umum'], 'each', 'rule' => ['in', 'range' => ['DM', 'Hipertensi', 'Jantung', 'Lain-lain']]],
            [['perawatan_baik'], 'each', 'rule' => ['in', 'range' => ['Lakukan intervensi standar']]],

            // Antropometri - numeric dengan range realistis
            [['berat_badan'], 'number', 'min' => 0.5, 'max' => 500],
            [['tinggi_badan', 'panjang_badan'], 'number', 'min' => 10, 'max' => 250],
            [['lingkar_kepala', 'lingkar_lengan'], 'number', 'min' => 5, 'max' => 100],
            
            // Hasil risiko jatuh - numeric dengan range sesuai skala
            [['hasil_risiko_1'], 'in', 'range' => [0, 25]],
            [['hasil_risiko_2'], 'in', 'range' => [0, 15]],
            [['hasil_risiko_3'], 'in', 'range' => [0, 15]],
            [['hasil_risiko_4'], 'in', 'range' => [0, 20]],
            [['hasil_risiko_5'], 'in', 'range' => [0, 10, 20]],
            [['hasil_risiko_6'], 'in', 'range' => [0, 15]],
            [['nilai_total'], 'number', 'min' => 0, 'max' => 125],

            // Vital signs dengan range medis yang valid
            [['td'], 'string', 'max' => 20],
            [['n'], 'integer', 'min' => 40, 'max' => 200],
            [['p'], 'integer', 'min' => 10, 'max' => 60],
            [['s'], 'number', 'min' => 32, 'max' => 42],

            // Kesadaran - enum dengan pilihan yang valid
            [['kesadaran'], 'in', 'range' => ['Compos mentis', 'Apatis', 'Somnolen', 'Sopor', 'Soporokoma', 'Koma']],

            // Riwayat (radio button) - hanya Ya/Tidak
            [['riwayat_penyakit', 'riwayat_keluarga', 'riwayat_operasi', 'riwayat_dirawat'], 
             'in', 'range' => ['Ya', 'Tidak']],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            // Header
            'tanggal_pengkajian' => 'Tanggal Pengkajian',
            'jam_pengkajian' => 'Jam Pengkajian',
            'ruang' => 'Ruang',
            
            // Identitas
            'nama_lengkap' => 'Nama Lengkap',
            'tanggal_lahir' => 'Tanggal Lahir',
            'no_rm' => 'No. Rekam Medis',
            
            // Pengkajian
            'cara_masuk' => 'Cara Masuk',
            'anamnesis' => 'Anamnesis',
            'diperoleh' => 'Diperoleh Dari',
            'hubungan' => 'Hubungan dengan Pasien',
            'alergi' => 'Alergi',
            'keluhan_utama' => 'Keluhan Utama',
            
            // Pemeriksaan Fisik
            'keadaan_umum' => 'Keadaan Umum',
            'warna_kulit' => 'Warna Kulit',
            'kesadaran' => 'Kesadaran',
            
            // Vital Signs
            'td' => 'Tekanan Darah (mmHg)',
            'n' => 'Nadi (x/menit)',
            'p' => 'Pernafasan (x/menit)',
            's' => 'Suhu (°C)',
            
            // Fungsional
            'alat_bantu' => 'Alat Bantu',
            'prothesa' => 'Prothesa',
            'cacat_tubuh' => 'Cacat Tubuh',
            'adl' => 'Activities of Daily Living',
            'riwayat_jatuh' => 'Riwayat Jatuh',
            
            // Antropometri
            'berat_badan' => 'Berat Badan (Kg)',
            'tinggi_badan' => 'Tinggi Badan (Cm)',
            'panjang_badan' => 'Panjang Badan (Cm)',
            'lingkar_kepala' => 'Lingkar Kepala (Cm)',
            'lingkar_lengan' => 'Lingkar Lengan (Cm)',
            
            // Riwayat Penyakit
            'status_gizi' => 'Status Gizi',
            'riwayat_penyakit_sekarang' => 'Riwayat Penyakit Sekarang',
            'penyakit_umum' => 'Penyakit Umum',
            'riwayat_penyakit' => 'Riwayat Penyakit',
            'riwayat_keluarga' => 'Riwayat Keluarga',
            'riwayat_operasi' => 'Riwayat Operasi',
            'operasi_apa' => 'Operasi Apa',
            'kapan_operasi' => 'Kapan Operasi',
            'riwayat_dirawat' => 'Riwayat Dirawat',
            'penyakit_dirawat' => 'Penyakit Apa',
            'kapan_dirawat' => 'Kapan Dirawat',
            
            // Risiko Jatuh
            'hasil_risiko_1' => 'Riwayat Jatuh 3 Bulan',
            'hasil_risiko_2' => 'Diagnosa Sekunder >1',
            'hasil_risiko_3' => 'Alat Bantu Jalan',
            'hasil_risiko_4' => 'IV/Heparin Lock',
            'hasil_risiko_5' => 'Cara Berjalan',
            'hasil_risiko_6' => 'Status Mental',
            'nilai_total' => 'Total Skor Risiko Jatuh',
            'perawatan_baik' => 'Perawatan yang Baik',
        ];
    }

    /**
     * Memeriksa apakah atribut adalah field array (checkbox).
     * @param string $attribute nama atribut
     * @return bool
     */
    public function isArrayField($attribute)
    {
        $arrayFields = ['cara_masuk', 'anamnesis', 'keadaan_umum', 'warna_kulit', 
                        'adl', 'status_gizi', 'penyakit_umum', 'perawatan_baik'];
        return in_array($attribute, $arrayFields, true);
    }

    /**
     * Mendapatkan nilai yang diformat dari atribut.
     * @param string $attribute nama atribut
     * @return string|mixed
     */
    public function getFormattedValue($attribute)
    {
        $value = $this->$attribute;
        if ($this->isArrayField($attribute) && is_array($value)) {
            return implode(', ', $value);
        }
        return $value;
    }

    /**
     * Menghitung total skor risiko jatuh secara otomatis
     * @return int
     */
    public function calculateRiskTotal()
    {
        $total = 0;
        $total += (int)$this->hasil_risiko_1;
        $total += (int)$this->hasil_risiko_2;
        $total += (int)$this->hasil_risiko_3;
        $total += (int)$this->hasil_risiko_4;
        $total += (int)$this->hasil_risiko_5;
        $total += (int)$this->hasil_risiko_6;
        
        $this->nilai_total = $total;
        return $total;
    }

    /**
     * Mendapatkan kategori risiko berdasarkan total skor
     * @return string
     */
    public function getRiskCategory()
    {
        $total = $this->nilai_total ?: $this->calculateRiskTotal();
        
        if ($total <= 24) {
            return 'Tidak berisiko';
        } elseif ($total <= 44) {
            return 'Risiko rendah';
        } else {
            return 'Risiko tinggi';
        }
    }

    /**
     * Mendapatkan warna indikator berdasarkan kategori risiko
     * @return string
     */
    public function getRiskColor()
    {
        $category = $this->getRiskCategory();
        switch ($category) {
            case 'Tidak berisiko':
                return 'green';
            case 'Risiko rendah':
                return 'yellow';
            case 'Risiko tinggi':
                return 'red';
            default:
                return 'gray';
        }
    }
}