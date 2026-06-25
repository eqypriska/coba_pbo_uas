<?php
// File: PendaftaranKedinasan.php
require_once 'Pendaftaran.php';

class PendaftaranKedinasan extends Pendaftaran {
    // Properti tambahan spesifik Jalur Kedinasan
    private $skIkatanDinas;
    private $instansiSponsor; // Misal: Kemenkeu, BUMN, Pemprov

    public function __construct($id_pendaftaran, $nama_calon, $asal_sekolah, $nilai_ujian, $biayaPendaftaranDasar, $skIkatanDinas = null, $instansiSponsor = null) {
        parent::__construct($id_pendaftaran, $nama_calon, $asal_sekolah, $nilai_ujian, $biayaPendaftaranDasar);
        $this->skIkatanDinas = $skIkatanDinas;
        $this->instansiSponsor = $instansiSponsor;
    }

    // Implementasi metode abstrak (Contoh: Jalur kedinasan gratis biaya pendaftaran karena ditanggung sponsor)
    public function hitungTotalBiaya() {
    return $this->biayaPendaftaranDasar * 1.25;
    }

    public function tampilkanInfoJalur() {
        echo "Jalur Pendaftaran: Kedinasan<br>";
        echo "No SK Ikatan Dinas: " . $this->skIkatanDinas . "<br>";
        echo "Instansi Sponsor: " . $this->instansiSponsor . "<br>";
    }

    // Metode Query Spesifik untuk mengambil data jalur Kedinasan saja
    public static function getDaftarKedinasan($db) {
        $query = "SELECT * FROM tabel_pendaftaran WHERE jalur_pendaftaran = 'Kedinasan'";
        $stmt = $db->prepare($query);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>