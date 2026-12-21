<?php

/** @var object $data */
// dd($data->resepPulang);
?>
<form id="formPengkajianResep">
    <div class="row">
        <div class="col-md-6">
            <div class="alert alert-info" role="alert">
                <div class="d-flex flex-wrap border border-info rounded p-2 align-items-center">
                    <label class="form-label fw-bold small text-secondary mb-1 mb-sm-0 me-3 text-nowrap">Alergi obat :</label>
                    <div class="form-check me-3 mb-1 mb-sm-0">
                        <input class="form-check-input" type="radio" name="alergi" id="alergiTidak" value="tidak" <?= (($data->pengkajianResep["alergi"] ?? '') === "tidak") ? 'checked' : '' ?>>
                        <label class="form-check-label small text-nowrap" for="alergiTidak">Tidak</label>
                    </div>
                    <div class="form-check me-2 mb-1 mb-sm-0">
                        <input class="form-check-input" type="radio" name="alergi" id="alergiYa" value="ya" <?= (($data->pengkajianResep["alergi"] ?? '') === "ya") ? 'checked' : '' ?>>
                        <label class="form-check-label small text-nowrap" for="alergiYa">Ya, </label>
                    </div>

                    <div class="d-flex align-items-center gap-2 mt-sm-0">
                        <label class="form-label small mb-0 text-nowrap" for="isiAlergi">Sebutkan :</label>
                        <input type="text" class="form-control form-control-sm border-info" name="isiAlergi" id="isiAlergi" value="<?= $data->pengkajianResep['isiAlergi'] ?? '' ?>">
                    </div>
                </div>

                <div class="row">
                    <div class="col-sm-6">
                        <label class="form-label fw-bold small text-secondary mb-0 text-nowrap">Dokter :</label>
                        <select name="dokter" id="dokter" class="form-select">
                            <option value="" <?= (empty($data->pengkajianResep['dokter'])) ? 'selected' : '' ?> disabled>-- Pilih Dokter --</option>
                            <?php for ($i = 0; $i < count($data->dokter); $i++) {
                                $selected = (($data->pengkajianResep['dokter'] ?? '') === $data->dokter[$i]["nm_dokter"]) ? 'selected' : '';
                                echo '<option value="' . $data->dokter[$i]["nm_dokter"] . '" ' . $selected . '>' . $data->dokter[$i]["nm_dokter"] . '</option>';
                            } ?>
                        </select>
                    </div>
                    <div class="col-sm-6">
                        <label for="farmasi" class="form-label fw-bold small text-secondary mb-0 text-nowrap">Farmasi</label>
                        <select name="farmasi" id="farmasi" class="form-select">
                            <option value="" <?= (empty($data->pengkajianResep['farmasi'])) ? 'selected' : '' ?> disabled>-- Pilih Farmasi --</option>
                            <?php for ($i = 0; $i < count($data->petugas); $i++) {
                                $selected = (($data->pengkajianResep['farmasi'] ?? '') === $data->petugas[$i]["nama"]) ? 'selected' : '';
                                echo '<option value="' . $data->petugas[$i]["nama"] . '" ' . $selected . '>' . $data->petugas[$i]["nama"] . '</option>';
                            } ?>
                        </select>
                    </div>
                </div>

                <div class="row">
                    <div class="col-sm-6">
                        <label for="perawat" class="form-label fw-bold small text-secondary mb-0 text-nowrap">Perawat</label>
                        <select name="perawat" id="perawat" class="form-select">
                            <option value="" <?= (empty($data->pengkajianResep['perawat'])) ? 'selected' : '' ?> disabled>-- Pilih Perawat --</option>
                            <?php for ($i = 0; $i < count($data->petugas); $i++) {
                                $selected = (($data->pengkajianResep['perawat'] ?? '') === $data->petugas[$i]["nama"]) ? 'selected' : '';
                                echo '<option value="' . $data->petugas[$i]["nama"] . '" ' . $selected . '>' . $data->petugas[$i]["nama"] . '</option>';
                            } ?>
                        </select>
                    </div>
                    <div class="col-sm-6">
                        <label for="pengkajiResep" class="form-label fw-bold small text-secondary mb-0 text-nowrap">Pengkaji Resep</label>
                        <select name="pengkajiResep" id="pengkajiResep" class="form-select">
                            <option value="" <?= (empty($data->pengkajianResep['pengkajiResep'])) ? 'selected' : '' ?> disabled>-- Pilih Pengkaji Resep --</option>
                            <?php for ($i = 0; $i < count($data->petugas); $i++) {
                                $selected = (($data->pengkajianResep['pengkajiResep'] ?? '') === $data->petugas[$i]["nama"]) ? 'selected' : '';
                                echo '<option value="' . $data->petugas[$i]["nama"] . '" ' . $selected . '>' . $data->petugas[$i]["nama"] . '</option>';
                            } ?>
                        </select>
                    </div>
                </div>

                <!-- Tepat identitas pasien (Default: Ya) -->
                <div class="d-flex flex-wrap border border-info rounded p-2 align-items-center mt-2">
                    <label class="form-label fw-bold small text-secondary mb-1 mb-sm-0 me-3 text-nowrap">Tepat identitas pasien :</label>
                    <div class="form-check me-3 mb-1 mb-sm-0">
                        <input class="form-check-input" type="radio" name="tepatIdentitas" id="tepatIdentitasYa" value="Ya" <?= (($data->pengkajianResep["tepatIdentitas"] ?? 'Ya') === "Ya") ? 'checked' : '' ?>>
                        <label class="form-check-label small text-nowrap" for="tepatIdentitasYa">Ya</label>
                    </div>
                    <div class="form-check me-2 mb-1 mb-sm-0">
                        <input class="form-check-input" type="radio" name="tepatIdentitas" id="tepatIdentitasTidak" value="Tidak" <?= (($data->pengkajianResep["tepatIdentitas"] ?? 'Ya') === "Tidak") ? 'checked' : '' ?>>
                        <label class="form-check-label small text-nowrap" for="tepatIdentitasTidak">Tidak</label>
                    </div>
                </div>

                <!-- Tepat obat (Default: Ya) -->
                <div class="d-flex flex-wrap border border-info rounded p-2 align-items-center mt-2">
                    <label class="form-label fw-bold small text-secondary mb-1 mb-sm-0 me-3 text-nowrap">Tepat obat :</label>
                    <div class="form-check me-3 mb-1 mb-sm-0">
                        <input class="form-check-input" type="radio" name="tepatObat" id="tepatObatYa" value="Ya" <?= (($data->pengkajianResep["tepatObat"] ?? 'Ya') === "Ya") ? 'checked' : '' ?>>
                        <label class="form-check-label small text-nowrap" for="tepatObatYa">Ya</label>
                    </div>
                    <div class="form-check me-2 mb-1 mb-sm-0">
                        <input class="form-check-input" type="radio" name="tepatObat" id="tepatObatTidak" value="Tidak" <?= (($data->pengkajianResep["tepatObat"] ?? 'Ya') === "Tidak") ? 'checked' : '' ?>>
                        <label class="form-check-label small text-nowrap" for="tepatObatTidak">Tidak</label>
                    </div>
                </div>

                <!-- Tepat dosis (Default: Ya) -->
                <div class="d-flex flex-wrap border border-info rounded p-2 align-items-center mt-2">
                    <label class="form-label fw-bold small text-secondary mb-1 mb-sm-0 me-3 text-nowrap">Tepat dosis :</label>
                    <div class="form-check me-3 mb-1 mb-sm-0">
                        <input class="form-check-input" type="radio" name="tepatDosis" id="tepatDosisYa" value="Ya" <?= (($data->pengkajianResep["tepatDosis"] ?? 'Ya') === "Ya") ? 'checked' : '' ?>>
                        <label class="form-check-label small text-nowrap" for="tepatDosisYa">Ya</label>
                    </div>
                    <div class="form-check me-2 mb-1 mb-sm-0">
                        <input class="form-check-input" type="radio" name="tepatDosis" id="tepatDosisTidak" value="Tidak" <?= (($data->pengkajianResep["tepatDosis"] ?? 'Ya') === "Tidak") ? 'checked' : '' ?>>
                        <label class="form-check-label small text-nowrap" for="tepatDosisTidak">Tidak</label>
                    </div>
                </div>

                <!-- Tepat Frekuensi (Default: Ya) -->
                <div class="d-flex flex-wrap border border-info rounded p-2 align-items-center mt-2">
                    <label class="form-label fw-bold small text-secondary mb-1 mb-sm-0 me-3 text-nowrap">Tepat Frekuensi :</label>
                    <div class="form-check me-3 mb-1 mb-sm-0">
                        <input class="form-check-input" type="radio" name="tepatFrekuensi" id="tepatFrekuensiYa" value="Ya" <?= (($data->pengkajianResep["tepatFrekuensi"] ?? 'Ya') === "Ya") ? 'checked' : '' ?>>
                        <label class="form-check-label small text-nowrap" for="tepatFrekuensiYa">Ya</label>
                    </div>
                    <div class="form-check me-2 mb-1 mb-sm-0">
                        <input class="form-check-input" type="radio" name="tepatFrekuensi" id="tepatFrekuensiTidak" value="Tidak" <?= (($data->pengkajianResep["tepatFrekuensi"] ?? 'Ya') === "Tidak") ? 'checked' : '' ?>>
                        <label class="form-check-label small text-nowrap" for="tepatFrekuensiTidak">Tidak</label>
                    </div>
                </div>

                <!-- Duplikasi Terapi (Default: Tidak) -->
                <div class="d-flex flex-wrap border border-info rounded p-2 align-items-center mt-2">
                    <label class="form-label fw-bold small text-secondary mb-1 mb-sm-0 me-3 text-nowrap">Duplikasi Terapi :</label>
                    <div class="form-check me-3 mb-1 mb-sm-0">
                        <input class="form-check-input" type="radio" name="duplikasiTerapi" id="duplikasiTerapiYa" value="Ya" <?= (($data->pengkajianResep["duplikasiTerapi"] ?? 'Tidak') === "Ya") ? 'checked' : '' ?>>
                        <label class="form-check-label small text-nowrap" for="duplikasiTerapiYa">Ya</label>
                    </div>
                    <div class="form-check me-2 mb-1 mb-sm-0">
                        <input class="form-check-input" type="radio" name="duplikasiTerapi" id="duplikasiTerapiTidak" value="Tidak" <?= (($data->pengkajianResep["duplikasiTerapi"] ?? 'Tidak') === "Tidak") ? 'checked' : '' ?>>
                        <label class="form-check-label small text-nowrap" for="duplikasiTerapiTidak">Tidak</label>
                    </div>
                </div>

                <!-- Interaksi obat (Default: Tidak) -->
                <div class="d-flex flex-wrap border border-info rounded p-2 align-items-center mt-2">
                    <label class="form-label fw-bold small text-secondary mb-1 mb-sm-0 me-3 text-nowrap">Interaksi obat :</label>
                    <div class="form-check me-3 mb-1 mb-sm-0">
                        <input class="form-check-input" type="radio" name="interaksiObat" id="interaksiObatYa" value="Ya" <?= (($data->pengkajianResep["interaksiObat"] ?? 'Tidak') === "Ya") ? 'checked' : '' ?>>
                        <label class="form-check-label small text-nowrap" for="interaksiObatYa">Ya</label>
                    </div>
                    <div class="form-check me-2 mb-1 mb-sm-0">
                        <input class="form-check-input" type="radio" name="interaksiObat" id="interaksiObatTidak" value="Tidak" <?= (($data->pengkajianResep["interaksiObat"] ?? 'Tidak') === "Tidak") ? 'checked' : '' ?>>
                        <label class="form-check-label small text-nowrap" for="interaksiObatTidak">Tidak</label>
                    </div>
                </div>
                <!-- Tepat cara pemberian obat (Default: Ya) -->
                <div class="d-flex flex-wrap border border-info rounded p-2 align-items-center mt-2">
                    <label class="form-label fw-bold small text-secondary mb-1 mb-sm-0 me-3 text-nowrap">Tepat cara pemberian obat :</label>
                    <div class="form-check me-3 mb-1 mb-sm-0">
                        <input class="form-check-input" type="radio" name="tepatCaraPemberianObat" id="tepatCaraPemberianObatYa" value="Ya" <?= (($data->pengkajianResep["tepatCaraPemberianObat"] ?? 'Ya') === "Ya") ? 'checked' : '' ?>>
                        <label class="form-check-label small text-nowrap" for="tepatCaraPemberianObatYa">Ya</label>
                    </div>
                    <div class="form-check me-2 mb-1 mb-sm-0">
                        <input class="form-check-input" type="radio" name="tepatCaraPemberianObat" id="tepatCaraPemberianObatTidak" value="Tidak" <?= (($data->pengkajianResep["tepatCaraPemberianObat"] ?? 'Ya') === "Tidak") ? 'checked' : '' ?>>
                        <label class="form-check-label small text-nowrap" for="tepatCaraPemberianObatTidak">Tidak</label>
                    </div>
                </div>

                <!-- Tepat Waktu Pemberian (Default: Ya) -->
                <div class="d-flex flex-wrap border border-info rounded p-2 align-items-center mt-2">
                    <label class="form-label fw-bold small text-secondary mb-1 mb-sm-0 me-3 text-nowrap">Tepat Waktu Pemberian :</label>
                    <div class="form-check me-3 mb-1 mb-sm-0">
                        <input class="form-check-input" type="radio" name="tepatWaktuPemberian" id="tepatWaktuPemberianYa" value="Ya" <?= (($data->pengkajianResep["tepatWaktuPemberian"] ?? 'Ya') === "Ya") ? 'checked' : '' ?>>
                        <label class="form-check-label small text-nowrap" for="tepatWaktuPemberianYa">Ya</label>
                    </div>
                    <div class="form-check me-2 mb-1 mb-sm-0">
                        <input class="form-check-input" type="radio" name="tepatWaktuPemberian" id="tepatWaktuPemberianTidak" value="Tidak" <?= (($data->pengkajianResep["tepatWaktuPemberian"] ?? 'Ya') === "Tidak") ? 'checked' : '' ?>>
                        <label class="form-check-label small text-nowrap" for="tepatWaktuPemberianTidak">Tidak</label>
                    </div>
                </div>

            </div>
        </div>


        <div class="col-md-6">

            <div class="alert alert-info" role="alert">


                <div class="row">
                    <div class="col-sm-6">
                        <label class="form-label fw-bold small text-secondary mb-0 text-nowrap">Ruangan :</label>
                        <input type="text" name="ruangan" id="ruangan" class="form-control" value="<?= $data->pengkajianResep['ruangan'] ?? '' ?>">
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label fw-bold small text-secondary mb-0 text-nowrap">Dokter Ranap :</label>
                        <select name="dokterRanap" id="dokterRanap" class="form-select">
                            <option value="" <?= (empty($data->pengkajianResep['dokterRanap'])) ? 'selected' : '' ?> disabled>-- Pilih Dokter --</option>
                            <?php for ($i = 0; $i < count($data->dokter); $i++) {
                                $selected = (($data->pengkajianResep['dokterRanap'] ?? '') === $data->dokter[$i]["nm_dokter"]) ? 'selected' : '';
                                echo '<option value="' . $data->dokter[$i]["nm_dokter"] . '" ' . $selected . '>' . $data->dokter[$i]["nm_dokter"] . '</option>';
                            } ?>
                        </select>
                    </div>
                </div>

                <label class="form-label fw-bold small text-secondary mb-0 text-nowrap">Tindak Lanjut :</label>
                <textarea name="tindaklanjut" id="tindaklanjut" class="form-control"><?= $data->pengkajianResep['tindaklanjut'] ?? '' ?></textarea>


                <hr>

                <!-- Nama pasien (Default: Ya) -->
                <div class="d-flex flex-wrap border border-info rounded p-2 align-items-center mt-2">
                    <label class="form-label fw-bold small text-secondary mb-1 mb-sm-0 me-3 text-nowrap">Nama pasien :</label>
                    <div class="form-check me-3 mb-1 mb-sm-0">
                        <input class="form-check-input" type="radio" name="namaPasien" id="namaPasienYa" value="Ya" <?= (($data->pengkajianResep["namaPasien"] ?? 'Ya') === "Ya") ? 'checked' : '' ?>>
                        <label class="form-check-label small text-nowrap" for="namaPasienYa">Ya</label>
                    </div>
                    <div class="form-check me-2 mb-1 mb-sm-0">
                        <input class="form-check-input" type="radio" name="namaPasien" id="namaPasienTidak" value="Tidak" <?= (($data->pengkajianResep["namaPasien"] ?? 'Ya') === "Tidak") ? 'checked' : '' ?>>
                        <label class="form-check-label small text-nowrap" for="namaPasienTidak">Tidak</label>
                    </div>
                </div>

                <!-- Umur pasien (Default: Ya) -->
                <div class="d-flex flex-wrap border border-info rounded p-2 align-items-center mt-2">
                    <label class="form-label fw-bold small text-secondary mb-1 mb-sm-0 me-3 text-nowrap">Umur pasien :</label>
                    <div class="form-check me-3 mb-1 mb-sm-0">
                        <input class="form-check-input" type="radio" name="umurPasien" id="umurPasienYa" value="Ya" <?= (($data->pengkajianResep["umurPasien"] ?? 'Ya') === "Ya") ? 'checked' : '' ?>>
                        <label class="form-check-label small text-nowrap" for="umurPasienYa">Ya</label>
                    </div>
                    <div class="form-check me-2 mb-1 mb-sm-0">
                        <input class="form-check-input" type="radio" name="umurPasien" id="umurPasienTidak" value="Tidak" <?= (($data->pengkajianResep["umurPasien"] ?? 'Ya') === "Tidak") ? 'checked' : '' ?>>
                        <label class="form-check-label small text-nowrap" for="umurPasienTidak">Tidak</label>
                    </div>
                </div>

                <!-- Jenis kelamin (Default: Ya) -->
                <div class="d-flex flex-wrap border border-info rounded p-2 align-items-center mt-2">
                    <label class="form-label fw-bold small text-secondary mb-1 mb-sm-0 me-3 text-nowrap">Jenis kelamin :</label>
                    <div class="form-check me-3 mb-1 mb-sm-0">
                        <input class="form-check-input" type="radio" name="jenisKelamin" id="jenisKelaminYa" value="Ya" <?= (($data->pengkajianResep["jenisKelamin"] ?? 'Ya') === "Ya") ? 'checked' : '' ?>>
                        <label class="form-check-label small text-nowrap" for="jenisKelaminYa">Ya</label>
                    </div>
                    <div class="form-check me-2 mb-1 mb-sm-0">
                        <input class="form-check-input" type="radio" name="jenisKelamin" id="jenisKelaminTidak" value="Tidak" <?= (($data->pengkajianResep["jenisKelamin"] ?? 'Ya') === "Tidak") ? 'checked' : '' ?>>
                        <label class="form-check-label small text-nowrap" for="jenisKelaminTidak">Tidak</label>
                    </div>
                </div>

                <!-- Berat badan (bila diperlukan) (Default: Ya) -->
                <div class="d-flex flex-wrap border border-info rounded p-2 align-items-center mt-2">
                    <label class="form-label fw-bold small text-secondary mb-1 mb-sm-0 me-3 text-nowrap">Berat badan (bila diperlukan) :</label>
                    <div class="form-check me-3 mb-1 mb-sm-0">
                        <input class="form-check-input" type="radio" name="beratBadan" id="beratBadanYa" value="Ya" <?= (($data->pengkajianResep["beratBadan"] ?? 'Ya') === "Ya") ? 'checked' : '' ?>>
                        <label class="form-check-label small text-nowrap" for="beratBadanYa">Ya</label>
                    </div>
                    <div class="form-check me-2 mb-1 mb-sm-0">
                        <input class="form-check-input" type="radio" name="beratBadan" id="beratBadanTidak" value="Tidak" <?= (($data->pengkajianResep["beratBadan"] ?? 'Ya') === "Tidak") ? 'checked' : '' ?>>
                        <label class="form-check-label small text-nowrap" for="beratBadanTidak">Tidak</label>
                    </div>
                </div>

                <!-- Nama dokter (Default: Ya) -->
                <div class="d-flex flex-wrap border border-info rounded p-2 align-items-center mt-2">
                    <label class="form-label fw-bold small text-secondary mb-1 mb-sm-0 me-3 text-nowrap">Nama dokter :</label>
                    <div class="form-check me-3 mb-1 mb-sm-0">
                        <input class="form-check-input" type="radio" name="namaDokter" id="namaDokterYa" value="Ya" <?= (($data->pengkajianResep["namaDokter"] ?? 'Ya') === "Ya") ? 'checked' : '' ?>>
                        <label class="form-check-label small text-nowrap" for="namaDokterYa">Ya</label>
                    </div>
                    <div class="form-check me-2 mb-1 mb-sm-0">
                        <input class="form-check-input" type="radio" name="namaDokter" id="namaDokterTidak" value="Tidak" <?= (($data->pengkajianResep["namaDokter"] ?? 'Ya') === "Tidak") ? 'checked' : '' ?>>
                        <label class="form-check-label small text-nowrap" for="namaDokterTidak">Tidak</label>
                    </div>
                </div>

                <!-- Paraf dokter (Default: Ya) -->
                <div class="d-flex flex-wrap border border-info rounded p-2 align-items-center mt-2">
                    <label class="form-label fw-bold small text-secondary mb-1 mb-sm-0 me-3 text-nowrap">Paraf dokter :</label>
                    <div class="form-check me-3 mb-1 mb-sm-0">
                        <input class="form-check-input" type="radio" name="parafDokter" id="parafDokterYa" value="Ya" <?= (($data->pengkajianResep["parafDokter"] ?? 'Ya') === "Ya") ? 'checked' : '' ?>>
                        <label class="form-check-label small text-nowrap" for="parafDokterYa">Ya</label>
                    </div>
                    <div class="form-check me-2 mb-1 mb-sm-0">
                        <input class="form-check-input" type="radio" name="parafDokter" id="parafDokterTidak" value="Tidak" <?= (($data->pengkajianResep["parafDokter"] ?? 'Ya') === "Tidak") ? 'checked' : '' ?>>
                        <label class="form-check-label small text-nowrap" for="parafDokterTidak">Tidak</label>
                    </div>
                </div>

                <!-- Tanggal Resep (Default: Ya) -->
                <div class="d-flex flex-wrap border border-info rounded p-2 align-items-center mt-2">
                    <label class="form-label fw-bold small text-secondary mb-1 mb-sm-0 me-3 text-nowrap">Tanggal Resep :</label>
                    <div class="form-check me-3 mb-1 mb-sm-0">
                        <input class="form-check-input" type="radio" name="tanggalResep" id="tanggalResepYa" value="Ya" <?= (($data->pengkajianResep["tanggalResep"] ?? 'Ya') === "Ya") ? 'checked' : '' ?>>
                        <label class="form-check-label small text-nowrap" for="tanggalResepYa">Ya</label>
                    </div>
                    <div class="form-check me-2 mb-1 mb-sm-0">
                        <input class="form-check-input" type="radio" name="tanggalResep" id="tanggalResepTidak" value="Tidak" <?= (($data->pengkajianResep["tanggalResep"] ?? 'Ya') === "Tidak") ? 'checked' : '' ?>>
                        <label class="form-check-label small text-nowrap" for="tanggalResepTidak">Tidak</label>
                    </div>
                </div>

                <!-- Ruangan/Unit Asal Resep (Default: Ya) -->
                <div class="d-flex flex-wrap border border-info rounded p-2 align-items-center mt-2">
                    <label class="form-label fw-bold small text-secondary mb-1 mb-sm-0 me-3 text-nowrap">Ruangan/Unit Asal Resep :</label>
                    <div class="form-check me-3 mb-1 mb-sm-0">
                        <input class="form-check-input" type="radio" name="ruanganUnitAsalResep" id="ruanganUnitAsalResepYa" value="Ya" <?= (($data->pengkajianResep["ruanganUnitAsalResep"] ?? 'Ya') === "Ya") ? 'checked' : '' ?>>
                        <label class="form-check-label small text-nowrap" for="ruanganUnitAsalResepYa">Ya</label>
                    </div>
                    <div class="form-check me-2 mb-1 mb-sm-0">
                        <input class="form-check-input" type="radio" name="ruanganUnitAsalResep" id="ruanganUnitAsalResepTidak" value="Tidak" <?= (($data->pengkajianResep["ruanganUnitAsalResep"] ?? 'Ya') === "Tidak") ? 'checked' : '' ?>>
                        <label class="form-check-label small text-nowrap" for="ruanganUnitAsalResepTidak">Tidak</label>
                    </div>
                </div>

            </div>
        </div>
    </div>
</form>