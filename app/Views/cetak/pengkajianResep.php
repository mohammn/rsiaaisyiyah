<?php

/** @var object $data */

?>
<!DOCTYPE html>
<html lang="en">
<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.3/css/bootstrap.min.css">

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<style>
    body {
        margin: 0;
        padding: 0;
        background-color: #FFFFFF;
        /* Light gray background for visual separation */
        font: 10pt "Tahoma";

        font-family: "Times New Roman", Times, serif;
    }

    .page {
        width: 21cm;
        /* A4 width */
        min-height: 33cm;
        /* A4 height */
        padding: 1cm 1cm 1cm 2cm;
        /* Example padding for content */
        margin: 0.3cm auto;
        /* Center pages and add margin between them */
        border: 1px #D3D3D3 solid;
        /* Light border for page effect */
        border-radius: 5px;
        /* Rounded corners */
        background: white;
        box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
        /* Subtle shadow */
    }

    .parent-ol>li::marker {
        font-weight: bold;
    }

    /* Reset font-weight for any nested ordered lists */
    .parent-ol ol>li::marker {
        font-weight: bold;
    }

    .parent-ol ol ol>li::marker {
        font-weight: normal;
    }

    .subpage {
        padding: 0cm;
        /* Inner padding for subpage content */
        /* Add other styling for content within the page */
        text-align: justify;
    }

    @page {
        size: 210mm 330mm;
        /* Set default page size for printing */
        margin: 0;
        /* Remove default print margins */
    }

    @media print {

        body,
        .book {
            width: initial;
            height: initial;
        }

        .page {
            margin: 0;
            /* Remove margins in print mode */
            border: initial;
            border-radius: initial;
            width: initial;
            min-height: initial;
            box-shadow: initial;
            background: initial;
            /* page-break-after: always; */
            /* Force a page break after each .page div */
        }

        .page:not(:last-child) {
            page-break-after: always;
            break-after: page;
            /* Standar CSS modern, ada baiknya ditulis berdampingan */
        }
    }


    .tabel td,
    .tabel th {
        padding: 1mm;
    }

    td img {
        margin: auto;
    }

    .bodyTtd {
        display: flex;
        justify-content: center;
        align-items: center;
        margin: 0;
        background-color: #f0f0f0;
    }

    .signature-container {
        border: 1px solid #ccc;
        background-color: #fff;
        padding: 10px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    .tempatTtd {
        border: 1px solid #000;
        background-color: #fff;
        cursor: crosshair;
    }

    .controls {
        margin-top: 10px;
        text-align: center;
    }

    .tombol {
        padding: 8px 15px;
        margin: 0 5px;
        cursor: pointer;
    }
</style>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Obat Pulang</title>

    <link rel="icon" type="image/x-icon" href="<?= base_url() ?>public/assets/img/rsiaaisyiyahicon.ico">
</head>

<body>
    <div class="book">
        <div class="page">
            <div class="subpage">
                <div class="position-relative text-center my-2 min-height-logo">
                    <!-- Gambar/Logo di Kiri (Melayang) -->
                    <img src="<?= base_url() ?>public/assets/img/logorsiaaisyiyah.png"
                        alt="Logo RSIA Aisyiyah"
                        class="position-absolute start-0 top-50 translate-middle-y"
                        style="width: 80px; height: auto;">

                    <!-- Teks Judul (Benar-benar Center di Tengah Layar) -->
                    <div class="fw-bold px-5">
                        <div style="font-size: 14pt;">RUMAH SAKIT IBU DAN ANAK ‘AISYIYAH</div>
                        <div style="font-size: 11pt; font-weight: normal;">
                            Jl. Letnan Ramli No. 21 Bangkalan Telp. (031) 3095354 / 082302229161 <br>
                            Email : aisyiyah.rsia@gmail.com
                        </div>
                    </div>
                </div>
                <hr>
                <br>
                <table class="table table-sm table-borderless">
                    <tr>
                        <td>Nama Pasien</td>
                        <td>: <?= $data->pasien['nm_pasien'] ?></td>
                        <td>Tanggal Resep</td>
                        <td>: <?= $data->pengkajianResep['tglinput'] ?></td>
                    </tr>
                    <tr>
                        <td>No. Rekam Medis</td>
                        <td>: <?= $data->pasien['no_rkm_medis'] ?></td>
                        <td>Ruangan/Poli</td>
                        <td>: <?= $data->pengkajianResep['ruangan'] ?></td>
                    </tr>
                    <tr>
                        <td>Tanggal lahir</td>
                        <td>: <?= $data->pasien['tgl_lahir'] ?></td>
                        <td>Nama Dokter</td>
                        <td>: <?= $data->pengkajianResep['dokter'] ?></td>
                    </tr>
                    <tr>
                        <td>
                            <b>Alergi Obat</b>
                        </td>
                        <td colspan="3">
                            : <?= $data->pengkajianResep['alergi'] === 'ya' ? 'Ya, Sebutkan : ' . $data->pengkajianResep['isiAlergi'] : 'Tidak' ?>
                        </td>
                    </tr>
                </table>


                <div class="row">
                    <div class="col-12 text-center">
                        <h6 class="fw-bold">Resep Obat Rawat Inap</h6>
                        <hr>
                    </div>
                    <div class="col-6">
                        <table class="table table-bordered table-sm">
                            <thead>
                                <tr>
                                    <th>Nama Obat</th>
                                    <th>Jumlah</th>
                                    <th>Aturan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php for ($i = 0; $i < count($data->pemberianObat); $i++) :
                                ?>
                                    <tr>
                                        <td><?= $data->pemberianObat[$i]['nama_brng'] ?></td>
                                        <td><?= $data->pemberianObat[$i]['jml'] ?></td>
                                        <td>-</td>
                                    </tr>
                                <?php endfor; ?>
                            </tbody>
                        </table>

                        <h5>SIMM</h5>


                        Paraf Dokter Pembuat Resep
                        <div id="dokter1"></div>
                        <?= $data->pengkajianResep["dokterRanap"] ?>
                    </div>
                    <div class="col-6">
                        <table class="table table-bordered table-sm">
                            <thead>
                                <tr>
                                    <th>A. Telaah Resep</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Tepat identitas Pasien</td>
                                    <td><?= $data->pengkajianResep['tepatIdentitas'] ?></td>
                                </tr>
                                <tr>
                                    <td>Tepat obat</td>
                                    <td><?= $data->pengkajianResep['tepatObat'] ?></td>
                                </tr>
                                <tr>
                                    <td>Tepat dosis</td>
                                    <td><?= $data->pengkajianResep['tepatDosis'] ?></td>
                                </tr>
                                <tr>
                                    <td>Tepat frekuensi</td>
                                    <td><?= $data->pengkajianResep['tepatFrekuensi'] ?></td>
                                </tr>
                                <tr>
                                    <td>Duplikasi terapi</td>
                                    <td><?= $data->pengkajianResep['duplikasiTerapi'] ?></td>
                                </tr>
                                <tr>
                                    <td>Interaksi obat</td>
                                    <td><?= $data->pengkajianResep['interaksiObat'] ?></td>
                                </tr>
                                <tr>
                                    <td>Tepat cara pemberian obat</td>
                                    <td><?= $data->pengkajianResep['tepatCaraPemberianObat'] ?></td>
                                </tr>
                                <tr>
                                    <td>Tepat waktu pemberian</td>
                                    <td><?= $data->pengkajianResep['tepatWaktuPemberian'] ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 text-center">
                        <h6 class="fw-bold">Resep Obat Pulang</h6>
                        <hr>
                    </div>
                    <div class="col-6">
                        <table class="table table-bordered table-sm">
                            <thead>
                                <tr>
                                    <th>Nama Obat</th>
                                    <th>Jumlah</th>
                                    <th>Aturan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php for ($i = 0; $i < count($data->resepPulang); $i++) : ?>
                                    <tr>
                                        <td><?= $data->resepPulang[$i]['nama_brng'] ?></td>
                                        <td><?= $data->resepPulang[$i]['jml_barang'] ?></td>
                                        <td><?= $data->resepPulang[$i]['dosis'] ?></td>
                                    </tr>
                                <?php endfor; ?>
                            </tbody>
                        </table>


                        Paraf Dokter Pembuat Resep
                        <div id="dokter2"></div>
                        <?= $data->pengkajianResep["dokter"] ?>
                    </div>
                    <div class="col-6">
                        <table class="table table-bordered table-sm">
                            <thead>
                                <tr>
                                    <th>B. Pengkajian Administratif</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Nama pasien</td>
                                    <td><?= $data->pengkajianResep['namaPasien'] ?? '' ?></td>
                                </tr>
                                <tr>
                                    <td>Umur pasien</td>
                                    <td><?= $data->pengkajianResep['umurPasien'] ?? '' ?></td>
                                </tr>
                                <tr>
                                    <td>Jenis kelamin</td>
                                    <td><?= $data->pengkajianResep['jenisKelamin'] ?? '' ?></td>
                                </tr>
                                <tr>
                                    <td>Berat badan (bila diperlukan)</td>
                                    <td><?= $data->pengkajianResep['beratBadan'] ?? '' ?></td>
                                </tr>
                                <tr>
                                    <td>Nama dokter</td>
                                    <td><?= $data->pengkajianResep['namaDokter'] ?? '' ?></td>
                                </tr>
                                <tr>
                                    <td>Paraf dokter</td>
                                    <td><?= $data->pengkajianResep['parafDokter'] ?? '' ?></td>
                                </tr>
                                <tr>
                                    <td>Tanggal Resep</td>
                                    <td><?= $data->pengkajianResep['tanggalResep'] ?? '' ?></td>
                                </tr>
                                <tr>
                                    <td>Ruangan/Unit Asal Resep</td>
                                    <td><?= $data->pengkajianResep['ruanganUnitAsalResep'] ?? '' ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="col-6">
                    <b>Tindak Lanjut : </b> <?= $data->pengkajianResep['tindaklanjut'] ?>
                </div>

                <hr>

                <div class="row text-center mt-1">
                    <div class="col-12 text-end">
                        Bangkalan, <?= $data->pengkajianResep['tglTtd'] ?>
                    </div>
                    <table class="table table-borderless">
                        <tr class="text-center" style="margin:auto;">
                            <td>
                                Petugas Farmasi
                                <br>
                                <div id="qrFarmasi" class="pt-2"></div>
                                <br>
                                (<?= $data->pengkajianResep["farmasi"] ?> )
                            </td>
                            <td>
                                Perawat/Bidan
                                <br>
                                <div id="qrPerawat" class="pt-2"></div>
                                <br>
                                (<?= $data->pengkajianResep["perawat"] ?> )
                            </td>
                            <td>
                                Pengkajian Resep
                                <br>
                                <div id="qrPengkajiResep" class="pt-2"></div>
                                <br>
                                (<?= $data->pengkajianResep["pengkajiResep"] ?> )
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>

<script src="https://cdn.jsdelivr.net/npm/davidshimjs-qrcodejs/qrcode.min.js"></script>
<script>
    // Create a new QRCode instance
    var qrcode = new QRCode(document.getElementById("dokter1"), {
        width: 50, // Set the width of the QR code
        height: 50, // Set the height of the QR code
        colorDark: "#000000", // Color of the dark modules (e.g., black squares)
        colorLight: "#ffffff", // Color of the light modules (e.g., white spaces)
        correctLevel: QRCode.CorrectLevel.L // Error correction level (L, M, Q, H)
    });
    // Generate the QR code with the desired content
    qrcode.makeCode("ttd <?= $data->pengkajianResep["dokterRanap"] ?> pengkajian resep No Rwt <?= $data->pengkajianResep["noRawat"] ?>"); // Replace with your desired text or URL

    var qrcode = new QRCode(document.getElementById("dokter2"), {
        width: 50, // Set the width of the QR code
        height: 50, // Set the height of the QR code
        colorDark: "#000000", // Color of the dark modules (e.g., black squares)
        colorLight: "#ffffff", // Color of the light modules (e.g., white spaces)
        correctLevel: QRCode.CorrectLevel.L // Error correction level (L, M, Q, H)
    });
    // Generate the QR code with the desired content
    qrcode.makeCode("ttd <?= $data->pengkajianResep["dokter"] ?> pengkajian resep No Rwt <?= $data->pengkajianResep["noRawat"] ?>"); // Replace with your desired text or URL

    var qrcode = new QRCode(document.getElementById("qrFarmasi"), {
        width: 100, // Set the width of the QR code
        height: 100, // Set the height of the QR code
        colorDark: "#000000", // Color of the dark modules (e.g., black squares)
        colorLight: "#ffffff", // Color of the light modules (e.g., white spaces)
        correctLevel: QRCode.CorrectLevel.L // Error correction level (L, M, Q, H)
    });
    // Generate the QR code with the desired content
    qrcode.makeCode("ttd oleh <?= $data->pengkajianResep["farmasi"] ?> untuk pengkajian resep No Rawat : <?= $data->pengkajianResep["noRawat"] ?>"); // Replace with your desired text or URL

    var qrcode = new QRCode(document.getElementById("qrPerawat"), {
        width: 100, // Set the width of the QR code
        height: 100, // Set the height of the QR code
        colorDark: "#000000", // Color of the dark modules (e.g., black squares)
        colorLight: "#ffffff", // Color of the light modules (e.g., white spaces)
        correctLevel: QRCode.CorrectLevel.L // Error correction level (L, M, Q, H)
    });
    // Generate the QR code with the desired content
    qrcode.makeCode("Di ttd oleh <?= $data->pengkajianResep["perawat"] ?> untuk pengkajian resep No Rawat : <?= $data->pengkajianResep["noRawat"] ?>"); // Replace with your desired text or URL

    var qrcode = new QRCode(document.getElementById("qrPengkajiResep"), {
        width: 100, // Set the width of the QR code
        height: 100, // Set the height of the QR code
        colorDark: "#000000", // Color of the dark modules (e.g., black squares)
        colorLight: "#ffffff", // Color of the light modules (e.g., white spaces)
        correctLevel: QRCode.CorrectLevel.L // Error correction level (L, M, Q, H)
    });
    // Generate the QR code with the desired content
    qrcode.makeCode("Di ttd oleh <?= $data->pengkajianResep["pengkajiResep"] ?> untuk pengkajian resep No Rawat : <?= $data->pengkajianResep["noRawat"] ?>"); // Replace with your desired text or URL


    //========================================================
</script>

</html>