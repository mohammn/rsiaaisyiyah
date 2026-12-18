<?php

/** @var object $data */
?>

<?php $this->extend('template') ?>

<?php $this->section('content') ?>


<div class="container-fluid px-4">
    <h4 class="mt-2 text-center">Rekam Medis Pasien</h4>

    <?= view('jenis/menu', ['data' => $data]) ?>

    <div class="card mb-4">
        <!-- Card Header: Navigasi Kiri & Toolbar Aksi Kanan -->
        <div class="card-header bg-white border-0 pt-2 pb-2 position-relative d-flex align-items-center justify-content-center">
            <!-- Banner Info Pasien (Presisi di Tengah) -->
            <div class="alert alert-primary d-inline-flex align-items-center mb-0 py-2 px-3 border-0 bg-primary-subtle text-primary-emphasis rounded-pill shadow-xs">
                <i class="fas fa-id-badge me-2 fs-6"></i>
                <span class="small">
                    Menampilkan Rekam medis pasien:
                    <strong class="bg-vibrant-blue text-white px-2 py-1 rounded-pill ms-1">
                        <?= $data->pasien["nm_pasien"] ?> . (<?= $data->pasien["no_rawat"] ?>)
                    </strong>
                </span>
            </div>

        </div>

        <!-- Card Body: Highlight Pasien & Data Tabel -->
        <div class="card-body" style="overflow-y: auto; max-height: calc(100vh - 300px);">

            <!-- Tabel Data Anda Berada di Bawah Ini -->

            <table class="table table-striped table-responsive-lg" id="tabelRm">
                <thead>
                    <tr>
                        <th>Nama Form</th>
                        <th>Status</th>
                        <th>TTD</th>
                        <th>Tindakan</th>
                    </tr>
                </thead>
                <tbody id="tabelDataRm">
                    <?php if ($data->rm4PermintaanMasuk) : ?>
                        <tr>
                            <td>Surat Permintaan Masuk Rumah Sakit</td>
                            <td>
                                <span class="badge-estetik <?= $data->status["rm4PermintaanMasuk"][0] === 'Lengkap' ? 'bg-vibrant-teal' : 'bg-vibrant-red' ?>"
                                    title="<?= htmlspecialchars(implode(', ', $data->status["rm4PermintaanMasuk"][1])) ?>">
                                    <?= $data->status["rm4PermintaanMasuk"][0] ?>
                                </span>
                            </td>
                            <td><?= (!empty($data->rm4PermintaanMasuk['ttdWali']) and !empty($data->rm4PermintaanMasuk['ttdDokter']) and !empty($data->rm4PermintaanMasuk['ttdPetugas'])) ? '<span class="badge-estetik bg-vibrant-teal">Sudah</span>' : '<span class="badge-estetik bg-vibrant-red">Belum</span>' ?></td>
                            <td>
                                <a href="<?= base_url(" rm/rm4PermintaanMasuk/" . str_replace('/', '-', $data->pasien["no_rawat"])) ?>" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-purple"><i class="fas fa-search"></i> Lihat</a>
                                <?= (!empty($data->rm4PermintaanMasuk['ttdWali']) and !empty($data->rm4PermintaanMasuk['ttdDokter']) and !empty($data->rm4PermintaanMasuk['ttdPetugas'])) ? '<a href="' . base_url('/rm/rm4PermintaanMasuk/cetak/' . str_replace('/', '-', $data->pasien['no_rawat'])) . '" target="_blank" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-teal"><i class="fas fa-print"></i> Cetak</a>' : '<a href="' . base_url('/rm/rm4PermintaanMasuk/cetak/' . str_replace('/', '-', $data->pasien['no_rawat'])) . '" target="_blank" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-blue"><i class="fas fa-pen-nib"></i> TTD</a>' ?>
                                <a href="<?= base_url('/rm/rm4PermintaanMasuk/' . str_replace('/', '-', $data->pasien['no_rawat']))  ?>#modalHapus" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-red"><i class="fas fa-trash"></i> Hapus</a>
                            </td>
                        </tr>
                    <?php endif; ?>

                    <?php if ($data->rm11b1Checklist) : ?>
                        <tr>
                            <td>Checklist Keselamatan di Kamar Bedah</td>
                            <td>
                                <span class="badge-estetik <?= $data->status["rm11b1Checklist"][0] === 'Lengkap' ? 'bg-vibrant-teal' : 'bg-vibrant-red' ?>"
                                    title="<?= htmlspecialchars(implode(', ', $data->status["rm11b1Checklist"][1])) ?>">
                                    <?= $data->status["rm11b1Checklist"][0] ?>
                                </span>
                            </td>
                            <td><?= (!empty($data->rm11b1Checklist['perawatAnestesi']) && !empty($data->rm11b1Checklist['dokterAnestesi']) && !empty($data->rm11b1Checklist['sirkuler']) && !empty($data->rm11b1Checklist['instrumen']) && !empty($data->rm11b1Checklist['asisten']) && !empty($data->rm11b1Checklist['operator']) && !empty($data->rm11b1Checklist['drAnestesi'])) ? '<span class="badge-estetik bg-vibrant-teal">Sudah</span>' : '<span class="badge-estetik bg-vibrant-red">Belum</span>' ?></td>
                            <td>
                                <a href="<?= base_url(" rm/rm11b1Checklist/" . str_replace('/', '-', $data->pasien["no_rawat"])) ?>" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-purple"><i class="fas fa-search"></i> Lihat</a>
                                <?= (!empty($data->rm11b1Checklist['perawatAnestesi']) && !empty($data->rm11b1Checklist['dokterAnestesi']) && !empty($data->rm11b1Checklist['sirkuler']) && !empty($data->rm11b1Checklist['instrumen']) && !empty($data->rm11b1Checklist['asisten']) && !empty($data->rm11b1Checklist['operator']) && !empty($data->rm11b1Checklist['drAnestesi'])) ? ' <a href="' . base_url('/rm/rm11b1Checklist/cetak/' . str_replace('/', '-', $data->pasien['no_rawat'])) . '" target="_blank" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-teal"><i class="fas fa-print"></i> Cetak</a>' : ' <a href="' . base_url('/rm/rm11b1Checklist/cetak/' . str_replace('/', '-', $data->pasien['no_rawat'])) . '" target="_blank" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-blue"><i class="fas fa-pen-nib"></i> TTD</a>' ?>
                                <a href="<?= base_url('/rm/rm11b1Checklist/' . str_replace('/', '-', $data->pasien['no_rawat']))  ?>#modalHapus" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-red"><i class="fas fa-trash"></i> Hapus</a>
                            </td>
                        </tr>
                    <?php endif; ?>

                    <?php if ($data->rm11a1Bedah) : ?>
                        <tr>
                            <td>Penandaan Lokasi Operasi</td>
                            <td>
                                <span class="badge-estetik <?= $data->status["rm11a1Bedah"][0] === 'Lengkap' ? 'bg-vibrant-teal' : 'bg-vibrant-red' ?>"
                                    title="<?= htmlspecialchars(implode(', ', $data->status["rm11a1Bedah"][1])) ?>">
                                    <?= $data->status["rm11a1Bedah"][0] ?>
                                </span>
                            </td>
                            <td><?= !empty($data->rm11a1Bedah['ttdWali']) ? '<span class="badge-estetik bg-vibrant-teal">Sudah</span>' : '<span class="badge-estetik bg-vibrant-red">Belum</span>' ?></td>
                            <td>
                                <a href="<?= base_url(" rm/rm11a1Bedah/" . str_replace('/', '-', $data->pasien["no_rawat"])) ?>" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-purple"><i class="fas fa-search"></i> Lihat</a>
                                <?= !empty($data->rm11a1Bedah['ttdWali']) ? '<a href="' . base_url('/rm/rm11a1Bedah/cetak/' . str_replace('/', '-', $data->pasien['no_rawat'])) . '" target="_blank" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-teal"><i class="fas fa-print"></i> Cetak</a>' : '<a href="' . base_url('/rm/rm11a1Bedah/cetak/' . str_replace('/', '-', $data->pasien['no_rawat'])) . '" target="_blank" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-blue"><i class="fas fa-pen-nib"></i> TTD</a>' ?>
                                <a href="<?= base_url('/rm/rm11a1Bedah/' . str_replace('/', '-', $data->pasien['no_rawat']))  ?>#modalHapus" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-red"><i class="fas fa-trash"></i> Hapus</a>
                            </td>
                        </tr>
                    <?php endif; ?>

                    <?php if ($data->rm11a2Timbang) : ?>
                        <tr>
                            <td>Timbang Terima Untuk Keselamatan Pembedahan</td>
                            <td>
                                <span class="badge-estetik <?= $data->status["rm11a2Timbang"][0] === 'Lengkap' ? 'bg-vibrant-teal' : 'bg-vibrant-red' ?>"
                                    title="<?= htmlspecialchars(implode(', ', $data->status["rm11a2Timbang"][1])) ?>">
                                    <?= $data->status["rm11a2Timbang"][0] ?>
                                </span>
                            </td>
                            <td><?= !empty($data->rm11a2Timbang['pengantar']) && !empty($data->rm11a2Timbang['penerima']) && !empty($data->rm11a2Timbang['pengantar2']) && !empty($data->rm11a2Timbang['penerima2']) ? '<span class="badge-estetik bg-vibrant-teal">Sudah</span>' : '<span class="badge-estetik bg-vibrant-red">Belum</span>' ?></td>
                            <td>
                                <a href="<?= base_url(" rm/rm11a2Timbang/" . str_replace('/', '-', $data->pasien["no_rawat"])) ?>" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-purple"><i class="fas fa-search"></i> Lihat</a>
                                <?= !empty($data->rm11a2Timbang['pengantar']) && !empty($data->rm11a2Timbang['penerima']) && !empty($data->rm11a2Timbang['pengantar2']) && !empty($data->rm11a2Timbang['penerima2']) ? '<a href="' . base_url('/rm/rm11a2Timbang/cetak/' . str_replace('/', '-', $data->pasien['no_rawat'])) . '" target="_blank" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-teal"><i class="fas fa-print"></i> Cetak</a>' : '<a href="' . base_url('/rm/rm11a2Timbang/cetak/' . str_replace('/', '-', $data->pasien['no_rawat'])) . '" target="_blank" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-blue"><i class="fas fa-pen-nib"></i> TTD</a>' ?>
                                <a href="<?= base_url('/rm/rm11a2Timbang/' . str_replace('/', '-', $data->pasien['no_rawat']))  ?>#modalHapus" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-red"><i class="fas fa-trash"></i> Hapus</a>
                            </td>
                        </tr>
                    <?php endif; ?>
                    <?php if ($data->skorPoudji): ?>
                        <?php for ($i = 0; $i < count($data->skorPoudji); $i++) :
                            $tglinput = new \DateTime($data->skorPoudji[$i]["tglinput"]);
                        ?>
                            <tr>
                                <td>Skor Poudji Rochjati (<?= $tglinput->format('d-m-Y'); ?>) </td>
                                <td>
                                    <span class="badge-estetik <?= $data->status["skorPoudji"][$i][0] === 'Lengkap' ? 'bg-vibrant-teal' : 'bg-vibrant-red' ?>"
                                        title="<?= htmlspecialchars(implode(', ', $data->status["skorPoudji"][$i][1])) ?>">
                                        <?= $data->status["skorPoudji"][$i][0] ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge-estetik bg-vibrant-teal">&nbsp; - &nbsp;</span>
                                </td>
                                <td>
                                    <a href="<?= base_url(" rm/skorPoudji/" . str_replace('/', '-', $data->pasien["no_rawat"])) . "/" . $data->skorPoudji[$i]["id"]  ?>" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-purple"><i class="fas fa-search"></i> Lihat</a>
                                    <a href="<?= base_url('/rm/skorPoudji/printskor/' .  $data->skorPoudji[$i]["id"]) ?>" target="_blank" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-teal"><i class="fas fa-print"></i> Cetak</a>
                                    <a href="<?= base_url('/rm/skorPoudji/' . str_replace('/', '-', $data->pasien["no_rawat"]) . "/" .  $data->skorPoudji[$i]["id"])  ?>#modalHapus" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-red"><i class="fas fa-trash"></i> Hapus</a>
                                </td>
                            </tr>
                        <?php endfor; ?>
                    <?php endif; ?>

                    <?php if ($data->persRajal) : ?>
                        <tr>
                            <td>Persetujuan Rawat Jalan</td>
                            <td>
                                <span class="badge-estetik <?= $data->status["persRajal"][0] === 'Lengkap' ? 'bg-vibrant-teal' : 'bg-vibrant-red' ?>"
                                    title="<?= htmlspecialchars(implode(', ', $data->status["persRajal"][1])) ?>">
                                    <?= $data->status["persRajal"][0] ?>
                                </span>
                            </td>
                            <td><?= !empty($data->persRajal['ttdWali'] and $data->persRajal['ttdSaksi']) ? '<span class="badge-estetik bg-vibrant-teal">Sudah</span>' : '<span class="badge-estetik bg-vibrant-red">Belum</span>' ?></td>
                            <td>
                                <a href="<?= base_url(" rm/persetujuanRajal/" . str_replace('/', '-', $data->pasien["no_rawat"])) ?>" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-purple"><i class="fas fa-search"></i> Lihat</a>
                                <?= !empty($data->persRajal['ttdWali'] and $data->persRajal['ttdSaksi']) ? '<a href="' . base_url('/rm/persetujuanRajal/cetak/' . str_replace('/', '-', $data->pasien['no_rawat'])) . '" target="_blank" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-teal"><i class="fas fa-print"></i> Cetak</a>' : '<a href="' . base_url('/rm/persetujuanRajal/cetak/' . str_replace('/', '-', $data->pasien['no_rawat'])) . '" target="_blank" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-blue"><i class="fas fa-pen-nib"></i> TTD</a>' ?>
                                <a href="<?= base_url('/rm/persetujuanRajal/' . str_replace('/', '-', $data->pasien['no_rawat']))  ?>#modalHapus" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-red"><i class="fas fa-trash"></i> Hapus</a>
                            </td>
                        </tr>
                    <?php endif; ?>

                    <?php if ($data->dpjp) : ?>
                        <tr>
                            <td>Formulir Pemilihan DPJP</td>
                            <td>
                                <span class="badge-estetik <?= $data->status["dpjp"][0] === 'Lengkap' ? 'bg-vibrant-teal' : 'bg-vibrant-red' ?>"
                                    title="<?= htmlspecialchars(implode(', ', $data->status["dpjp"][1])) ?>">
                                    <?= $data->status["dpjp"][0] ?>
                                </span>
                            </td>
                            <td><?= !empty($data->dpjp['ttdWali']) ? '<span class="badge-estetik bg-vibrant-teal">Sudah</span>' : '<span class="badge-estetik bg-vibrant-red">Belum</span>' ?></td>
                            <td>
                                <a href="<?= base_url(" rm/dpjp/" . str_replace('/', '-', $data->pasien["no_rawat"])) ?>" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-purple"><i class="fas fa-search"></i> Lihat</a>
                                <?= !empty($data->dpjp['ttdWali']) ? '<a href="' . base_url('/rm/dpjp/cetak/' . str_replace('/', '-', $data->pasien['no_rawat'])) . '" target="_blank" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-teal"><i class="fas fa-print"></i> Cetak</a>' : '<a href="' . base_url('/rm/dpjp/cetak/' . str_replace('/', '-', $data->pasien['no_rawat'])) . '" target="_blank" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-blue"><i class="fas fa-pen-nib"></i> TTD</a>' ?>
                                <a href="<?= base_url('/rm/dpjp/' . str_replace('/', '-', $data->pasien['no_rawat']))  ?>#modalHapus" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-red"><i class="fas fa-trash"></i> Hapus</a>
                            </td>
                        </tr>
                    <?php endif; ?>

                    <?php if ($data->rekonsiliasiObat) : ?>
                        <tr>
                            <td>Rekonsiliasi Obat</td>
                            <td>
                                <span class="badge-estetik <?= $data->status["rekonsiliasiObat"] === 'Lengkap' ? 'bg-vibrant-teal' : 'bg-vibrant-red' ?> "><?= $data->status["rekonsiliasiObat"] ?></span>
                            </td>
                            <td><?= $data->status['rekonsiliasiObat'] === 'Lengkap' ? '<span class="badge-estetik bg-vibrant-teal">Sudah</span>' : '<span class="badge-estetik bg-vibrant-red">Belum</span>' ?></td>
                            <td>
                                <a href="<?= base_url(" rm/rekonsiliasiObat/" . str_replace('/', '-', $data->pasien["no_rawat"])) ?>" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-purple"><i class="fas fa-search"></i> Lihat</a>
                                <a href=" <?= base_url('/rm/rekonsiliasiObat/cetak/' . str_replace('/', '-', $data->pasien['no_rawat']))  ?>" target="_blank" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-teal"><i class="fas fa-print"></i> Cetak</a>
                                <a href="<?= base_url('/rm/rekonsiliasiObat/' . str_replace('/', '-', $data->pasien['no_rawat']))  ?>#modalHapus" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-red"><i class="fas fa-trash"></i> Hapus</a>
                            </td>
                        </tr>
                    <?php endif; ?>

                    <?php if ($data->icGeneral): ?>
                        <?php for ($i = 0; $i < count($data->icGeneral); $i++) : ?>
                            <tr>
                                <td>
                                    <i>Informed Consent</i> <?= ucwords(strtolower($data->icGeneral[$i]["judul"])) ?>
                                </td>
                                <td>
                                    <span class="badge-estetik <?= $data->status["icGeneral"][$i][0] === 'Lengkap' ? 'bg-vibrant-teal' : 'bg-vibrant-red' ?>"
                                        title="<?= htmlspecialchars(implode(', ', $data->status["icGeneral"][$i][1])) ?>">
                                        <?= $data->status["icGeneral"][$i][0] ?>
                                    </span>
                                </td>
                                <td><?= !empty($data->icGeneral[$i]['ttdWali'] && $data->icGeneral[$i]['ttdSaksi']) ? '<span class="badge-estetik bg-vibrant-teal">Sudah</span>' : '<span class="badge-estetik bg-vibrant-red">Belum</span>' ?></td>
                                <td>
                                    <a href="<?= base_url(" rm/icGeneral/" . str_replace('/', '-', $data->pasien["no_rawat"])) . "/" . $data->icGeneral[$i]["id"]  ?>" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-purple"><i class="fas fa-search"></i> Lihat</a>
                                    <?= !empty($data->icGeneral[$i]['ttdWali'] && $data->icGeneral[$i]['ttdSaksi']) ? '<a href="' . base_url('/rm/icGeneral/cetak/' . str_replace('/', '-', $data->pasien['no_rawat']) . "/" . $data->icGeneral[$i]["id"]) . '" target="_blank" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-teal"><i class="fas fa-print"></i> Cetak</a>' : '<a href="' . base_url('/rm/icGeneral/cetak/' . str_replace('/', '-', $data->pasien['no_rawat']) . "/" . $data->icGeneral[$i]["id"]) . '" target="_blank" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-blue"><i class="fas fa-pen-nib"></i> TTD</a>' ?>
                                    <a href="<?= base_url('/rm/icGeneral/' . str_replace('/', '-', $data->pasien["no_rawat"]) . "/" .  $data->icGeneral[$i]["id"])  ?>#modalHapus" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-red"><i class="fas fa-trash"></i> Hapus</a>
                                </td>
                            </tr>
                        <?php endfor; ?>
                    <?php endif; ?>

                    <?php if ($data->icDarah) : ?>
                        <tr>
                            <td><i>Informed Consent</i> Darah</td>
                            <td>
                                <span class="badge-estetik <?= $data->status["icDarah"][0] === 'Lengkap' ? 'bg-vibrant-teal' : 'bg-vibrant-red' ?>"
                                    title="<?= htmlspecialchars(implode(', ', $data->status["icDarah"][1])) ?>">
                                    <?= $data->status["icDarah"][0] ?>
                                </span>
                            </td>
                            <td><?= !empty($data->icDarah['ttdWali']) && !empty($data->icDarah['ttdSaksi']) ? '<span class="badge-estetik bg-vibrant-teal">Sudah</span>' : '<span class="badge-estetik bg-vibrant-red">Belum</span>' ?></td>
                            <td>
                                <a href="<?= base_url(" rm/icDarah/" . str_replace('/', '-', $data->pasien["no_rawat"])) ?>" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-purple"><i class="fas fa-search"></i> Lihat</a>
                                <?= !empty($data->icDarah['ttdWali'] && $data->icDarah['ttdSaksi']) ? '<a href="' . base_url('/rm/icDarah/cetak/' . str_replace('/', '-', $data->pasien['no_rawat'])) . '" target="_blank" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-teal"><i class="fas fa-print"></i> Cetak</a>' : '<a href="' . base_url('/rm/icDarah/cetak/' . str_replace('/', '-', $data->pasien['no_rawat'])) . '" target="_blank" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-blue"><i class="fas fa-pen-nib"></i> TTD</a>' ?>
                                <a href="<?= base_url('/rm/icDarah/' . str_replace('/', '-', $data->pasien['no_rawat']))  ?>#modalHapus" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-red"><i class="fas fa-trash"></i> Hapus</a>
                            </td>
                        </tr>
                    <?php endif; ?>

                    <?php if ($data->icSesar) : ?>
                        <tr>
                            <td><i>Informed Consent</i> Sesar</td>
                            <td>
                                <span class="badge-estetik <?= $data->status["icSesar"][0] === 'Lengkap' ? 'bg-vibrant-teal' : 'bg-vibrant-red' ?>"
                                    title="<?= htmlspecialchars(implode(', ', $data->status["icSesar"][1])) ?>">
                                    <?= $data->status["icSesar"][0] ?>
                                </span>
                            </td>
                            <td><?= !empty($data->icSesar['ttdWali']) && !empty($data->icSesar['ttdSaksi']) ? '<span class="badge-estetik bg-vibrant-teal">Sudah</span>' : '<span class="badge-estetik bg-vibrant-red">Belum</span>' ?></td>
                            <td>
                                <a href="<?= base_url(" rm/icSesar/" . str_replace('/', '-', $data->pasien["no_rawat"])) ?>" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-purple"><i class="fas fa-search"></i> Lihat</a>
                                <?= !empty($data->icSesar['ttdWali'] && $data->icSesar['ttdSaksi']) ? '<a href="' . base_url('/rm/icSesar/cetak/' . str_replace('/', '-', $data->pasien['no_rawat'])) . '" target="_blank" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-teal"><i class="fas fa-print"></i> Cetak</a>' : '<a href="' . base_url('/rm/icSesar/cetak/' . str_replace('/', '-', $data->pasien['no_rawat'])) . '" target="_blank" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-blue"><i class="fas fa-pen-nib"></i> TTD</a>' ?>
                                <a href="<?= base_url('/rm/icSesar/' . str_replace('/', '-', $data->pasien['no_rawat']))  ?>#modalHapus" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-red"><i class="fas fa-trash"></i> Hapus</a>
                            </td>
                        </tr>
                    <?php endif; ?>

                    <?php if ($data->icPembiusan) : ?>
                        <tr>
                            <td><i>Informed Consent</i> Pembiusan Umum/Sedasi</td>
                            <td>
                                <span class="badge-estetik <?= $data->status["icPembiusan"][0] === 'Lengkap' ? 'bg-vibrant-teal' : 'bg-vibrant-red' ?>"
                                    title="<?= htmlspecialchars(implode(', ', $data->status["icPembiusan"][1])) ?>">
                                    <?= $data->status["icPembiusan"][0] ?>
                                </span>
                            </td>
                            <td><?= !empty($data->icPembiusan['ttdWali']) && !empty($data->icPembiusan['ttdSaksi']) ? '<span class="badge-estetik bg-vibrant-teal">Sudah</span>' : '<span class="badge-estetik bg-vibrant-red">Belum</span>' ?></td>
                            <td>
                                <a href="<?= base_url(" rm/icPembiusan/" . str_replace('/', '-', $data->pasien["no_rawat"])) ?>" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-purple"><i class="fas fa-search"></i> Lihat</a>
                                <?= !empty($data->icPembiusan['ttdWali'] && $data->icPembiusan['ttdSaksi']) ? '<a href="' . base_url('/rm/icPembiusan/cetak/' . str_replace('/', '-', $data->pasien['no_rawat'])) . '" target="_blank" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-teal"><i class="fas fa-print"></i> Cetak</a>' : '<a href="' . base_url('/rm/icPembiusan/cetak/' . str_replace('/', '-', $data->pasien['no_rawat'])) . '" target="_blank" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-blue"><i class="fas fa-pen-nib"></i> TTD</a>' ?>
                                <a href="<?= base_url('/rm/icPembiusan/' . str_replace('/', '-', $data->pasien['no_rawat']))  ?>#modalHapus" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-red"><i class="fas fa-trash"></i> Hapus</a>
                            </td>
                        </tr>
                    <?php endif; ?>

                    <?php if ($data->icPembiusanLokal) : ?>
                        <tr>
                            <td><i>Informed Consent</i> Pembiusan Lokal</td>
                            <td>
                                <span class="badge-estetik <?= $data->status["icPembiusanLokal"][0] === 'Lengkap' ? 'bg-vibrant-teal' : 'bg-vibrant-red' ?>"
                                    title="<?= htmlspecialchars(implode(', ', $data->status["icPembiusanLokal"][1])) ?>">
                                    <?= $data->status["icPembiusanLokal"][0] ?>
                                </span>
                            </td>
                            <td><?= !empty($data->icPembiusanLokal['ttdWali']) && !empty($data->icPembiusanLokal['ttdSaksi']) ? '<span class="badge-estetik bg-vibrant-teal">Sudah</span>' : '<span class="badge-estetik bg-vibrant-red">Belum</span>' ?></td>
                            <td>
                                <a href="<?= base_url(" rm/icPembiusanLokal/" . str_replace('/', '-', $data->pasien["no_rawat"])) ?>" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-purple"><i class="fas fa-search"></i> Lihat</a>
                                <?= !empty($data->icPembiusanLokal['ttdWali'] && $data->icPembiusanLokal['ttdSaksi']) ? '<a href="' . base_url('/rm/icPembiusanLokal/cetak/' . str_replace('/', '-', $data->pasien['no_rawat'])) . '" target="_blank" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-teal"><i class="fas fa-print"></i> Cetak</a>' : '<a href="' . base_url('/rm/icPembiusanLokal/cetak/' . str_replace('/', '-', $data->pasien['no_rawat'])) . '" target="_blank" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-blue"><i class="fas fa-pen-nib"></i> TTD</a>' ?>
                                <a href="<?= base_url('/rm/icPembiusanLokal/' . str_replace('/', '-', $data->pasien['no_rawat']))  ?>#modalHapus" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-red"><i class="fas fa-trash"></i> Hapus</a>
                            </td>
                        </tr>
                    <?php endif; ?>

                    <?php if ($data->lembarEdukasi) : ?>
                        <tr>
                            <td>Lembar Edukasi Terintegrasi</td>
                            <td>
                                <span class="badge-estetik <?= $data->status["lembarEdukasi"][0] === 'Lengkap' ? 'bg-vibrant-teal' : 'bg-vibrant-red' ?>"
                                    title="<?= htmlspecialchars(implode(', ', $data->status["lembarEdukasi"][1])) ?>">
                                    <?= $data->status["lembarEdukasi"][0] ?>
                                </span>
                            </td>
                            <td><?= (!empty($data->lembarEdukasi['ttdWali']) && !empty($data->lembarEdukasi['ttd_1']) && !empty($data->lembarEdukasi['ttd_2']) && !empty($data->lembarEdukasi['ttd_3']) && !empty($data->lembarEdukasi['ttd_4']) && !empty($data->lembarEdukasi['ttd_5']) && !empty($data->lembarEdukasi['ttd_6']) && !empty($data->lembarEdukasi['ttd_7'])) ? '<span class="badge-estetik bg-vibrant-teal">Sudah</span>' : '<span class="badge-estetik bg-vibrant-red">Belum</span>' ?></td>
                            <td>
                                <a href="<?= base_url(" rm/lembarEdukasi/" . str_replace('/', '-', $data->pasien["no_rawat"])) ?>" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-purple"><i class="fas fa-search"></i> Lihat</a>
                                <?= (!empty($data->lembarEdukasi['ttdWali']) && !empty($data->lembarEdukasi['ttd_1']) && !empty($data->lembarEdukasi['ttd_2']) && !empty($data->lembarEdukasi['ttd_3']) && !empty($data->lembarEdukasi['ttd_4']) && !empty($data->lembarEdukasi['ttd_5']) && !empty($data->lembarEdukasi['ttd_6']) && !empty($data->lembarEdukasi['ttd_7'])) ? '<a href="' . base_url('/rm/lembarEdukasi/cetak/' . str_replace('/', '-', $data->pasien['no_rawat'])) . '" target="_blank" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-teal"><i class="fas fa-print"></i> Cetak</a>' : '<a href="' . base_url('/rm/lembarEdukasi/cetak/' . str_replace('/', '-', $data->pasien['no_rawat'])) . '" target="_blank" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-blue"><i class="fas fa-pen-nib"></i> TTD</a>' ?>
                                <a href="<?= base_url('/rm/lembarEdukasi/' . str_replace('/', '-', $data->pasien['no_rawat']))  ?>#modalHapus" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-red"><i class="fas fa-trash"></i> Hapus</a>
                            </td>
                        </tr>
                    <?php endif; ?>

                    <?php if ($data->persetujuanRanap) : ?>
                        <tr>
                            <td>Persetujuan Rawat Inap</td>
                            <td>
                                <span class="badge-estetik <?= $data->status["persetujuanRanap"][0] === 'Lengkap' ? 'bg-vibrant-teal' : 'bg-vibrant-red' ?>"
                                    title="<?= htmlspecialchars(implode(', ', $data->status["persetujuanRanap"][1])) ?>">
                                    <?= $data->status["persetujuanRanap"][0] ?>
                                </span>
                            </td>
                            <td><?= !empty($data->persetujuanRanap['ttdWali']) && !empty($data->persetujuanRanap['ttdSaksi']) ? '<span class="badge-estetik bg-vibrant-teal">Sudah</span>' : '<span class="badge-estetik bg-vibrant-red">Belum</span>' ?></td>
                            <td>
                                <a href="<?= base_url(" rm/persetujuanRanap/" . str_replace('/', '-', $data->pasien["no_rawat"])) ?>" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-purple"><i class="fas fa-search"></i> Lihat</a>
                                <?= !empty($data->persetujuanRanap['ttdWali'] && $data->persetujuanRanap['ttdSaksi']) ? '<a href="' . base_url('/rm/persetujuanRanap/cetak/' . str_replace('/', '-', $data->pasien['no_rawat'])) . '" target="_blank" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-teal"><i class="fas fa-print"></i> Cetak</a>' : '<a href="' . base_url('/rm/persetujuanRanap/cetak/' . str_replace('/', '-', $data->pasien['no_rawat'])) . '" target="_blank" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-blue"><i class="fas fa-pen-nib"></i> TTD</a>' ?>
                                <a href="<?= base_url('/rm/persetujuanRanap/' . str_replace('/', '-', $data->pasien['no_rawat']))  ?>#modalHapus" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-red"><i class="fas fa-trash"></i> Hapus</a>
                            </td>
                        </tr>
                    <?php endif; ?>

                    <?php if ($data->lukaOperasi) : ?>
                        <?php for ($i = 0; $i < count($data->lukaOperasi); $i++) :
                            $tglinput = new \DateTime($data->lukaOperasi[$i]["created_at"]) ?>
                            <tr>
                                <td>Surveilans Infeksi Luka Operasi (<?= $tglinput->format('d-m-Y'); ?>)</td>
                                <td>
                                    <span class="badge-estetik <?= $data->status["lukaOperasi"][$i][0] === 'Lengkap' ? 'bg-vibrant-teal' : 'bg-vibrant-red' ?>"
                                        title="<?= htmlspecialchars(implode(', ', $data->status["lukaOperasi"][$i][1])) ?>">
                                        <?= $data->status["lukaOperasi"][$i][0] ?>
                                    </span>
                                </td>
                                <td><?= !empty($data->lukaOperasi[$i]['petugasPreOperasi']) && !empty($data->lukaOperasi[$i]['petugasRuangOperasi']) ? '<span class="badge-estetik bg-vibrant-teal">Sudah</span>' : '<span class="badge-estetik bg-vibrant-red">Belum</span>' ?></td>
                                <td>
                                    <a href="<?= base_url(" rm/lukaOperasi/" . str_replace('/', '-', $data->pasien["no_rawat"])) . "/" . $data->lukaOperasi[$i]["id"] ?>" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-purple"><i class="fas fa-search"></i> Lihat</a>
                                    <?= !empty($data->lukaOperasi[$i]['petugasPreOperasi'] && $data->lukaOperasi[$i]['petugasRuangOperasi']) ? '<a href="' . base_url('/rm/lukaOperasi/cetak/' . str_replace('/', '-', $data->pasien['no_rawat'])) . "/" . $data->lukaOperasi[$i]["id"] . '" target="_blank" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-teal"><i class="fas fa-print"></i> Cetak</a>' : '<a href="' . base_url('/rm/lukaOperasi/cetak/' . str_replace('/', '-', $data->pasien['no_rawat'])) . "/" . $data->lukaOperasi[$i]["id"] . '" target="_blank" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-blue"><i class="fas fa-pen-nib"></i> TTD</a>' ?>
                                    <a href="<?= base_url('/rm/lukaOperasi/' . str_replace('/', '-', $data->pasien['no_rawat'])) . "/" . $data->lukaOperasi[$i]["id"]  ?>#modalHapus" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-red"><i class="fas fa-trash"></i> Hapus</a>
                                </td>
                            </tr>
                        <?php endfor; ?>
                    <?php endif; ?>

                    <?php if ($data->rm27cPlebitis) : ?>
                        <tr>
                            <td>Bundle Infeksi Luka Infus</td>
                            <td>
                                <span class="badge-estetik <?= $data->status["rm27cPlebitis"][0] === 'Lengkap' ? 'bg-vibrant-teal' : 'bg-vibrant-red' ?>"
                                    title="<?= htmlspecialchars(implode(', ', $data->status["rm27cPlebitis"][1])) ?>">
                                    <?= $data->status["rm27cPlebitis"][0] ?>
                                </span>
                            </td>
                            <td><?= (!empty($data->rm27cPlebitis['petugas1']) || !empty($data->rm27cPlebitis['petugas2']) || !empty($data->rm27cPlebitis['petugas3']) || !empty($data->rm27cPlebitis['petugas4']) || !empty($data->rm27cPlebitis['petugas5']) || !empty($data->rm27cPlebitis['petugas6']) || !empty($data->rm27cPlebitis['petugas7']) || !empty($data->rm27cPlebitis['petugas8']) || !empty($data->rm27cPlebitis['petugas9']) || !empty($data->rm27cPlebitis['petugas10'])) ? '<span class="badge-estetik bg-vibrant-teal">Sudah</span>' : '<span class="badge-estetik bg-vibrant-red">Belum</span>' ?></td>
                            <td>
                                <a href="<?= base_url(" rm/rm27cPlebitis/" . str_replace('/', '-', $data->pasien["no_rawat"])) ?>" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-purple"><i class="fas fa-search"></i> Lihat</a>
                                <?= (!empty($data->rm27cPlebitis['petugas1']) || !empty($data->rm27cPlebitis['petugas2']) || !empty($data->rm27cPlebitis['petugas3']) || !empty($data->rm27cPlebitis['petugas4']) || !empty($data->rm27cPlebitis['petugas5']) || !empty($data->rm27cPlebitis['petugas6']) || !empty($data->rm27cPlebitis['petugas7']) || !empty($data->rm27cPlebitis['petugas8']) || !empty($data->rm27cPlebitis['petugas9']) || !empty($data->rm27cPlebitis['petugas10'])) ? '<a href="' . base_url('/rm/rm27cPlebitis/cetak/' . str_replace('/', '-', $data->pasien['no_rawat'])) . '" target="_blank" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-teal"><i class="fas fa-print"></i> Cetak</a>' : '<a href="' . base_url('/rm/rm27cPlebitis/cetak/' . str_replace('/', '-', $data->pasien['no_rawat'])) . '" target="_blank" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-blue"><i class="fas fa-pen-nib"></i> TTD</a>' ?>
                                <a href="<?= base_url('/rm/rm27cPlebitis/' . str_replace('/', '-', $data->pasien['no_rawat']))  ?>#modalHapus" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-red"><i class="fas fa-trash"></i> Hapus</a>
                            </td>
                        </tr>
                    <?php endif; ?>

                    <?php if ($data->rm27bKateter) : ?>
                        <tr>
                            <td>Surveilans Pemakaian Kateter Urin</td>
                            <td>
                                <span class="badge-estetik <?= $data->status["rm27bKateter"][0] === 'Lengkap' ? 'bg-vibrant-teal' : 'bg-vibrant-red' ?>"
                                    title="<?= htmlspecialchars(implode(', ', $data->status["rm27bKateter"][1])) ?>">
                                    <?= $data->status["rm27bKateter"][0] ?>
                                </span>
                            </td>
                            <td><?= (!empty($data->rm27bKateter['petugas1']) || !empty($data->rm27bKateter['petugas2']) || !empty($data->rm27bKateter['petugas3']) || !empty($data->rm27bKateter['petugas4']) || !empty($data->rm27bKateter['petugas5']) || !empty($data->rm27bKateter['petugas6']) || !empty($data->rm27bKateter['petugas7']) || !empty($data->rm27bKateter['petugas8']) || !empty($data->rm27bKateter['petugas9']) || !empty($data->rm27bKateter['petugas10'])) ? '<span class="badge-estetik bg-vibrant-teal">Sudah</span>' : '<span class="badge-estetik bg-vibrant-red">Belum</span>' ?></td>
                            <td>
                                <a href="<?= base_url(" rm/rm27bKateter/" . str_replace('/', '-', $data->pasien["no_rawat"])) ?>" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-purple"><i class="fas fa-search"></i> Lihat</a>
                                <?= (!empty($data->rm27bKateter['petugas1']) || !empty($data->rm27bKateter['petugas2']) || !empty($data->rm27bKateter['petugas3']) || !empty($data->rm27bKateter['petugas4']) || !empty($data->rm27bKateter['petugas5']) || !empty($data->rm27bKateter['petugas6']) || !empty($data->rm27bKateter['petugas7']) || !empty($data->rm27bKateter['petugas8']) || !empty($data->rm27bKateter['petugas9']) || !empty($data->rm27bKateter['petugas10'])) ? '<a href="' . base_url('/rm/rm27bKateter/cetak/' . str_replace('/', '-', $data->pasien['no_rawat'])) . '" target="_blank" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-teal"><i class="fas fa-print"></i> Cetak</a>' : '<a href="' . base_url('/rm/rm27bKateter/cetak/' . str_replace('/', '-', $data->pasien['no_rawat'])) . '" target="_blank" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-blue"><i class="fas fa-pen-nib"></i> TTD</a>' ?>
                                <a href="<?= base_url('/rm/rm27bKateter/' . str_replace('/', '-', $data->pasien['no_rawat']))  ?>#modalHapus" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-red"><i class="fas fa-trash"></i> Hapus</a>
                            </td>
                        </tr>
                    <?php endif; ?>

                    <?php if ($data->rm0Sbar): ?>
                        <?php for ($i = 0; $i < count($data->rm0Sbar); $i++) : ?>
                            <tr>
                                <td>Catatan Komunikasi SBAR ( <?= $data->rm0Sbar[$i]["judul"] ?>) </td>
                                <td>
                                    <span class="badge-estetik <?= $data->status["rm0Sbar"][0][$i][0] === 'Lengkap' ? 'bg-vibrant-teal' : 'bg-vibrant-red' ?>"
                                        title="<?= htmlspecialchars(implode(', ', $data->status["rm0Sbar"][0][$i][1])) ?>">
                                        <?= $data->status["rm0Sbar"][0][$i][0] ?>
                                    </span>
                                </td>
                                <td><?= $data->status["rm0Sbar"][1][$i] === 'Sudah' ? '<span class="badge-estetik bg-vibrant-teal">Sudah</span>' : '<span class="badge-estetik bg-vibrant-red">Belum</span>' ?></td>
                                <td>
                                    <a href="<?= base_url(" rm/rm0Sbar/" . str_replace('/', '-', $data->pasien["no_rawat"])) . "/" . $data->rm0Sbar[$i]["id"]  ?>" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-purple"><i class="fas fa-search"></i> Lihat</a>
                                    <a href="<?= base_url('/rm/rm0Sbar/cetak/'  . str_replace('/', '-', $data->pasien['no_rawat']) . '/' .   $data->rm0Sbar[$i]["id"]) ?>" target="_blank" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-teal"><i class="fas fa-print"></i> Cetak</a>
                                    <a href="<?= base_url('/rm/rm0Sbar/' . str_replace('/', '-', $data->pasien["no_rawat"]) . "/" .  $data->rm0Sbar[$i]["id"])  ?>#modalHapusJudul" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-red"><i class="fas fa-trash"></i> Hapus</a>
                                </td>
                            </tr>
                        <?php endfor; ?>
                    <?php endif; ?>

                    <?php if ($data->rm20bUdds) : ?>
                        <tr>
                            <td>Serah Terima Pemberian Unit UDDS</td>
                            <td>
                                <span class="badge-estetik <?= $data->status["rm20bUdds"][0] === 'Lengkap' ? 'bg-vibrant-teal' : 'bg-vibrant-red' ?>"
                                    title="<?= htmlspecialchars(implode(', ', $data->status["rm20bUdds"][1])) ?>">
                                    <?= $data->status["rm20bUdds"][0] ?>
                                </span>
                            </td>
                            <td><?= (!empty($data->rm20bUdds['dokter']) || !empty($data->rm20bUdds['pemberiObat']) || !empty($data->rm20bUdds['pemberiObatOral']) || !empty($data->rm20bUdds['apoteker'])) ? '<span class="badge-estetik bg-vibrant-teal">Sudah</span>' : '<span class="badge-estetik bg-vibrant-red">Belum</span>' ?></td>
                            <td>
                                <a href="<?= base_url(" rm/rm20bUdds/" . str_replace('/', '-', $data->pasien["no_rawat"])) ?>" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-purple"><i class="fas fa-search"></i> Lihat</a>
                                <?= (!empty($data->rm20bUdds['dokter']) || !empty($data->rm20bUdds['pemberiObat']) || !empty($data->rm20bUdds['pemberiObatOral']) || !empty($data->rm20bUdds['apoteker'])) ? '<a href="' . base_url('/rm/rm20bUdds/cetak/' . str_replace('/', '-', $data->pasien['no_rawat'])) . '" target="_blank" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-teal"><i class="fas fa-print"></i> Cetak</a>' : '<a href="' . base_url('/rm/rm20bUdds/cetak/' . str_replace('/', '-', $data->pasien['no_rawat'])) . '" target="_blank" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-blue"><i class="fas fa-pen-nib"></i> TTD</a>' ?>
                                <a href="<?= base_url('/rm/rm20bUdds/' . str_replace('/', '-', $data->pasien['no_rawat']))  ?>#modalHapus" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-red"><i class="fas fa-trash"></i> Hapus</a>
                            </td>
                        </tr>
                    <?php endif; ?>

                    <?php if ($data->rm3TataTertib) : ?>
                        <tr>
                            <td>Tata Tertib Rawat Inap</td>
                            <td>
                                <span class="badge-estetik <?= $data->status["rm3TataTertib"][0] === 'Lengkap' ? 'bg-vibrant-teal' : 'bg-vibrant-red' ?>"
                                    title="<?= htmlspecialchars(implode(', ', $data->status["rm3TataTertib"][1])) ?>">
                                    <?= $data->status["rm3TataTertib"][0] ?>
                                </span>
                            </td>
                            <td><?= !empty($data->rm3TataTertib['ttdWali']) ? '<span class="badge-estetik bg-vibrant-teal">Sudah</span>' : '<span class="badge-estetik bg-vibrant-red">Belum</span>' ?></td>
                            <td>
                                <a href="<?= base_url(" rm/rm3TataTertib/" . str_replace('/', '-', $data->pasien["no_rawat"])) ?>" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-purple"><i class="fas fa-search"></i> Lihat</a>
                                <?= !empty($data->rm3TataTertib['ttdWali']) ? '<a href="' . base_url('/rm/rm3TataTertib/cetak/' . str_replace('/', '-', $data->pasien['no_rawat'])) . '" target="_blank" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-teal"><i class="fas fa-print"></i> Cetak</a>' : '<a href="' . base_url('/rm/rm3TataTertib/cetak/' . str_replace('/', '-', $data->pasien['no_rawat'])) . '" target="_blank" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-blue"><i class="fas fa-pen-nib"></i> TTD</a>' ?>
                                <a href="<?= base_url('/rm/rm3TataTertib/' . str_replace('/', '-', $data->pasien['no_rawat']))  ?>#modalHapus" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-red"><i class="fas fa-trash"></i> Hapus</a>
                            </td>
                        </tr>
                    <?php endif; ?>

                    <?php if ($data->rm26ePendapatLain) : ?>
                        <tr>
                            <td>Permohonan Pendapat Lain</td>
                            <td>
                                <span class="badge-estetik <?= $data->status["rm26ePendapatLain"][0] === 'Lengkap' ? 'bg-vibrant-teal' : 'bg-vibrant-red' ?>"
                                    title="<?= htmlspecialchars(implode(', ', $data->status["rm26ePendapatLain"][1])) ?>">
                                    <?= $data->status["rm26ePendapatLain"][0] ?>
                                </span>
                            </td>
                            <td><?= !empty($data->rm26ePendapatLain['ttdWali']) ? '<span class="badge-estetik bg-vibrant-teal">Sudah</span>' : '<span class="badge-estetik bg-vibrant-red">Belum</span>' ?></td>
                            <td>
                                <a href="<?= base_url(" rm/rm26ePendapatLain/" . str_replace('/', '-', $data->pasien["no_rawat"])) ?>" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-purple"><i class="fas fa-search"></i> Lihat</a>
                                <?= !empty($data->rm26ePendapatLain['ttdWali']) ? '<a href="' . base_url('/rm/rm26ePendapatLain/cetak/' . str_replace('/', '-', $data->pasien['no_rawat'])) . '" target="_blank" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-teal"><i class="fas fa-print"></i> Cetak</a>' : '<a href="' . base_url('/rm/rm26ePendapatLain/cetak/' . str_replace('/', '-', $data->pasien['no_rawat'])) . '" target="_blank" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-blue"><i class="fas fa-pen-nib"></i> TTD</a>' ?>
                                <a href="<?= base_url('/rm/rm26ePendapatLain/' . str_replace('/', '-', $data->pasien['no_rawat']))  ?>#modalHapus" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-red"><i class="fas fa-trash"></i> Hapus</a>
                            </td>
                        </tr>
                    <?php endif; ?>

                    <?php if ($data->rm26nIzinKeluar) : ?>
                        <tr>
                            <td>Izin Keluar Rumah Sakit Sementara</td>
                            <td>
                                <span class="badge-estetik <?= $data->status["rm26nIzinKeluar"][0] === 'Lengkap' ? 'bg-vibrant-teal' : 'bg-vibrant-red' ?>"
                                    title="<?= htmlspecialchars(implode(', ', $data->status["rm26nIzinKeluar"][1])) ?>">
                                    <?= $data->status["rm26nIzinKeluar"][0] ?>
                                </span>
                            </td>
                            <td><?= !empty($data->rm26nIzinKeluar['ttdWali']) ? '<span class="badge-estetik bg-vibrant-teal">Sudah</span>' : '<span class="badge-estetik bg-vibrant-red">Belum</span>' ?></td>
                            <td>
                                <a href="<?= base_url(" rm/rm26nIzinKeluar/" . str_replace('/', '-', $data->pasien["no_rawat"])) ?>" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-purple"><i class="fas fa-search"></i> Lihat</a>
                                <?= !empty($data->rm26nIzinKeluar['ttdWali']) ? '<a href="' . base_url('/rm/rm26nIzinKeluar/cetak/' . str_replace('/', '-', $data->pasien['no_rawat'])) . '" target="_blank" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-teal"><i class="fas fa-print"></i> Cetak</a>' : '<a href="' . base_url('/rm/rm26nIzinKeluar/cetak/' . str_replace('/', '-', $data->pasien['no_rawat'])) . '" target="_blank" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-blue"><i class="fas fa-pen-nib"></i> TTD</a>' ?>
                                <a href="<?= base_url('/rm/rm26nIzinKeluar/' . str_replace('/', '-', $data->pasien['no_rawat']))  ?>#modalHapus" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-red"><i class="fas fa-trash"></i> Hapus</a>
                            </td>
                        </tr>
                    <?php endif; ?>

                    <?php if ($data->rm26fKerohanian) : ?>
                        <tr>
                            <td>Permintaan Pelayanan Kerohanian</td>
                            <td>
                                <span class="badge-estetik <?= $data->status["rm26fKerohanian"][0] === 'Lengkap' ? 'bg-vibrant-teal' : 'bg-vibrant-red' ?>"
                                    title="<?= htmlspecialchars(implode(', ', $data->status["rm26fKerohanian"][1])) ?>">
                                    <?= $data->status["rm26fKerohanian"][0] ?>
                                </span>
                            </td>
                            <td><?= !empty($data->rm26fKerohanian['ttdWali']) ? '<span class="badge-estetik bg-vibrant-teal">Sudah</span>' : '<span class="badge-estetik bg-vibrant-red">Belum</span>' ?></td>
                            <td>
                                <a href="<?= base_url(" rm/rm26fKerohanian/" . str_replace('/', '-', $data->pasien["no_rawat"])) ?>" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-purple"><i class="fas fa-search"></i> Lihat</a>
                                <?= !empty($data->rm26fKerohanian['ttdWali']) ? '<a href="' . base_url('/rm/rm26fKerohanian/cetak/' . str_replace('/', '-', $data->pasien['no_rawat'])) . '" target="_blank" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-teal"><i class="fas fa-print"></i> Cetak</a>' : '<a href="' . base_url('/rm/rm26fKerohanian/cetak/' . str_replace('/', '-', $data->pasien['no_rawat'])) . '" target="_blank" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-blue"><i class="fas fa-pen-nib"></i> TTD</a>' ?>
                                <a href="<?= base_url('/rm/rm26fKerohanian/' . str_replace('/', '-', $data->pasien['no_rawat']))  ?>#modalHapus" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-red"><i class="fas fa-trash"></i> Hapus</a>
                            </td>
                        </tr>
                    <?php endif; ?>

                    <?php if ($data->rm26hKepercayaan) : ?>
                        <tr>
                            <td>Identifikasi Nilai-nilai dan Kepercayaan Pasien</td>
                            <td>
                                <span class="badge-estetik <?= $data->status["rm26hKepercayaan"][0] === 'Lengkap' ? 'bg-vibrant-teal' : 'bg-vibrant-red' ?>"
                                    title="<?= htmlspecialchars(implode(', ', $data->status["rm26hKepercayaan"][1])) ?>">
                                    <?= $data->status["rm26hKepercayaan"][0] ?>
                                </span>
                            </td>
                            <td><?= !empty($data->rm26hKepercayaan['ttdWali']) ? '<span class="badge-estetik bg-vibrant-teal">Sudah</span>' : '<span class="badge-estetik bg-vibrant-red">Belum</span>' ?></td>
                            <td>
                                <a href="<?= base_url(" rm/rm26hKepercayaan/" . str_replace('/', '-', $data->pasien["no_rawat"])) ?>" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-purple"><i class="fas fa-search"></i> Lihat</a>
                                <?= !empty($data->rm26hKepercayaan['ttdWali']) ? '<a href="' . base_url('/rm/rm26hKepercayaan/cetak/' . str_replace('/', '-', $data->pasien['no_rawat'])) . '" target="_blank" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-teal"><i class="fas fa-print"></i> Cetak</a>' : '<a href="' . base_url('/rm/rm26hKepercayaan/cetak/' . str_replace('/', '-', $data->pasien['no_rawat'])) . '" target="_blank" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-blue"><i class="fas fa-pen-nib"></i> TTD</a>' ?>
                                <a href="<?= base_url('/rm/rm26hKepercayaan/' . str_replace('/', '-', $data->pasien['no_rawat']))  ?>#modalHapus" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-red"><i class="fas fa-trash"></i> Hapus</a>
                            </td>
                        </tr>
                    <?php endif; ?>

                    <?php if ($data->rm26iPenyimpananBarang) : ?>
                        <tr>
                            <td>Daftar Penyimpanan Barang Pasien</td>
                            <td>
                                <span class="badge-estetik <?= $data->status["rm26iPenyimpananBarang"][0] === 'Lengkap' ? 'bg-vibrant-teal' : 'bg-vibrant-red' ?>"
                                    title="<?= htmlspecialchars(implode(', ', $data->status["rm26iPenyimpananBarang"][1])) ?>">
                                    <?= $data->status["rm26iPenyimpananBarang"][0] ?>
                                </span>
                            </td>
                            <td><?= !empty($data->rm26iPenyimpananBarang['ttdWali']) ? '<span class="badge-estetik bg-vibrant-teal">Sudah</span>' : '<span class="badge-estetik bg-vibrant-red">Belum</span>' ?></td>
                            <td>
                                <a href="<?= base_url(" rm/rm26iPenyimpananBarang/" . str_replace('/', '-', $data->pasien["no_rawat"])) ?>" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-purple"><i class="fas fa-search"></i> Lihat</a>
                                <?= !empty($data->rm26iPenyimpananBarang['ttdWali']) ? '<a href="' . base_url('/rm/rm26iPenyimpananBarang/cetak/' . str_replace('/', '-', $data->pasien['no_rawat'])) . '" target="_blank" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-teal"><i class="fas fa-print"></i> Cetak</a>' : '<a href="' . base_url('/rm/rm26iPenyimpananBarang/cetak/' . str_replace('/', '-', $data->pasien['no_rawat'])) . '" target="_blank" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-blue"><i class="fas fa-pen-nib"></i> TTD</a>' ?>
                                <a href="<?= base_url('/rm/rm26iPenyimpananBarang/' . str_replace('/', '-', $data->pasien['no_rawat']))  ?>#modalHapus" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-red"><i class="fas fa-trash"></i> Hapus</a>
                            </td>
                        </tr>
                    <?php endif; ?>

                    <?php if ($data->rm26bRujukKeluar) : ?>
                        <tr>
                            <td>Rujuk Ke Rumah Sakit Lain</td>
                            <td>
                                <span class="badge-estetik <?= $data->status["rm26bRujukKeluar"][0] === 'Lengkap' ? 'bg-vibrant-teal' : 'bg-vibrant-red' ?>"
                                    title="<?= htmlspecialchars(implode(', ', $data->status["rm26bRujukKeluar"][1])) ?>">
                                    <?= $data->status["rm26bRujukKeluar"][0] ?>
                                </span>
                            </td>
                            <td><?= !empty($data->rm26bRujukKeluar['dokter']) ? '<span class="badge-estetik bg-vibrant-teal">Sudah</span>' : '<span class="badge-estetik bg-vibrant-red">Belum</span>' ?></td>
                            <td>
                                <a href="<?= base_url(" rm/rm26bRujukKeluar/" . str_replace('/', '-', $data->pasien["no_rawat"])) ?>" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-purple"><i class="fas fa-search"></i> Lihat</a>
                                <?= !empty($data->rm26bRujukKeluar['dokter']) ? '<a href="' . base_url('/rm/rm26bRujukKeluar/cetak/' . str_replace('/', '-', $data->pasien['no_rawat'])) . '" target="_blank" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-teal"><i class="fas fa-print"></i> Cetak</a>' : '<a href="' . base_url('/rm/rm26bRujukKeluar/cetak/' . str_replace('/', '-', $data->pasien['no_rawat'])) . '" target="_blank" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-blue"><i class="fas fa-pen-nib"></i> TTD</a>' ?>
                                <a href="<?= base_url('/rm/rm26bRujukKeluar/' . str_replace('/', '-', $data->pasien['no_rawat']))  ?>#modalHapus" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-red"><i class="fas fa-trash"></i> Hapus</a>
                            </td>
                        </tr>
                    <?php endif; ?>

                    <?php if ($data->hiv) : ?>
                        <tr>
                            <td>Hasil Tes dan Konseling HIV</td>
                            <td>
                                <span class="badge-estetik <?= $data->status["hiv"][0] === 'Lengkap' ? 'bg-vibrant-teal' : 'bg-vibrant-red' ?>"
                                    title="<?= htmlspecialchars(implode(', ', $data->status["hiv"][1])) ?>">
                                    <?= $data->status["hiv"][0] ?>
                                </span>
                            </td>
                            <td><?= !empty($data->hiv['petugas']) ? '<span class="badge-estetik bg-vibrant-teal">Sudah</span>' : '<span class="badge-estetik bg-vibrant-red">Belum</span>' ?></td>
                            <td>
                                <a href="<?= base_url(" rm/hiv/" . str_replace('/', '-', $data->pasien["no_rawat"])) ?>" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-purple"><i class="fas fa-search"></i> Lihat</a>
                                <?= !empty($data->hiv['petugas']) ? '<a href="' . base_url('/rm/hiv/cetak/' . str_replace('/', '-', $data->pasien['no_rawat'])) . '" target="_blank" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-teal"><i class="fas fa-print"></i> Cetak</a>' : '<a href="' . base_url('/rm/hiv/cetak/' . str_replace('/', '-', $data->pasien['no_rawat'])) . '" target="_blank" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-blue"><i class="fas fa-pen-nib"></i> TTD</a>' ?>
                                <a href="<?= base_url('/rm/hiv/' . str_replace('/', '-', $data->pasien['no_rawat']))  ?>#modalHapus" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-red"><i class="fas fa-trash"></i> Hapus</a>
                            </td>
                        </tr>
                    <?php endif; ?>

                    <?php if ($data->tbAnak) : ?>
                        <tr>
                            <td>Formulir Skrining TBC Untuk Usia &lt; 15 Tahun</td>
                            <td>
                                <span class="badge-estetik <?= $data->status["tbAnak"][0] === 'Lengkap' ? 'bg-vibrant-teal' : 'bg-vibrant-red' ?>"
                                    title="<?= htmlspecialchars(implode(', ', $data->status["tbAnak"][1])) ?>">
                                    <?= $data->status["tbAnak"][0] ?>
                                </span>
                            </td>
                            <td><?= !empty($data->tbAnak['ttdWali']) ? '<span class="badge-estetik bg-vibrant-teal">Sudah</span>' : '<span class="badge-estetik bg-vibrant-red">Belum</span>' ?></td>
                            <td>
                                <a href="<?= base_url(" rm/tbAnak/" . str_replace('/', '-', $data->pasien["no_rawat"])) ?>" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-purple"><i class="fas fa-search"></i> Lihat</a>
                                <?= !empty($data->tbAnak['ttdWali']) ? '<a href="' . base_url('/rm/tbAnak/cetak/' . str_replace('/', '-', $data->pasien['no_rawat'])) . '" target="_blank" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-teal"><i class="fas fa-print"></i> Cetak</a>' : '<a href="' . base_url('/rm/tbAnak/cetak/' . str_replace('/', '-', $data->pasien['no_rawat'])) . '" target="_blank" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-blue"><i class="fas fa-pen-nib"></i> TTD</a>' ?>
                                <a href="<?= base_url('/rm/tbAnak/' . str_replace('/', '-', $data->pasien['no_rawat']))  ?>#modalHapus" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-red"><i class="fas fa-trash"></i> Hapus</a>
                            </td>
                        </tr>
                    <?php endif; ?>

                    <?php if ($data->tbIbu) : ?>
                        <tr>
                            <td>Formulir Skrining TBC Untuk Usia &ge; 15 Tahun</td>
                            <td>
                                <span class="badge-estetik <?= $data->status["tbIbu"][0] === 'Lengkap' ? 'bg-vibrant-teal' : 'bg-vibrant-red' ?>"
                                    title="<?= htmlspecialchars(implode(', ', $data->status["tbIbu"][1])) ?>">
                                    <?= $data->status["tbIbu"][0] ?>
                                </span>
                            </td>
                            <td><?= !empty($data->tbIbu['ttdWali']) ? '<span class="badge-estetik bg-vibrant-teal">Sudah</span>' : '<span class="badge-estetik bg-vibrant-red">Belum</span>' ?></td>
                            <td>
                                <a href="<?= base_url(" rm/tbIbu/" . str_replace('/', '-', $data->pasien["no_rawat"])) ?>" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-purple"><i class="fas fa-search"></i> Lihat</a>
                                <?= !empty($data->tbIbu['ttdWali']) ? '<a href="' . base_url('/rm/tbIbu/cetak/' . str_replace('/', '-', $data->pasien['no_rawat'])) . '" target="_blank" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-teal"><i class="fas fa-print"></i> Cetak</a>' : '<a href="' . base_url('/rm/tbIbu/cetak/' . str_replace('/', '-', $data->pasien['no_rawat'])) . '" target="_blank" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-blue"><i class="fas fa-pen-nib"></i> TTD</a>' ?>
                                <a href="<?= base_url('/rm/tbIbu/' . str_replace('/', '-', $data->pasien['no_rawat']))  ?>#modalHapus" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-red"><i class="fas fa-trash"></i> Hapus</a>
                            </td>
                        </tr>
                    <?php endif; ?>

                    <?php if ($data->penerjemah) : ?>
                        <tr>
                            <td>Permintaan Penerjemah</td>
                            <td>
                                <span class="badge-estetik <?= $data->status["penerjemah"][0] === 'Lengkap' ? 'bg-vibrant-teal' : 'bg-vibrant-red' ?>"
                                    title="<?= htmlspecialchars(implode(', ', $data->status["penerjemah"][1])) ?>">
                                    <?= $data->status["penerjemah"][0] ?>
                                </span>
                            </td>
                            <td><?= !empty($data->penerjemah['ttdWali']) ? '<span class="badge-estetik bg-vibrant-teal">Sudah</span>' : '<span class="badge-estetik bg-vibrant-red">Belum</span>' ?></td>
                            <td>
                                <a href="<?= base_url(" rm/penerjemah/" . str_replace('/', '-', $data->pasien["no_rawat"])) ?>" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-purple"><i class="fas fa-search"></i> Lihat</a>
                                <?= !empty($data->penerjemah['ttdWali']) ? '<a href="' . base_url('/rm/penerjemah/cetak/' . str_replace('/', '-', $data->pasien['no_rawat'])) . '" target="_blank" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-teal"><i class="fas fa-print"></i> Cetak</a>' : '<a href="' . base_url('/rm/penerjemah/cetak/' . str_replace('/', '-', $data->pasien['no_rawat'])) . '" target="_blank" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-blue"><i class="fas fa-pen-nib"></i> TTD</a>' ?>
                                <a href="<?= base_url('/rm/penerjemah/' . str_replace('/', '-', $data->pasien['no_rawat']))  ?>#modalHapus" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-red"><i class="fas fa-trash"></i> Hapus</a>
                            </td>
                        </tr>
                    <?php endif; ?>

                    <?php if ($data->rm26jRujukanLuar) : ?>
                        <tr>
                            <td>Formulir Skrining dari Luar Rumah Sakit</td>
                            <td>
                                <span class="badge-estetik <?= $data->status["rm26jRujukanLuar"][0] === 'Lengkap' ? 'bg-vibrant-teal' : 'bg-vibrant-red' ?>"
                                    title="<?= htmlspecialchars(implode(', ', $data->status["rm26jRujukanLuar"][1])) ?>">
                                    <?= $data->status["rm26jRujukanLuar"][0] ?>
                                </span>
                            </td>
                            <td><?= !empty($data->rm26jRujukanLuar['ttdWali']) ? '<span class="badge-estetik bg-vibrant-teal">Sudah</span>' : '<span class="badge-estetik bg-vibrant-red">Belum</span>' ?></td>
                            <td>
                                <a href="<?= base_url(" rm/rm26jRujukanLuar/" . str_replace('/', '-', $data->pasien["no_rawat"])) ?>" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-purple"><i class="fas fa-search"></i> Lihat</a>
                                <?= !empty($data->rm26jRujukanLuar['ttdWali']) ? '<a href="' . base_url('/rm/rm26jRujukanLuar/cetak/' . str_replace('/', '-', $data->pasien['no_rawat'])) . '" target="_blank" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-teal"><i class="fas fa-print"></i> Cetak</a>' : '<a href="' . base_url('/rm/rm26jRujukanLuar/cetak/' . str_replace('/', '-', $data->pasien['no_rawat'])) . '" target="_blank" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-blue"><i class="fas fa-pen-nib"></i> TTD</a>' ?>
                                <a href="<?= base_url('/rm/rm26jRujukanLuar/' . str_replace('/', '-', $data->pasien['no_rawat']))  ?>#modalHapus" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-red"><i class="fas fa-trash"></i> Hapus</a>
                            </td>
                        </tr>
                    <?php endif; ?>

                    <?php if ($data->rm9aTransferPasien) : ?>
                        <?php for ($i = 0; $i < count($data->rm9aTransferPasien); $i++) : ?>
                            <tr>
                                <td>Transfer Pasien antar Unit Layanan (<?= $data->rm9aTransferPasien[$i]['judul'] ?>)</td>
                                <td>
                                    <span class="badge-estetik <?= $data->status["rm9aTransferPasien"][$i][0] === 'Lengkap' ? 'bg-vibrant-teal' : 'bg-vibrant-red' ?>"
                                        title="<?= htmlspecialchars(implode(', ', $data->status["rm9aTransferPasien"][$i][1])) ?>">
                                        <?= $data->status["rm9aTransferPasien"][$i][0] ?>
                                    </span>
                                </td>
                                <td><?= !empty($data->rm9aTransferPasien[$i]['petugasMenyerahkan']) && !empty($data->rm9aTransferPasien[$i]['petugasMenerima']) ? '<span class="badge-estetik bg-vibrant-teal">Sudah</span>' : '<span class="badge-estetik bg-vibrant-red">Belum</span>' ?></td>
                                <td>
                                    <a href="<?= base_url(" rm/rm9aTransferPasien/" . str_replace('/', '-', $data->pasien["no_rawat"])) . "/" . $data->rm9aTransferPasien[$i]["id"] ?>" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-purple"><i class="fas fa-search"></i> Lihat</a>
                                    <?= !empty($data->rm9aTransferPasien[$i]['petugasMenyerahkan']) && !empty($data->rm9aTransferPasien[$i]['petugasMenerima']) ? '<a href="' . base_url('/rm/rm9aTransferPasien/cetak/' . str_replace('/', '-', $data->pasien['no_rawat']) . "/" . $data->rm9aTransferPasien[$i]["id"]) . '" target="_blank" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-teal"><i class="fas fa-print"></i> Cetak</a>' : '<a href="' . base_url('/rm/rm9aTransferPasien/cetak/' . str_replace('/', '-', $data->pasien['no_rawat']) . "/" . $data->rm9aTransferPasien[$i]["id"]) . '" target="_blank" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-blue"><i class="fas fa-pen-nib"></i> TTD</a>' ?>
                                    <a href="<?= base_url('/rm/rm9aTransferPasien/' . str_replace('/', '-', $data->pasien['no_rawat'])) . "/" . $data->rm9aTransferPasien[$i]["id"]  ?>#modalHapus" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-red"><i class="fas fa-trash"></i> Hapus</a>
                                </td>
                            </tr>
                        <?php endfor; ?>
                    <?php endif; ?>

                    <?php if ($data->rm7bPengkajian) : ?>
                        <tr>
                            <td>Pengkajian Awal Kebidanan</td>
                            <td>
                                <span class="badge-estetik <?= $data->status["rm7bPengkajian"][0] === 'Lengkap' ? 'bg-vibrant-teal' : 'bg-vibrant-red' ?>"
                                    title="<?= htmlspecialchars(implode(', ', $data->status["rm7bPengkajian"][1])) ?>">
                                    <?= $data->status["rm7bPengkajian"][0] ?>
                                </span>
                            </td>
                            <td><?= !empty($data->rm7bPengkajian['ttdPetugas']) ? '<span class="badge-estetik bg-vibrant-teal">Sudah</span>' : '<span class="badge-estetik bg-vibrant-red">Belum</span>' ?></td>
                            <td>
                                <a href="<?= base_url(" rm/rm7bPengkajian/" . str_replace('/', '-', $data->pasien["no_rawat"])) ?>" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-purple"><i class="fas fa-search"></i> Lihat</a>
                                <?= !empty($data->rm7bPengkajian['ttdPetugas']) ? '<a href="' . base_url('/rm/rm7bPengkajian/cetak/' . str_replace('/', '-', $data->pasien['no_rawat'])) . '" target="_blank" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-teal"><i class="fas fa-print"></i> Cetak</a>' : '<a href="' . base_url('/rm/rm7bPengkajian/cetak/' . str_replace('/', '-', $data->pasien['no_rawat'])) . '" target="_blank" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-blue"><i class="fas fa-pen-nib"></i> TTD</a>' ?>
                                <a href="<?= base_url('/rm/rm7bPengkajian/' . str_replace('/', '-', $data->pasien['no_rawat']))  ?>#modalHapus" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-red"><i class="fas fa-trash"></i> Hapus</a>
                            </td>
                        </tr>
                    <?php endif; ?>

                    <?php if ($data->rm11b2StatusAnestesi) : ?>
                        <tr>
                            <td>Status Anestesi</td>
                            <td>
                                <span class="badge-estetik <?= $data->status["rm11b2StatusAnestesi"][0] === 'Lengkap' ? 'bg-vibrant-teal' : 'bg-vibrant-red' ?>"
                                    title="<?= htmlspecialchars(implode(', ', $data->status["rm11b2StatusAnestesi"][1])) ?>">
                                    <?= $data->status["rm11b2StatusAnestesi"][0] ?>
                                </span>
                            </td>
                            <td><?= (!empty($data->rm11b2StatusAnestesi['ttdDokter1']) && !empty($data->rm11b2StatusAnestesi['ttdDokter2']) and !empty($data->rm11b2StatusAnestesi['ttdDokter3']) && !empty($data->rm11b2StatusAnestesi['ttdDokter4'])) ? '<span class="badge-estetik bg-vibrant-teal">Sudah</span>' : '<span class="badge-estetik bg-vibrant-red">Belum</span>' ?></td>
                            <td>
                                <a href="<?= base_url(" rm/rm11b2StatusAnestesi/" . str_replace('/', '-', $data->pasien["no_rawat"])) ?>" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-purple"><i class="fas fa-search"></i> Lihat</a>
                                <?= (!empty($data->rm11b2StatusAnestesi['ttdDokter1']) && !empty($data->rm11b2StatusAnestesi['ttdDokter2']) and !empty($data->rm11b2StatusAnestesi['ttdDokter3']) && !empty($data->rm11b2StatusAnestesi['ttdDokter4'])) ? '<a href="' . base_url('/rm/rm11b2StatusAnestesi/cetak/' . str_replace('/', '-', $data->pasien['no_rawat'])) . '" target="_blank" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-teal"><i class="fas fa-print"></i> Cetak</a>' : '<a href="' . base_url('/rm/rm11b2StatusAnestesi/cetak/' . str_replace('/', '-', $data->pasien['no_rawat'])) . '" target="_blank" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-blue"><i class="fas fa-pen-nib"></i> TTD</a>' ?>
                                <a href="<?= base_url('/rm/rm11b2StatusAnestesi/' . str_replace('/', '-', $data->pasien['no_rawat']))  ?>#modalHapus" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-red"><i class="fas fa-trash"></i> Hapus</a>
                            </td>
                        </tr>
                    <?php endif; ?>

                    <?php if ($data->rm11b2MonitoringAnestesi) : ?>
                        <tr>
                            <td>Monitoring Anestesi</td>
                            <td>
                                <span class="badge-estetik <?= $data->status["rm11b2MonitoringAnestesi"][0] === 'Lengkap' ? 'bg-vibrant-teal' : 'bg-vibrant-red' ?>"
                                    title="<?= htmlspecialchars(implode(', ', $data->status["rm11b2MonitoringAnestesi"][1])) ?>">
                                    <?= $data->status["rm11b2MonitoringAnestesi"][0] ?>
                                </span>
                            </td>
                            <td><?= (!empty($data->rm11b2MonitoringAnestesi['ttdDokter']) && !empty($data->rm11b2MonitoringAnestesi['ttdPerawat']) and !empty($data->rm11b2MonitoringAnestesi['ttdPerawatRr']) && !empty($data->rm11b2MonitoringAnestesi['ttdAnestesi'])) ? '<span class="badge-estetik bg-vibrant-teal">Sudah</span>' : '<span class="badge-estetik bg-vibrant-red">Belum</span>' ?></td>
                            <td>
                                <a href="<?= base_url(" rm/rm11b2MonitoringAnestesi/" . str_replace('/', '-', $data->pasien["no_rawat"])) ?>" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-purple"><i class="fas fa-search"></i> Lihat</a>
                                <?= (!empty($data->rm11b2MonitoringAnestesi['ttdDokter']) && !empty($data->rm11b2MonitoringAnestesi['ttdPerawat']) and !empty($data->rm11b2MonitoringAnestesi['ttdPerawatRr']) && !empty($data->rm11b2MonitoringAnestesi['ttdAnestesi'])) ? '<a href="' . base_url('/rm/rm11b2MonitoringAnestesi/cetak/' . str_replace('/', '-', $data->pasien['no_rawat'])) . '" target="_blank" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-teal"><i class="fas fa-print"></i> Cetak</a>' : '<a href="' . base_url('/rm/rm11b2MonitoringAnestesi/cetak/' . str_replace('/', '-', $data->pasien['no_rawat'])) . '" target="_blank" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-blue"><i class="fas fa-pen-nib"></i> TTD</a>' ?>
                                <a href="<?= base_url('/rm/rm11b2MonitoringAnestesi/' . str_replace('/', '-', $data->pasien['no_rawat']))  ?>#modalHapus" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-red"><i class="fas fa-trash"></i> Hapus</a>
                            </td>
                        </tr>
                    <?php endif; ?>

                    <?php if ($data->catatanMpp) : ?>
                        <?php for ($i = 0; $i < count($data->catatanMpp); $i++) : ?>
                            <tr>
                                <td>Catatan Manager Pelayanan Pasien (MPP) <?= !empty($data->catatanMpp[$i]['tgl_implementasi']) ? date('d-m-Y', strtotime($data->catatanMpp[$i]['tgl_implementasi'])) : '' ?></td>
                                <td>
                                    <span class="badge-estetik <?= $data->status["catatanMpp"][$i][0] === 'Lengkap' ? 'bg-vibrant-teal' : 'bg-vibrant-red' ?>"
                                        title="<?= htmlspecialchars(implode(', ', $data->status["catatanMpp"][$i][1])) ?>">
                                        <?= $data->status["catatanMpp"][$i][0] ?>
                                    </span>
                                </td>
                                <td><span class="badge-estetik bg-vibrant-teal">Sudah</span></td>
                                <td>
                                    <a href="<?= base_url('/rm/catatanMpp/cetak/' . str_replace('/', '-', $data->pasien['no_rawat']) . " /" . $data->catatanMpp[$i]["tgl_implementasi"])  ?>" target="_blank" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-teal"><i class="fas fa-print"></i> Cetak</a>
                                </td>
                            </tr>
                        <?php endfor; ?>
                    <?php endif; ?>

                    <?php if ($data->pengkajianResep) : ?>
                        <tr>
                            <td>Pengkajian Resep</td>
                            <td>
                                <span class="badge-estetik <?= $data->status["pengkajianResep"][0] === 'Lengkap' ? 'bg-vibrant-teal' : 'bg-vibrant-red' ?>"
                                    title="<?= htmlspecialchars(implode(', ', $data->status["pengkajianResep"][1])) ?>">
                                    <?= $data->status["pengkajianResep"][0] ?>
                                </span>
                            </td>
                            <td><?= (!empty($data->pengkajianResep['dokter']) && !empty($data->pengkajianResep['perawat']) and !empty($data->pengkajianResep['farmasi']) && !empty($data->pengkajianResep['pengkajiResep'])) ? '<span class="badge-estetik bg-vibrant-teal">Sudah</span>' : '<span class="badge-estetik bg-vibrant-red">Belum</span>' ?></td>
                            <td>
                                <a href="<?= base_url(" farmasi/pengkajianResep/" . str_replace('/', '-', $data->pasien["no_rawat"])) ?>" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-purple"><i class="fas fa-search"></i> Lihat</a>
                                <?= (!empty($data->pengkajianResep['dokter']) && !empty($data->pengkajianResep['perawat']) and !empty($data->pengkajianResep['farmasi']) && !empty($data->pengkajianResep['pengkajiResep'])) ? '<a href="' . base_url('/farmasi/pengkajianResep/cetak/' . str_replace('/', '-', $data->pasien['no_rawat'])) . '" target="_blank" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-teal"><i class="fas fa-print"></i> Cetak</a>' : '<a href="' . base_url('/farmasi/pengkajianResep/cetak/' . str_replace('/', '-', $data->pasien['no_rawat'])) . '" target="_blank" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-blue"><i class="fas fa-pen-nib"></i> TTD</a>' ?>
                                <a href="<?= base_url('/farmasi/pengkajianResep/' . str_replace('/', '-', $data->pasien['no_rawat']))  ?>#modalHapus" style="text-decoration: none;" class="btn-estetik btn-sm-estetik bg-vibrant-red"><i class="fas fa-trash"></i> Hapus</a>
                            </td>
                        </tr>
                    <?php endif; ?>

                </tbody>
            </table>

        </div>
    </div>
</div>

<!-- Modal tambah Form -->
<div class="modal modal-lg fade" id="modalTambahForm" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Tambah Form</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <table class="table table-striped table-responsive-lg" id="tabelForm">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Form</th>
                            <th>Tindakan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1.</td>
                            <td>Skor Poudji Rochjati</td>
                            <td>
                                <a href="<?= base_url("rm/skorPoudji/" . str_replace('/', '-', $data->pasien["no_rawat"])) ?>/0" class="btn-estetik btn-sm-estetik bg-vibrant-blue" style="text-decoration: none;"><i class="fas fa-plus"></i> Tambah</a>
                            </td>
                        </tr>
                        <tr>
                            <td>2.</td>
                            <td>Persetujuan Rawat Jalan</td>
                            <td>
                                <?= $data->persRajal ? '<span class="badge-estetik bg-vibrant-teal">Sudah</span>' : '<a href="' . base_url("rm/persetujuanRajal/" . str_replace('/', '-', $data->pasien["no_rawat"])) . '" class="btn-estetik btn-sm-estetik bg-vibrant-blue"  style="text-decoration: none;"><i class="fas fa-plus"></i> Tambah</a>' ?>
                            </td>
                        </tr>
                        <tr>
                            <td>3.</td>
                            <td>Formulir Pemilihan DPJP</td>
                            <td>
                                <?= $data->dpjp ? '<span class="badge-estetik bg-vibrant-teal">Sudah</span>' : '<a href="' . base_url("rm/dpjp/" . str_replace('/', '-', $data->pasien["no_rawat"])) . '" class="btn-estetik btn-sm-estetik bg-vibrant-blue"  style="text-decoration: none;"><i class="fas fa-plus"></i> Tambah</a>' ?>
                            </td>
                        </tr>
                        <tr>
                            <td>4.</td>
                            <td>Rekonsiliasi Obat</td>
                            <td>
                                <?= $data->rekonsiliasiObat ? '<span class="badge-estetik bg-vibrant-teal">Sudah</span>' : '<a href="' . base_url("rm/rekonsiliasiObat/" . str_replace('/', '-', $data->pasien["no_rawat"])) . '" class="btn-estetik btn-sm-estetik bg-vibrant-blue"  style="text-decoration: none;"><i class="fas fa-plus"></i> Tambah</a>' ?>
                            </td>
                        </tr>
                        <tr>
                            <td>5.</td>
                            <td><i>Informed Consent</i> General</td>
                            <td>
                                <a href="<?= base_url("rm/icGeneral/" . str_replace('/', '-', $data->pasien["no_rawat"]) . "/0") ?>" class="btn-estetik btn-sm-estetik bg-vibrant-blue" style="text-decoration: none;"><i class="fas fa-plus"></i> Tambah</a>
                            </td>
                        </tr>
                        <tr>
                            <td>6.</td>
                            <td><i>Informed Consent</i> Darah</td>
                            <td>
                                <?= $data->icDarah ? '<span class="badge-estetik bg-vibrant-teal">Sudah</span>' : '<a href="' . base_url("rm/icDarah/" . str_replace('/', '-', $data->pasien["no_rawat"])) . '" class="btn-estetik btn-sm-estetik bg-vibrant-blue"  style="text-decoration: none;"><i class="fas fa-plus"></i> Tambah</a>' ?>
                            </td>
                        </tr>
                        <tr>
                            <td>7.</td>
                            <td><i>Informed Consent</i> Sesar</td>
                            <td>
                                <?= $data->icSesar ? '<span class="badge-estetik bg-vibrant-teal">Sudah</span>' : '<a href="' . base_url("rm/icSesar/" . str_replace('/', '-', $data->pasien["no_rawat"])) . '" class="btn-estetik btn-sm-estetik bg-vibrant-blue"  style="text-decoration: none;"><i class="fas fa-plus"></i> Tambah</a>' ?>
                            </td>
                        </tr>
                        <tr>
                            <td>8.</td>
                            <td><i>Informed Consent</i> Pembiusan Umum/Sedasi</td>
                            <td>
                                <?= $data->icPembiusan ? '<span class="badge-estetik bg-vibrant-teal">Sudah</span>' : '<a href="' . base_url("rm/icPembiusan/" . str_replace('/', '-', $data->pasien["no_rawat"])) . '" class="btn-estetik btn-sm-estetik bg-vibrant-blue"  style="text-decoration: none;"><i class="fas fa-plus"></i> Tambah</a>' ?>
                            </td>
                        </tr>
                        <tr>
                            <td>9.</td>
                            <td><i>Informed Consent</i> Pembiusan Lokal</td>
                            <td>
                                <?= $data->icPembiusanLokal ? '<span class="badge-estetik bg-vibrant-teal">Sudah</span>' : '<a href="' . base_url("rm/icPembiusanLokal/" . str_replace('/', '-', $data->pasien["no_rawat"])) . '" class="btn-estetik btn-sm-estetik bg-vibrant-blue"  style="text-decoration: none;"><i class="fas fa-plus"></i> Tambah</a>' ?>
                            </td>
                        </tr>
                        <tr>
                            <td>10.</td>
                            <td>Lembar Edukasi Terintegrasi</td>
                            <td>
                                <?= $data->lembarEdukasi ? '<span class="badge-estetik bg-vibrant-teal">Sudah</span>' : '<a href="' . base_url("rm/lembarEdukasi/" . str_replace('/', '-', $data->pasien["no_rawat"])) . '" class="btn-estetik btn-sm-estetik bg-vibrant-blue"  style="text-decoration: none;"><i class="fas fa-plus"></i> Tambah</a>' ?>
                            </td>
                        </tr>
                        <tr>
                            <td>11.</td>
                            <td>Persetujuan Rawat Inap</td>
                            <td>
                                <?= $data->persetujuanRanap ? '<span class="badge-estetik bg-vibrant-teal">Sudah</span>' : '<a href="' . base_url("rm/persetujuanRanap/" . str_replace('/', '-', $data->pasien["no_rawat"])) . '" class="btn-estetik btn-sm-estetik bg-vibrant-blue"  style="text-decoration: none;"><i class="fas fa-plus"></i> Tambah</a>' ?>
                            </td>
                        </tr>
                        <tr>
                            <td>12.</td>
                            <td>Surveilans Infeksi Luka Operasi</td>
                            <td>
                                <a href="<?= base_url("rm/lukaOperasi/" . str_replace('/', '-', $data->pasien["no_rawat"])) ?>/0" class="btn-estetik btn-sm-estetik bg-vibrant-blue" style="text-decoration: none;"><i class="fas fa-plus"></i> Tambah</a>
                            </td>
                        </tr>
                        <tr>
                            <td>13.</td>
                            <td>Bundle Infeksi Luka Infus</td>
                            <td>
                                <?= $data->rm27cPlebitis ? '<span class="badge-estetik bg-vibrant-teal">Sudah</span>' : '<a href="' . base_url("rm/rm27cPlebitis/" . str_replace('/', '-', $data->pasien["no_rawat"])) . '" class="btn-estetik btn-sm-estetik bg-vibrant-blue"  style="text-decoration: none;"><i class="fas fa-plus"></i> Tambah</a>' ?>
                            </td>
                        </tr>
                        <tr>
                            <td>14.</td>
                            <td>Surveilans Pemakaian Kateter Urin</td>
                            <td>
                                <?= $data->rm27bKateter ? '<span class="badge-estetik bg-vibrant-teal">Sudah</span>' : '<a href="' . base_url("rm/rm27bKateter/" . str_replace('/', '-', $data->pasien["no_rawat"])) . '" class="btn-estetik btn-sm-estetik bg-vibrant-blue"  style="text-decoration: none;"><i class="fas fa-plus"></i> Tambah</a>' ?>
                            </td>
                        </tr>
                        <tr>
                            <td>15.</td>
                            <td>Catatan Komunikasi SBAR</td>
                            <td>
                                <a href="<?= base_url("rm/rm0Sbar/" . str_replace('/', '-', $data->pasien["no_rawat"])) ?>/0" class="btn-estetik btn-sm-estetik bg-vibrant-blue" style="text-decoration: none;"><i class="fas fa-plus"></i> Tambah</a>
                            </td>
                        </tr>
                        <tr>
                            <td>16.</td>
                            <td>Serah Terima Pemberian Unit UDDS</td>
                            <td>
                                <?= $data->rm20bUdds ? '<span class="badge-estetik bg-vibrant-teal">Sudah</span>' : '<a href="' . base_url("rm/rm20bUdds/" . str_replace('/', '-', $data->pasien["no_rawat"])) . '" class="btn-estetik btn-sm-estetik bg-vibrant-blue"  style="text-decoration: none;"><i class="fas fa-plus"></i> Tambah</a>' ?>
                            </td>
                        </tr>
                        <tr>
                            <td>17.</td>
                            <td>Tata Tertib Rawat Inap</td>
                            <td>
                                <?= $data->rm3TataTertib ? '<span class="badge-estetik bg-vibrant-teal">Sudah</span>' : '<a href="' . base_url("rm/rm3TataTertib/" . str_replace('/', '-', $data->pasien["no_rawat"])) . '" class="btn-estetik btn-sm-estetik bg-vibrant-blue"  style="text-decoration: none;"><i class="fas fa-plus"></i> Tambah</a>' ?>
                            </td>
                        </tr>
                        <tr>
                            <td>18.</td>
                            <td>Permohonan Pendapat Lain</td>
                            <td>
                                <?= $data->rm26ePendapatLain ? '<span class="badge-estetik bg-vibrant-teal">Sudah</span>' : '<a href="' . base_url("rm/rm26ePendapatLain/" . str_replace('/', '-', $data->pasien["no_rawat"])) . '" class="btn-estetik btn-sm-estetik bg-vibrant-blue"  style="text-decoration: none;"><i class="fas fa-plus"></i> Tambah</a>' ?>
                            </td>
                        </tr>
                        <tr>
                            <td>19.</td>
                            <td>Izin Keluar Rumah Sakit Sementara</td>
                            <td>
                                <?= $data->rm26nIzinKeluar ? '<span class="badge-estetik bg-vibrant-teal">Sudah</span>' : '<a href="' . base_url("rm/rm26nIzinKeluar/" . str_replace('/', '-', $data->pasien["no_rawat"])) . '" class="btn-estetik btn-sm-estetik bg-vibrant-blue"  style="text-decoration: none;"><i class="fas fa-plus"></i> Tambah</a>' ?>
                            </td>
                        </tr>
                        <tr>
                            <td>20.</td>
                            <td>Permintaan Pelayanan Kerohanian</td>
                            <td>
                                <?= $data->rm26fKerohanian ? '<span class="badge-estetik bg-vibrant-teal">Sudah</span>' : '<a href="' . base_url("rm/rm26fKerohanian/" . str_replace('/', '-', $data->pasien["no_rawat"])) . '" class="btn-estetik btn-sm-estetik bg-vibrant-blue"  style="text-decoration: none;"><i class="fas fa-plus"></i> Tambah</a>' ?>
                            </td>
                        </tr>
                        <tr>
                            <td>21.</td>
                            <td>Identifikasi Nilai-nilai dan Kepercayaan Pasien</td>
                            <td>
                                <?= $data->rm26hKepercayaan ? '<span class="badge-estetik bg-vibrant-teal">Sudah</span>' : '<a href="' . base_url("rm/rm26hKepercayaan/" . str_replace('/', '-', $data->pasien["no_rawat"])) . '" class="btn-estetik btn-sm-estetik bg-vibrant-blue"  style="text-decoration: none;"><i class="fas fa-plus"></i> Tambah</a>' ?>
                            </td>
                        </tr>
                        <tr>
                            <td>22.</td>
                            <td>Daftar Penyimpanan Barang Pasien</td>
                            <td>
                                <?= $data->rm26iPenyimpananBarang ? '<span class="badge-estetik bg-vibrant-teal">Sudah</span>' : '<a href="' . base_url("rm/rm26iPenyimpananBarang/" . str_replace('/', '-', $data->pasien["no_rawat"])) . '" class="btn-estetik btn-sm-estetik bg-vibrant-blue"  style="text-decoration: none;"><i class="fas fa-plus"></i> Tambah</a>' ?>
                            </td>
                        </tr>
                        <tr>
                            <td>23.</td>
                            <td>Rujuk Ke Rumah Sakit Lain</td>
                            <td>
                                <?= $data->rm26bRujukKeluar ? '<span class="badge-estetik bg-vibrant-teal">Sudah</span>' : '<a href="' . base_url("rm/rm26bRujukKeluar/" . str_replace('/', '-', $data->pasien["no_rawat"])) . '" class="btn-estetik btn-sm-estetik bg-vibrant-blue"  style="text-decoration: none;"><i class="fas fa-plus"></i> Tambah</a>' ?>
                            </td>
                        </tr>
                        <tr>
                            <td>24.</td>
                            <td>Formulir Tes dan Konseling HIV</td>
                            <td>
                                <?= $data->hiv ? '<span class="badge-estetik bg-vibrant-teal">Sudah</span>' : '<a href="' . base_url("rm/hiv/" . str_replace('/', '-', $data->pasien["no_rawat"])) . '" class="btn-estetik btn-sm-estetik bg-vibrant-blue"  style="text-decoration: none;"><i class="fas fa-plus"></i> Tambah</a>' ?>
                            </td>
                        </tr>
                        <tr>
                            <td>25.</td>
                            <td>Surat Permintaan Masuk Rumah Sakit</td>
                            <td>
                                <?= $data->rm4PermintaanMasuk ? '<span class="badge-estetik bg-vibrant-teal">Sudah</span>' : '<a href="' . base_url("rm/rm4PermintaanMasuk/" . str_replace('/', '-', $data->pasien["no_rawat"])) . '" class="btn-estetik btn-sm-estetik bg-vibrant-blue"  style="text-decoration: none;"><i class="fas fa-plus"></i> Tambah</a>' ?>
                            </td>
                        </tr>
                        <tr>
                            <td>26.</td>
                            <td>Formulir Skrining TBC Untuk Usia &lt; 15 Tahun</td>
                            <td>
                                <?= $data->tbAnak ? '<span class="badge-estetik bg-vibrant-teal">Sudah</span>' : '<a href="' . base_url("rm/tbAnak/" . str_replace('/', '-', $data->pasien["no_rawat"])) . '" class="btn-estetik btn-sm-estetik bg-vibrant-blue"  style="text-decoration: none;"><i class="fas fa-plus"></i> Tambah</a>' ?>
                            </td>
                        </tr>
                        <tr>
                            <td>27.</td>
                            <td>Formulir Skrining TBC Untuk Usia &ge; 15 Tahun</td>
                            <td>
                                <?= $data->tbIbu ? '<span class="badge-estetik bg-vibrant-teal">Sudah</span>' : '<a href="' . base_url("rm/tbIbu/" . str_replace('/', '-', $data->pasien["no_rawat"])) . '" class="btn-estetik btn-sm-estetik bg-vibrant-blue"  style="text-decoration: none;"><i class="fas fa-plus"></i> Tambah</a>' ?>
                            </td>
                        </tr>
                        <tr>
                            <td>28.</td>
                            <td>Checklist Keselamatan di Kamar Bedah</td>
                            <td>
                                <?= $data->rm11b1Checklist ? '<span class="badge-estetik bg-vibrant-teal">Sudah</span>' : '<a href="' . base_url("rm/rm11b1Checklist/" . str_replace('/', '-', $data->pasien["no_rawat"])) . '" class="btn-estetik btn-sm-estetik bg-vibrant-blue"  style="text-decoration: none;"><i class="fas fa-plus"></i> Tambah</a>' ?>
                            </td>
                        </tr>
                        <tr>
                            <td>29.</td>
                            <td>Penandaan Lokasi Operasi</td>
                            <td>
                                <?= $data->rm11a1Bedah ? '<span class="badge-estetik bg-vibrant-teal">Sudah</span>' : '<a href="' . base_url("rm/rm11a1Bedah/" . str_replace('/', '-', $data->pasien["no_rawat"])) . '" class="btn-estetik btn-sm-estetik bg-vibrant-blue"  style="text-decoration: none;"><i class="fas fa-plus"></i> Tambah</a>' ?>
                            </td>
                        </tr>
                        <tr>
                            <td>30.</td>
                            <td>Timbang Terima Untuk Keselamatan Pembedahan</td>
                            <td>
                                <?= $data->rm11a2Timbang ? '<span class="badge-estetik bg-vibrant-teal">Sudah</span>' : '<a href="' . base_url("rm/rm11a2Timbang/" . str_replace('/', '-', $data->pasien["no_rawat"])) . '" class="btn-estetik btn-sm-estetik bg-vibrant-blue"  style="text-decoration: none;"><i class="fas fa-plus"></i> Tambah</a>' ?>
                            </td>
                        </tr>
                        <tr>
                            <td>31.</td>
                            <td>Permintaan Penerjemah</td>
                            <td>
                                <?= $data->penerjemah ? '<span class="badge-estetik bg-vibrant-teal">Sudah</span>' : '<a href="' . base_url("rm/penerjemah/" . str_replace('/', '-', $data->pasien["no_rawat"])) . '" class="btn-estetik btn-sm-estetik bg-vibrant-blue"  style="text-decoration: none;"><i class="fas fa-plus"></i> Tambah</a>' ?>
                            </td>
                        </tr>
                        <tr>
                            <td>32.</td>
                            <td>Formulir Skrining dari Luar Rumah Sakit</td>
                            <td>
                                <?= $data->rm26jRujukanLuar ? '<span class="badge-estetik bg-vibrant-teal">Sudah</span>' : '<a href="' . base_url("rm/rm26jRujukanLuar/" . str_replace('/', '-', $data->pasien["no_rawat"])) . '" class="btn-estetik btn-sm-estetik bg-vibrant-blue"  style="text-decoration: none;"><i class="fas fa-plus"></i> Tambah</a>' ?>
                            </td>
                        </tr>
                        <tr>
                            <td>33.</td>
                            <td>Transfer pasien antar unit layanan</td>
                            <td>
                                <a href="<?= base_url("rm/rm9aTransferPasien/" . str_replace('/', '-', $data->pasien["no_rawat"]) . "/0")  ?>" class="btn-estetik btn-sm-estetik bg-vibrant-blue" style="text-decoration: none;"><i class="fas fa-plus"></i> Tambah</a>
                            </td>
                        </tr>
                        <tr>
                            <td>34.</td>
                            <td>Pengkajian Awal Kebidanan</td>
                            <td>
                                <?= $data->rm7bPengkajian ? '<span class="badge-estetik bg-vibrant-teal">Sudah</span>' : '<a href="' . base_url("rm/rm7bPengkajian/" . str_replace('/', '-', $data->pasien["no_rawat"])) . '" class="btn-estetik btn-sm-estetik bg-vibrant-blue"  style="text-decoration: none;"><i class="fas fa-plus"></i> Tambah</a>' ?>
                            </td>
                        </tr>
                        <tr>
                            <td>35.</td>
                            <td>Status Anestesi</td>
                            <td>
                                <?= $data->rm11b2StatusAnestesi ? '<span class="badge-estetik bg-vibrant-teal">Sudah</span>' : '<a href="' . base_url("rm/rm11b2StatusAnestesi/" . str_replace('/', '-', $data->pasien["no_rawat"])) . '" class="btn-estetik btn-sm-estetik bg-vibrant-blue"  style="text-decoration: none;"><i class="fas fa-plus"></i> Tambah</a>' ?>
                            </td>
                        </tr>
                        <tr>
                            <td>36.</td>
                            <td>Monitoring Anestesi</td>
                            <td>
                                <?= $data->rm11b2MonitoringAnestesi ? '<span class="badge-estetik bg-vibrant-teal">Sudah</span>' : '<a href="' . base_url("rm/rm11b2MonitoringAnestesi/" . str_replace('/', '-', $data->pasien["no_rawat"])) . '" class="btn-estetik btn-sm-estetik bg-vibrant-blue"  style="text-decoration: none;"><i class="fas fa-plus"></i> Tambah</a>' ?>
                            </td>
                        </tr>
                        <tr>
                            <td>37.</td>
                            <td>Pengkajian Resep</td>
                            <td>
                                <?= $data->pengkajianResep ? '<span class="badge-estetik bg-vibrant-teal">Sudah</span>' : '<a href="' . base_url("rm/pengkajianResep/" . str_replace('/', '-', $data->pasien["no_rawat"])) . '" class="btn-estetik btn-sm-estetik bg-vibrant-blue"  style="text-decoration: none;"><i class="fas fa-plus"></i> Tambah</a>' ?>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class=" modal-footer">
                <button type="button" class="btn btn-estetik btn-batal" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
    $('#tabelRm').DataTable({
        "order": [],
        "pageLength": 25, // <-- Menyetel tampilan awal menjadi 25 entri
        "language": {
            "sEmptyTable": "Tidak ada data yang tersedia pada tabel ini",
            "sProcessing": "Sedang memproses...",
            "sLengthMenu": "Tampilkan _MENU_ entri",
            "sZeroRecords": "Tidak ditemukan data yang sesuai",
            "sInfo": "Menampilkan _START_ sampai _END_ dari _TOTAL_ entri",
            "sInfoEmpty": "Menampilkan 0 sampai 0 dari 0 entri",
            "sInfoFiltered": "(disaring dari _MAX_ entri keseluruhan)",
            "sInfoPostFix": "",
            "sSearch": "Cari:",
            "sUrl": "",
            "paginate": {
                "sFirst": "Pertama",
                "sPrevious": "Sebelumnya",
                "sNext": "Selanjutnya",
                "sLast": "Terakhir"
            }
        },
        "responsive": true,
        "retrieve": true
    });

    $('#tabelForm').DataTable({
        "language": {
            "sEmptyTable": "Tidak ada data yang tersedia pada tabel ini",
            "sProcessing": "Sedang memproses...",
            "sLengthMenu": "Tampilkan _MENU_ entri",
            "sZeroRecords": "Tidak ditemukan data yang sesuai",
            "sInfo": "Menampilkan _START_ sampai _END_ dari _TOTAL_ entri",
            "sInfoEmpty": "Menampilkan 0 sampai 0 dari 0 entri",
            "sInfoFiltered": "(disaring dari _MAX_ entri keseluruhan)",
            "sInfoPostFix": "",
            "sSearch": "Cari:",
            "sUrl": "",
            "paginate": { // <-- Di sini diubah dari oPaginate menjadi paginate
                "sFirst": "Pertama",
                "sPrevious": "Sebelumnya",
                "sNext": "Selanjutnya",
                "sLast": "Terakhir"
            }
        },
        "responsive": true,
        "retrieve": true
    });

    $(document).ready(function() {
        if (window.location.hash === '#modalTambahForm') {
            var myModal = new bootstrap.Modal(document.getElementById('modalTambahForm'));
            myModal.show();
        }
    });
</script>

<?php $this->endSection() ?>