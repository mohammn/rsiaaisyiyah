<?php

namespace App\Models;

use CodeIgniter\Model;

class PengkajianResepModel extends Model
{
    protected $table         = 'pengkajian_resep';
    protected $primaryKey    = 'id';

    // Daftarkan semua field yang boleh diisi
    protected $allowedFields = [
        'noRawat',
        'alergi',
        'isiAlergi',
        'dokter',
        'dokterRanap',
        'farmasi',
        'perawat',
        'pengkajiResep',
        'tepatIdentitas',
        'tepatObat',
        'tepatDosis',
        'tepatFrekuensi',
        'duplikasiTerapi',
        'interaksiObat',
        'tepatCaraPemberianObat',
        'tepatWaktuPemberian',
        'ruangan',
        'tindaklanjut',
        'namaPasien',
        'umurPasien',
        'jenisKelamin',
        'beratBadan',
        'namaDokter',
        'parafDokter',
        'tanggalResep',
        'ruanganUnitAsalResep',
        'tglinput',
    ];
}
