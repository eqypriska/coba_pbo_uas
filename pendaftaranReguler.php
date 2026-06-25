<?php
// File: PendaftaranReguler.php
require_once 'Pendaftaran.php';

class PendaftaranReguler extends Pendaftaran {
    // Properti tambahan spesifik Jalur Reguler
    private $pilihanProdi;
    private $lokasiKampus;

    // Constructor yang memanggil constructor parent (Pendaftaran) dan menginisialisasi properti baru
    public function __construct($id_pendaftaran, $nama_calon, $asal_sekolah, $nilai_ujian, $biayaPendaftaranDasar, $pilihanProdi = null, $lokasiKampus = null) {
        parent::__construct($id_pendaftaran, $nama_calon, $asal_sekolah, $nilai_ujian, $biayaPendaftaranDasar);
        $this->pilihanProdi = $pilihanProdi;
        $this->lokasiKampus = $lokasiKampus;
    }

    // Implementasi metode abstrak untuk menghitung biaya (Contoh: Reguler ada tambahan biaya gedung 500.000)
    public function hitungTotalBiaya() {
        $biayaGedung = 500000;
        return $this->biayaPendaftaranDasar + $biayaGedung;
    }

    // Implementasi metode abstrak untuk menampilkan info jalur
    public function tampilkanInfoJalur() {
        echo "Jalur Pendaftaran: Reguler<br>";
        echo "Pilihan Prodi: " . $this->pilihanProdi . "<br>";
        echo "Lokasi Kampus: " . $this->lokasiKampus . "<br>";
    }

    // Metode Query Spesifik untuk mengambil data jalur Reguler saja
    public static function getDaftarReguler($db) {
        $query = "SELECT * FROM tabel_pendaftaran WHERE jalur_pendaftaran = 'Reguler'";
        $stmt = $db->prepare($query);
        $stmt->execute();
        
        // Mengembalikan data dalam bentuk array objek
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>