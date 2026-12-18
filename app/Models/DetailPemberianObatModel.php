<?php

namespace App\Models;

use CodeIgniter\Model;

class DetailPemberianObatModel extends Model
{
    protected $DBGroup    = 'sik';
    protected $table      = 'detail_pemberian_obat';
    protected $primaryKey = 'no_rawat';
    protected $allowedFields = [];

    /**
     * Mengambil data detail_pemberian_obat + nama_brng dari databarang
     */
    public function getPemberianObatbyNoRawat($noRawat)
    {
        return $this->select('detail_pemberian_obat.*, databarang.nama_brng')
            ->join('databarang', 'databarang.kode_brng = detail_pemberian_obat.kode_brng', 'left')
            ->where('detail_pemberian_obat.no_rawat', $noRawat)
            ->findAll();
    }
}
