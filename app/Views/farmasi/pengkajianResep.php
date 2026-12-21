<?php

/** @var object $data */
?>

<?php $this->extend('template') ?>

<?php $this->section('content') ?>

<div class="container-fluid px-4">
    <div class="card mb-4">
        <div class="card-header">
            <a class="btn btn-estetik btn-simpan" href="<?= base_url(" rm/" . str_replace('/', '-', $data->pasien["no_rawat"])) ?>">Kembali</a>
            <a class="btn btn-estetik btn-lihat" href="<?= base_url(" rm/" . str_replace('/', '-', $data->pasien["no_rawat"])) ?>#modalTambahForm">Daftar Form</a>
            <a class="btn btn-estetik btn-simpan" href="<?= base_url(" jenis/farmasi/" . str_replace('/', '-', $data->pasien["no_rawat"])) ?>">Farmasi</a>
        </div>
        <div class="card-body" style="overflow-y: auto;">
            <div class="text-center">
                <h5 class="text-uppercase">PENGKAJIAN RESEP</h5>
                Untuk pasien : <b><?= $data->pasien["nm_pasien"] ?></b> (<?= $data->pasien["no_rkm_medis"] ?>). NIK: <?= $data->pasien["no_ktp"] ?><br>
                No Rawat : <b><?= $data->pasien["no_rawat"] ?></b>. Lahir : <?= $data->pasien["tgl_lahir"] ?> <br>
                Alamat : <?= $data->pasien["alamat"] ?>
                <hr>
            </div>

            <?php if ($data->pengkajianResep) : ?>
                <div class="row">
                    <div class="col-6">
                        <div class="alert alert-info">
                            <div class="row">
                                <div class="col-12 text-center">Data Pasien :</div>
                                <hr>
                            </div>
                            <table class="table table-info table-borderless">
                                <tr>
                                    <td>Alergi Obat</td>
                                    <td>: <?= $data->pengkajianResep["alergi"] ?></td>
                                </tr>
                                <tr>
                                    <td>Alergi Obat</td>
                                    <td>: <?= $data->pengkajianResep["isiAlergi"] ?></td>
                                </tr>
                                <tr>
                                    <td>Ruangan</td>
                                    <td>: <?= $data->pengkajianResep["ruangan"]  ?></td>
                                </tr>
                                <tr>
                                    <td>Tindak Lanjut</td>
                                    <td>: <?= $data->pengkajianResep["tindaklanjut"] ?></td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <div class="col-6">
                        <div class="alert alert-info">
                            <div class="row">
                                <div class="col-12 text-center">Petugas :</div>
                                <hr>
                            </div>
                            <table class="table table-info table-borderless">
                                <tr>
                                    <td>Farmasi</td>
                                    <td>: <?= $data->pengkajianResep["farmasi"] ?></td>
                                </tr>
                                <tr>
                                    <td>Dokter</td>
                                    <td>: <?= $data->pengkajianResep["dokter"] ?></td>
                                </tr>
                                <tr>
                                    <td>Perawat</td>
                                    <td>: <?= $data->pengkajianResep["perawat"] ?></td>
                                </tr>
                                <tr>
                                    <td>Pengkaji Resep</td>
                                    <td>: <?= $data->pengkajianResep["pengkajiResep"] ?></td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <br><br>
                    <div class="text-center">
                        <a class="btn btn-estetik btn-cetak" href="<?= base_url('/farmasi/pengkajianResep/cetak/' . str_replace('/', '-', $data->pasien['no_rawat'])) ?>" target="_blank">
                            <i class="fas fa-print me-1"></i> Cetak
                        </a>
                        <button class="btn btn-estetik btn-lihat" data-bs-toggle="modal" data-bs-target="#modalEdit">
                            <i class="fa fa-edit me-1"></i> Edit
                        </button>
                        <button class="btn btn-estetik btn-hapus" onclick="tryHapus()">
                            <i class="fas fa-trash-alt me-1"></i> Hapus
                        </button>
                        <?php if ($data->pengaturan["waktu"]): ?>
                            <button class="btn btn-estetik btn-batal" data-bs-toggle="modal" data-bs-target="#modalWaktu">
                                <i class="fa fa-clock-o me-1"></i> Waktu
                            </button>
                        <?php endif; ?>
                    </div>
                </div>

            <?php else : ?>
                <h6 class="text-center">Form isian :</h6>
                <?= $this->include("farmasi/partials/formPengkajianResep.php") ?>

                <div class="text-center">
                    <div class="bg-info" id="pesanError"> </div>
                    <br>
                    <a class="btn btn-estetik btn-hapus" href="<?= base_url(" rm/" . str_replace('/', '-', $data->pasien["no_rawat"])) ?>"><i class="fas fa-cancel me-1"></i> Batal</a>
                    <button class="btn btn-estetik btn-simpan" onclick="simpan('tambah')">
                        <i class="fas fa-save me-1"></i> Simpan
                    </button>
                </div>
            <?php endif; ?>

            <hr>
            <div class="row">
                <div class="col-md-12 text-center">
                    <h6>Data obat :</h6>
                </div>
            </div>
            <div class="row mt-4">
                <div class="col-sm-6">
                    <div class="alert alert-info" role="alert">

                        <div class="col-12 text-center">Resep Obat Rawat Inap :</div>
                        <hr>
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Nama obat</th>
                                    <th>Jumlah</th>
                                    <th>Aturan pakai</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php for ($i = 0; $i < count($data->pemberianObat); $i++) :
                                    $kodeBrng = $data->pemberianObat[$i]['kode_brng'];
                                ?>
                                    <tr class="baris-obat">
                                        <td>
                                            <?= $i + 1 ?>
                                        </td>
                                        <td><?= $data->pemberianObat[$i]['nama_brng'] ?></td>
                                        <td><?= $data->pemberianObat[$i]['jml'] ?></td>
                                        <td>-</td>
                                    </tr>
                                <?php endfor; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="col-sm-6">
                    <div class="alert alert-info" role="alert">
                        <div class="col-12 text-center">Resep Obat Pulang :</div>
                        <hr>
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Nama obat</th>
                                    <th>Jumlah</th>
                                    <th>Aturan pakai</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php for ($i = 0; $i < count($data->resepPulang); $i++) :
                                    $kodeBrng = $data->resepPulang[$i]['kode_brng'];
                                ?>
                                    <tr class="baris-obat">
                                        <td>
                                            <?= $i + 1 ?>
                                        </td>
                                        <td><?= $data->resepPulang[$i]['nama_brng'] ?></td>
                                        <td><?= $data->resepPulang[$i]['jml_barang'] ?></td>
                                        <td><?= $data->resepPulang[$i]['dosis'] ?></td>
                                    </tr>
                                <?php endfor; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Modal edit-->
<div class="modal fade modal-xl  modal-dialog-scrollable" id="modalEdit" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Edit data Wali pasien atas nama : <b id="namaPasienJudulEdit"></b></h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <?php
                if ($data->pengkajianResep) : ?>
                    <?= $this->include("farmasi/partials/formPengkajianResep.php") ?>
                <?php endif; ?>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-estetik btn-batal" data-bs-dismiss="modal"><i class="fas fa-ban me-1"></i> Batal</button>
                <button class="btn btn-estetik btn-simpan" onclick="simpan(<?= $data->pengkajianResep['id'] ?? '' ?>)">
                    <i class="fa fa-floppy-o me-1"></i> Simpan
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal hapus-->
<div class="modal fade" id="modalHapus" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Hapus Data ?</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Apakah anda yakin ingin menghapus Form pasien atas nama <b id="namaPasienHapus"></b> dengan no Rawat : <b id="noRawatHapus"></b> ? <br>
                <div class="alert alert-warning p-1 mt-2"> <i class="fa-solid fa-triangle-exclamation"></i> Peringatan ! Data tidak dapat dikembalikan.</div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-estetik btn-batal" data-bs-dismiss="modal"><i class="fas fa-ban me-1"></i> Batal</button>
                <button class="btn btn-estetik btn-hapus" onclick="hapus()">
                    <i class="fas fa-trash-alt me-1"></i> Hapus
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal waktu -->
<div class="modal fade" id="modalWaktu" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Sesuaikan tanggal dan jam.</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Untuk pasien : <b><?= $data->pasien["nm_pasien"] ?></b>. <br> No Rawat : <b><?= $data->pasien["no_rawat"] ?></b>. <br><br>
                <input type="datetime-local" class="form-control" id="waktu" value="<?= !empty($data->pengkajianResep) ? date('Y-m-d\TH:i', strtotime($data->pengkajianResep["tglinput"])) : '' ?>">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-estetik btn-batal" data-bs-dismiss="modal"><i class="fas fa-ban me-1"></i> Batal</button>
                <button class="btn btn-estetik btn-simpan" onclick="ubahWaktu()">
                    <i class="fa fa-floppy-o me-1"></i> Simpan
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    function simpan(tujuanSimpan) {
        var noRawat = "<?= $data->pasien['no_rawat'] ?>";
        var dokter = ($("#dokter").val() || "").trim();
        var dokterRanap = ($("#dokterRanap").val() || "").trim();
        var farmasi = ($("#farmasi").val() || "").trim();
        var perawat = ($("#perawat").val() || "").trim();
        var pengkajiResep = ($("#pengkajiResep").val() || "").trim();

        // Kumpulkan seluruh data ke dalam objek sesuai field pada #formPengkajianResep
        var data = {
            tujuanSimpan: tujuanSimpan,
            noRawat: noRawat,
            alergi: $("input[name='alergi']:checked").val() || "",
            isiAlergi: $("#isiAlergi").val().trim(),
            dokter: dokter,
            dokterRanap: dokterRanap,
            farmasi: farmasi,
            perawat: perawat,
            pengkajiResep: pengkajiResep,
            tepatIdentitas: $("input[name='tepatIdentitas']:checked").val() || "",
            tepatObat: $("input[name='tepatObat']:checked").val() || "",
            tepatDosis: $("input[name='tepatDosis']:checked").val() || "",
            tepatFrekuensi: $("input[name='tepatFrekuensi']:checked").val() || "",
            duplikasiTerapi: $("input[name='duplikasiTerapi']:checked").val() || "",
            interaksiObat: $("input[name='interaksiObat']:checked").val() || "",
            tepatCaraPemberianObat: $("input[name='tepatCaraPemberianObat']:checked").val() || "",
            tepatWaktuPemberian: $("input[name='tepatWaktuPemberian']:checked").val() || "",
            ruangan: $("#ruangan").val().trim(),
            tindaklanjut: $("#tindaklanjut").val().trim(),
            namaPasien: $("input[name='namaPasien']:checked").val() || "",
            umurPasien: $("input[name='umurPasien']:checked").val() || "",
            jenisKelamin: $("input[name='jenisKelamin']:checked").val() || "",
            beratBadan: $("input[name='beratBadan']:checked").val() || "",
            namaDokter: $("input[name='namaDokter']:checked").val() || "",
            parafDokter: $("input[name='parafDokter']:checked").val() || "",
            tanggalResep: $("input[name='tanggalResep']:checked").val() || "",
            ruanganUnitAsalResep: $("input[name='ruanganUnitAsalResep']:checked").val() || ""
        };

        console.log(data);

        // ===========================================================================

        $("#pesanError").html("");

        // Validasi field wajib: dokter, farmasi, perawat, dan pengkaji resep
        if (dokter === "") {
            $("#dokter").focus();
            $("#pesanError").html("Dokter wajib dipilih");
        } else if (farmasi === "") {
            $("#farmasi").focus();
            $("#pesanError").html("Farmasi wajib dipilih");
        } else if (perawat === "") {
            $("#perawat").focus();
            $("#pesanError").html("Perawat wajib dipilih");
        } else if (pengkajiResep === "") {
            $("#pengkajiResep").focus();
            $("#pesanError").html("Pengkaji Resep wajib dipilih");
        } else {
            $.ajax({
                url: '<?= base_url("farmasi/pengkajianResep/simpan") ?>',
                method: 'POST',
                data: data,
                dataType: 'json',
                success: function(response) {
                    location.reload();
                },
                error: function(xhr, status, error) {
                    console.error(xhr.responseText);
                    alert("Terjadi kesalahan: " + error);
                }
            });
        }
    }

    <?php if ($data->pengkajianResep) : ?>

        function tryHapus() {
            $("#modalHapus").modal("show");
            $("#namaPasienHapus").html("<?= $data->pasien["nm_pasien"] ?>")
            $("#noRawatHapus").html("<?= $data->pasien["no_rawat"] ?>")
        }

        function hapus() {
            var noRawat = "<?= $data->pengkajianResep['noRawat'] ?? '' ?>";

            $.ajax({
                url: '<?= base_url("farmasi/pengkajianResep/hapus") ?>',
                method: 'post',
                data: "noRawat=" + noRawat,
                dataType: 'json',
                success: function(data) {
                    location.href = "<?= base_url('jenis/farmasi/' . str_replace('/', '-', $data->pasien['no_rawat'])) ?>";
                }
            });
        }

        function ubahWaktu() {
            waktu = $("#waktu").val();
            noRawat = "<?= $data->pengkajianResep['noRawat'] ?? '' ?>";

            $.ajax({
                url: '<?= base_url() ?>farmasi/pengkajianResep/ubahWaktu',
                method: 'post',
                data: {
                    "<?= csrf_token() ?>": "<?= csrf_hash() ?>",
                    "noRawat": noRawat,
                    "waktu": waktu
                },
                dataType: 'json',
                success: function(data) {
                    $("#modalWaktu").modal("hide");
                }
            });
        }

        $(document).ready(function() {
            if (window.location.hash === '#modalHapus') {
                tryHapus();
            }
        });

    <?php endif; ?>
</script>
<?php $this->endSection() ?>