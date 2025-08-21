<?php

namespace app\models;

use Yii;
use yii\db\Expression;

class Registrasi extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'registrasi';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        // Hapus 'no_rekam_medis' dari aturan 'required' karena akan diisi otomatis.
        return [
            [['nama_pasien', 'tanggal_lahir', 'nik'], 'required'],
            [['no_rekam_medis', 'no_registrasi', 'nik', 'create_by', 'update_by'], 'integer'],
            [['id_registrasi'], 'default', 'value' => null],
            [['tanggal_lahir', 'create_time_at', 'update_time_at'], 'safe'],
            [['nama_pasien'], 'string', 'max' => 255],
            [['id_registrasi', 'no_rekam_medis'], 'unique'], // Pastikan no_rekam_medis juga unik
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_registrasi' => 'Id Registrasi',
            'no_registrasi' => 'No Registrasi',
            'no_rekam_medis' => 'No Rekam Medis',
            'nama_pasien' => 'Nama Pasien',
            'tanggal_lahir' => 'Tanggal Lahir',
            'nik' => 'Nik',
            'create_by' => 'Create By',
            'create_time_at' => 'Create Time At',
            'update_by' => 'Update By',
            'update_time_at' => 'Update Time At',
        ];
    }

    /**
     * Metode ini dijalankan sebelum data disimpan ke database.
     * Kita gunakan untuk mengisi id_registrasi, no_rekam_medis, dan no_registrasi secara otomatis.
     */
    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            if ($this->isNewRecord) {
                // 1. Mengisi id_registrasi secara acak
                do {
                    $id = mt_rand(1000000000000000, 9999999999999999);
                } while (self::find()->where(['id_registrasi' => $id])->exists());
                $this->id_registrasi = $id;

                // 2. Mengisi no_rekam_medis secara acak
                do {
                    $no_rm = mt_rand(100000, 999999); // Contoh: 6 digit acak
                } while (self::find()->where(['no_rekam_medis' => $no_rm])->exists());
                $this->no_rekam_medis = $no_rm;

                // 3. Mengisi no_registrasi secara berurutan
                $lastRegistrasi = self::find()->max('no_registrasi');
                $this->no_registrasi = $lastRegistrasi + 1;

                // 4. Mengisi kolom audit
                $this->create_by = 1;
                $this->create_time_at = new Expression('NOW()');

            } else {
                // Logika untuk update
                $this->update_by = 1;
                $this->update_time_at = new Expression('NOW()');
            }

            return true;
        }
        return false;
    }
}