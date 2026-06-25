<?php
// File: Pendaftaran.php

abstract class Pendaftaran {
    // Properti Terenkapsulasi (Protected)
    // Dipetakan dari kolom tabel database
    protected $id_pendaftaran;
    protected $nama_calon;
    protected $asal_sekolah;
    protected $nilai_ujian;
    protected $biayaPendaftaranDasar;

    // Constructor untuk inisialisasi properti saat objek dibuat (dari data database)
    public function __construct($id_pendaftaran, $nama_calon, $asal_sekolah, $nilai_ujian, $biayaPendaftaranDasar) {
        $this->id_pendaftaran = $id_pendaftaran;
        $this->nama_calon = $nama_calon;
        $this->asal_sekolah = $asal_sekolah;
        $this->nilai_ujian = $nilai_ujian;
        $this->biayaPendaftaranDasar = $biayaPendaftaranDasar;
    }

    // --- Metode Abstrak (Wajib diimplementasikan oleh class turunan) ---
    
    /**
     * Menghitung total biaya pendaftaran berdasarkan jalur tertentu
     * @return float/int
     */
    abstract public function hitungTotalBiaya();

    /**
     * Menampilkan informasi spesifik mengenai jalur pendaftaran
     * @return void
     */
    abstract public function tampilkanInfoJalur();
    
    // --- Getter dan Setter (Opsional, untuk mengakses properti protected jika diperlukan) ---
    public function getIdPendaftaran() { return $this->id_pendaftaran; }
    public function getNamaCalon() { return $this->nama_calon; }
    public function getAsalSekolah() { return $this->asal_sekolah; }
    public function getNilaiUjian() { return $this->nilai_ujian; }
    public function getBiayaPendaftaranDasar() { return $this->biayaPendaftaranDasar; }
}
?>