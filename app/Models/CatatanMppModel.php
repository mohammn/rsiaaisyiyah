<?php

namespace App\Models;

use CodeIgniter\Model;

class CatatanMppModel extends Model
{
    protected $DBGroup       = 'sik';
    protected $table         = 'mpp_evaluasi_catatan';
    protected $primaryKey    = 'no_rawat';
    protected $returnType    = 'array';
    protected $allowedFields = [];

    /**
     * Ambil daftar catatan evaluasi MPP beserta data pegawai berdasarkan no_rawat
     */
    public function getCatatanWithPegawai(string $noRawat): array
    {
        return $this->select('mpp_evaluasi_catatan.*, pegawai.nama AS nama_pegawai, pegawai.jbtn')
            ->join('pegawai', 'pegawai.nik = mpp_evaluasi_catatan.nip', 'left')
            ->where('mpp_evaluasi_catatan.no_rawat', $noRawat)
            ->orderBy('mpp_evaluasi_catatan.tgl_implementasi', 'DESC')
            ->findAll();
    }

    /**
     * Ambil satu baris spesifik berdasarkan composite key (no_rawat + tgl_implementasi)
     */
    public function getDetailWithPegawai(string $noRawat, string $tglImplementasi): ?array
    {
        return $this->select('mpp_evaluasi_catatan.*, pegawai.nama AS nama_pegawai, pegawai.jbtn')
            ->join('pegawai', 'pegawai.nik = mpp_evaluasi_catatan.nip', 'left')
            ->where('mpp_evaluasi_catatan.no_rawat', $noRawat)
            ->where('mpp_evaluasi_catatan.tgl_implementasi', $tglImplementasi)
            ->first();
    }
}
