<?php

namespace App\Controllers\Farmasi;

use App\Controllers\BaseController;

use App\Models\ObatPulangModel;
use App\Models\DetailPemberianObatModel;
use App\Models\RegPeriksaModel;
use App\Models\SysLogModel;
use App\Models\PengaturanModel;
use App\Models\DokterModel;
use App\Models\PetugasModel;
use App\Models\ResepPulangModel;
use App\Models\DpjpModel;
use App\Models\PengkajianResepModel;

class PengkajianResep extends BaseController
{
    protected $regPeriksaModel;
    protected $obatPulangModel;
    protected $detailPemberianObatModel;
    protected $sysLog;
    protected $pengaturan;
    protected $dokterModel;
    protected $petugasModel;
    protected $resepPulangModel;
    protected $dpjpModel;
    protected $pengkajianResepModel;

    public function __construct()
    {
        if (!session()->get('nama')) {
            header('Location: ' . base_url('login'));
            exit();
        }
        $this->obatPulangModel = new ObatPulangModel();
        $this->detailPemberianObatModel = new DetailPemberianObatModel();
        $this->regPeriksaModel = new RegPeriksaModel();
        $this->sysLog = new SysLogModel();
        $this->pengaturan = new PengaturanModel();
        $this->dokterModel = new DokterModel();
        $this->petugasModel = new PetugasModel();
        $this->resepPulangModel = new ResepPulangModel();
        $this->dpjpModel = new DpjpModel();
        $this->pengkajianResepModel = new PengkajianResepModel();
    }

    public function index($noRawat)
    {
        $dokter =  $this->dokterModel->where('kd_dokter !=', '-')->findAll();
        $petugas =  $this->petugasModel->where('nip !=', '-')->findAll();

        $noRawat = str_replace('-', '/', $noRawat);
        $pasien = $this->regPeriksaModel
            ->select('
                reg_periksa.no_rawat, 
                reg_periksa.no_rkm_medis, 
                pasien.nm_pasien, 
                pasien.alamat, 
                pasien.no_tlp, 
                pasien.no_ktp, 
                pasien.jk, 
                pasien.tmp_lahir, 
                pasien.tgl_lahir
            ')
            ->join('pasien', 'pasien.no_rkm_medis = reg_periksa.no_rkm_medis', 'left')
            ->where('reg_periksa.no_rawat', $noRawat)
            ->first();
        $pengkajianResep = $this->pengkajianResepModel->where('noRawat', $noRawat)->first();

        $pengaturan = $this->pengaturan->where('id', 1)->first();
        $resepPulang = $this->resepPulangModel->getResepByNoRawat($noRawat);
        $pemberianObat = $this->detailPemberianObatModel->getPemberianObatbyNoRawat($noRawat);
        // dd($pasien);
        // Tambahkan (object) di depan variabel agar array berubah jadi object
        $data = (object) [
            'pasien'     => $pasien,      // Jangan pakai (object) di sini
            'dokter'     => $dokter,      // Jangan pakai (object) di sini
            'petugas'     => $petugas,      // Jangan pakai (object) di sini
            'resepPulang' => $resepPulang,
            'pemberianObat' => $pemberianObat,
            'pengkajianResep' => $pengkajianResep,
            'pengaturan' => $pengaturan
        ];

        return view('farmasi/pengkajianResep', ['data' => $data]);
    }

    public function simpan()
    {
        $data = [
            "noRawat"                => $this->request->getPost("noRawat"),
            "alergi"                 => $this->request->getPost("alergi"),
            "isiAlergi"              => $this->request->getPost("isiAlergi"),
            "dokter"                 => $this->request->getPost("dokter"),
            "dokterRanap"                 => $this->request->getPost("dokterRanap"),
            "farmasi"                => $this->request->getPost("farmasi"),
            "perawat"                => $this->request->getPost("perawat"),
            "pengkajiResep"          => $this->request->getPost("pengkajiResep"),
            "tepatIdentitas"         => $this->request->getPost("tepatIdentitas"),
            "tepatObat"              => $this->request->getPost("tepatObat"),
            "tepatDosis"             => $this->request->getPost("tepatDosis"),
            "tepatFrekuensi"         => $this->request->getPost("tepatFrekuensi"),
            "duplikasiTerapi"        => $this->request->getPost("duplikasiTerapi"),
            "interaksiObat"          => $this->request->getPost("interaksiObat"),
            "tepatCaraPemberianObat" => $this->request->getPost("tepatCaraPemberianObat"),
            "tepatWaktuPemberian"    => $this->request->getPost("tepatWaktuPemberian"),
            "ruangan"                => $this->request->getPost("ruangan"),
            "tindaklanjut"           => $this->request->getPost("tindaklanjut"),
            "namaPasien"             => $this->request->getPost("namaPasien"),
            "umurPasien"             => $this->request->getPost("umurPasien"),
            "jenisKelamin"           => $this->request->getPost("jenisKelamin"),
            "beratBadan"             => $this->request->getPost("beratBadan"),
            "namaDokter"             => $this->request->getPost("namaDokter"),
            "parafDokter"            => $this->request->getPost("parafDokter"),
            "tanggalResep"           => $this->request->getPost("tanggalResep"),
            "ruanganUnitAsalResep"   => $this->request->getPost("ruanganUnitAsalResep"),
        ];

        if ($this->request->getPost("tujuanSimpan") == 'tambah') {
            $this->pengkajianResepModel->save($data);
        } else {
            $noRawat = $this->request->getPost("noRawat");
            unset($data['noRawat']);

            $this->catatLog('ubah', 'pengkajian_resep', $noRawat, $this->pengkajianResepModel->where('noRawat', $noRawat)->first(), $data);

            $this->pengkajianResepModel->where('noRawat', $noRawat)->set($data)->update();
        }

        return $this->response->setJSON([
            'status'  => 'success',
            'message' => 'Data berhasil disimpan'
        ]);
    }

    public function ubahWaktu()
    {
        $noRawat = $this->request->getPost("noRawat");
        $noRawat = str_replace('-', '/', $noRawat);
        $waktu   = $this->request->getPost("waktu");

        $data = [
            "tglinput" => str_replace('T', ' ', $waktu) . ':00'
        ];

        $this->pengkajianResepModel->where('noRawat', $noRawat)->set($data)->update();
        echo json_encode('');
    }


    public function cetak($noRawat)
    {
        $noRawat = str_replace('-', '/', $noRawat);
        $pasien = $this->regPeriksaModel
            ->select('
                reg_periksa.no_rawat, 
                reg_periksa.no_rkm_medis, 
                pasien.nm_pasien, 
                pasien.alamat, 
                pasien.no_tlp, 
                pasien.no_ktp, 
                pasien.jk, 
                pasien.tmp_lahir, 
                pasien.tgl_lahir
            ')
            ->join('pasien', 'pasien.no_rkm_medis = reg_periksa.no_rkm_medis', 'left')
            ->where('reg_periksa.no_rawat', $noRawat)
            ->first();

        $pengkajianResep = $this->pengkajianResepModel->where('noRawat', $noRawat)->first();
        if ($pengkajianResep) {
            $pengkajianResep["tglTtd"] = $this->tanggalCetak($pengkajianResep["tglinput"]);
        }


        $resepPulang = $this->resepPulangModel->getResepByNoRawat($noRawat);
        $pemberianObat = $this->detailPemberianObatModel->getPemberianObatbyNoRawat($noRawat);

        $pengaturan = $this->pengaturan->where('id', 1)->first();

        // Tambahkan (object) di depan variabel agar array berubah jadi object
        $data = (object) [
            'pasien'     => $pasien,      // Jangan pakai (object) di sini
            'pengkajianResep' => $pengkajianResep,
            'pemberianObat' => $pemberianObat,
            'resepPulang' => $resepPulang,
            'pengaturan' => $pengaturan
        ];
        echo view("cetak/pengkajianResep", ["data" => $data]);

        // Load the view file and get its HTML content

    }

    public function hapus()
    {
        $noRawat = $this->request->getPost("noRawat");
        $noRawat = str_replace('-', '/', $noRawat);
        $this->catatLog('hapus', 'pengkajian_resep', $noRawat, $this->pengkajianResepModel->where('noRawat', $noRawat)->first());

        $this->pengkajianResepModel->where("noRawat", $noRawat)->delete();
        echo json_encode("");
    }
}
