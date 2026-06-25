<?php
// File: PendaftaranPrestasi.php
require_once 'Pendaftaran.php';

class PendaftaranPrestasi extends Pendaftaran {
    // Properti tambahan spesifik Jalur Prestasi
    private $jenisPrestasi; // Misal: Akademik, Olahraga, Seni
    private $tingkatPrestasi; // Misal: Nasional, Provinsi, Kabupaten

    public function __construct($id_pendaftaran, $nama_calon, $asal_sekolah, $nilai_ujian, $biayaPendaftaranDasar, $jenisPrestasi = null, $tingkatPrestasi = null) {
        parent::__construct($id_pendaftaran, $nama_calon, $asal_sekolah, $nilai_ujian, $biayaPendaftaranDasar);
        $this->jenisPrestasi = $jenisPrestasi;
        $this->tingkatPrestasi = $tingkatPrestasi;
    }

    // Implementasi metode abstrak (Contoh: Jalur prestasi mendapatkan potongan biaya pendaftaran dasar sebesar 50%)
    public function hitungTotalBiaya() {
        $diskon = 0.5 * $this->biayaPendaftaranDasar;
        return $this->biayaPendaftaranDasar - $diskon;
    }

    public function tampilkanInfoJalur() {
        echo "Jalur Pendaftaran: Prestasi<br>";
        echo "Jenis Prestasi: " . $this->jenisPrestasi . "<br>";
        echo "Tingkat Prestasi: " . $this->tingkatPrestasi . "<br>";
    }

    // Metode Query Spesifik untuk mengambil data jalur Prestasi saja
    public static function getDaftarPrestasi($db) {
        $query = "SELECT * FROM tabel_pendaftaran WHERE jalur_pendaftaran = 'Prestasi'";
        $stmt = $db->prepare($query);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>