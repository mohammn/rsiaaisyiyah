<?php

namespace App\Controllers\Rm;

use App\Controllers\BaseController;

use App\Models\CatatanMppModel;
use App\Models\RegPeriksaModel;
use App\Models\DpjpModel;

class CatatanMpp extends BaseController
{
    protected $regPeriksaModel;
    protected $catatanMppModel;
    protected $dpjpModel;

    public function __construct()
    {
        if (!session()->get('nama')) {
            header('Location: ' . base_url('login'));
            exit();
        }
        $this->catatanMppModel = new CatatanMppModel();
        $this->regPeriksaModel = new RegPeriksaModel();
        $this->dpjpModel = new DpjpModel();
    }

    public function cetak($noRawat, $tglImplementasi)
    {
        $noRawat = str_replace('-', '/', $noRawat);
        $pasien = $this->regPeriksaModel
            ->select('
                reg_periksa.no_rawat, 
                reg_periksa.no_rkm_medis, 
                reg_periksa.tgl_registrasi, 
                pasien.nm_pasien, 
                pasien.alamat, 
                pasien.no_tlp, 
                pasien.no_ktp, 
                pasien.jk, 
                pasien.tmp_lahir, 
                pasien.tgl_lahir,
                bangsal.nm_bangsal
            ')
            ->join('pasien', 'pasien.no_rkm_medis = reg_periksa.no_rkm_medis', 'left')
            ->join('kamar_inap', 'reg_periksa.no_rawat = kamar_inap.no_rawat', 'left')
            ->join('kamar', 'kamar_inap.kd_kamar = kamar.kd_kamar', 'left')
            ->join('bangsal', 'kamar.kd_bangsal = bangsal.kd_bangsal', 'left')
            ->where('reg_periksa.no_rawat', $noRawat)
            ->first();

        $catatanMpp = $this->catatanMppModel->getDetailWithPegawai($noRawat, $tglImplementasi);
        $dpjp = $this->dpjpModel->where('noRawat', $noRawat)->first();

        // Tambahkan (object) di depan variabel agar array berubah jadi object
        $data = (object) [
            'pasien'     => $pasien,      // Jangan pakai (object) di sini
            'dpjp'     => $dpjp,      // Jangan pakai (object) di sini
            'catatanMpp' => $catatanMpp
        ];
        echo view("cetak/catatanMpp", ["data" => $data]);

        // Load the view file and get its HTML content

    }
}
