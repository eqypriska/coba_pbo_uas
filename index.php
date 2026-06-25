<?php
// 1. Import file koneksi dan semua class yang dibutuhkan
require_once 'koneksi/database.php';
require_once 'PendaftaranReguler.php';
require_once 'PendaftaranPrestasi.php';
require_once 'PendaftaranKedinasan.php';

// 2. Inisialisasi Koneksi Database
$database = new Database();
$db = $database->getConnection();

// 3. Mengambil data dari database menggunakan Metode Query Spesifik (Tahap 4)
$dataReguler   = PendaftaranReguler::getDaftarReguler($db);
$dataPrestasi  = PendaftaranPrestasi::getDaftarPrestasi($db);
$dataKedinasan = PendaftaranKedinasan::getDaftarKedinasan($db);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pendaftaran Mahasiswa Baru</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background-color: #f4f6f9; color: #333; }
        h1 { text-align: center; color: #2c3e50; }
        h2 { color: #2980b9; margin-top: 30px; border-bottom: 2px solid #2980b9; padding-bottom: 5px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; background: #fff; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #34495e; color: white; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        .info-jalur { font-size: 0.9em; color: #555; line-height: 1.4; }
        .total-biaya { font-weight: bold; color: #27ae60; }
    </style>
</head>
<body>

    <h1>Panel Administrasi Pendaftaran Mahasiswa Baru</h1>

    <h2>1. Jalur Pendaftaran: Reguler</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Calon</th>
                <th>Asal Sekolah</th>
                <th>Nilai Ujian</th>
                <th>Info Spesifik Jalur</th>
                <th>Total Biaya</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($dataReguler)): ?>
                <tr><td colspan="6" style="text-align:center;">Tidak ada data jalur Reguler.</td></tr>
            <?php else: ?>
                <?php foreach ($dataReguler as $row): 
                    // Instansiasi objek konkrit untuk memanfaatkan Polimorfisme
                    $objReguler = new PendaftaranReguler(
                        $row['id_pendaftaran'], $row['nama_calon'], $row['asal_sekolah'], 
                        $row['nilai_ujian'], $row['biaya_pendaftaran_dasar'], 
                        $row['pilihan_prodi'], $row['lokasi_kampus']
                    );
                ?>
                    <tr>
                        <td><?= htmlspecialchars($objReguler->getIdPendaftaran()); ?></td>
                        <td><?= htmlspecialchars($objReguler->getNamaCalon()); ?></td>
                        <td><?= htmlspecialchars($objReguler->getAsalSekolah()); ?></td>
                        <td><?= htmlspecialchars($objReguler->getNilaiUjian()); ?></td>
                        <td class="info-jalur">
                            <?php 
                            // Memanfaatkan metode polimorfik untuk mencetak atribut unik
                            $objReguler->tampilkanInfoJalur(); 
                            ?>
                        </td>
                        <td class="total-biaya">
                            Rp <?= number_format($objReguler->hitungTotalBiaya(), 0, ',', '.'); ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>


    <h2>2. Jalur Pendaftaran: Prestasi</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Calon</th>
                <th>Asal Sekolah</th>
                <th>Nilai Ujian</th>
                <th>Info Spesifik Jalur</th>
                <th>Total Biaya</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($dataPrestasi)): ?>
                <tr><td colspan="6" style="text-align:center;">Tidak ada data jalur Prestasi.</td></tr>
            <?php else: ?>
                <?php foreach ($dataPrestasi as $row): 
                    // Instansiasi objek konkrit untuk memanfaatkan Polimorfisme
                    $objPrestasi = new PendaftaranPrestasi(
                        $row['id_pendaftaran'], $row['nama_calon'], $row['asal_sekolah'], 
                        $row['nilai_ujian'], $row['biaya_pendaftaran_dasar'], 
                        $row['jenis_prestasi'], $row['tingkat_prestasi']
                    );
                ?>
                    <tr>
                        <td><?= htmlspecialchars($objPrestasi->getIdPendaftaran()); ?></td>
                        <td><?= htmlspecialchars($objPrestasi->getNamaCalon()); ?></td>
                        <td><?= htmlspecialchars($objPrestasi->getAsalSekolah()); ?></td>
                        <td><?= htmlspecialchars($objPrestasi->getNilaiUjian()); ?></td>
                        <td class="info-jalur">
                            <?php 
                            // Memanfaatkan metode polimorfik untuk mencetak atribut unik
                            $objPrestasi->tampilkanInfoJalur(); 
                            ?>
                        </td>
                        <td class="total-biaya">
                            Rp <?= number_format($objPrestasi->hitungTotalBiaya(), 0, ',', '.'); ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>


    <h2>3. Jalur Pendaftaran: Kedinasan</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Calon</th>
                <th>Asal Sekolah</th>
                <th>Nilai Ujian</th>
                <th>Info Spesifik Jalur</th>
                <th>Total Biaya</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($dataKedinasan)): ?>
                <tr><td colspan="6" style="text-align:center;">Tidak ada data jalur Kedinasan.</td></tr>
            <?php else: ?>
                <?php foreach ($dataKedinasan as $row): 
                    // Instansiasi objek konkrit untuk memanfaatkan Polimorfisme
                    $objKedinasan = new PendaftaranKedinasan(
                        $row['id_pendaftaran'], $row['nama_calon'], $row['asal_sekolah'], 
                        $row['nilai_ujian'], $row['biaya_pendaftaran_dasar'], 
                        $row['sk_ikatan_dinas'], $row['instansi_sponsor']
                    );
                ?>
                    <tr>
                        <td><?= htmlspecialchars($objKedinasan->getIdPendaftaran()); ?></td>
                        <td><?= htmlspecialchars($objKedinasan->getNamaCalon()); ?></td>
                        <td><?= htmlspecialchars($objKedinasan->getAsalSekolah()); ?></td>
                        <td><?= htmlspecialchars($objKedinasan->getNilaiUjian()); ?></td>
                        <td class="info-jalur">
                            <?php 
                            // Memanfaatkan metode polimorfik untuk mencetak atribut unik
                            $objKedinasan->tampilkanInfoJalur(); 
                            ?>
                        </td>
                        <td class="total-biaya">
                            Rp <?= number_format($objKedinasan->hitungTotalBiaya(), 0, ',', '.'); ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

</body>
</html>