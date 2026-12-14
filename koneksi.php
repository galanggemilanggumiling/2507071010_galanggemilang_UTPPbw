<?php
date_default_timezone_set('Asia/Jakarta');

$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_uap_simevent";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// 1. Konstanta (PHP Dasar)
define("NAMA_EVENT", "SIM-EVENT HMJ Ilmu Komputer");
define("PENYELENGGARA", "Himpunan Mahasiswa Jurusan Ilmu Komputer - Unila");

// 2. Tipe Data Array untuk Daftar Instansi & Sesi Workshop
$daftar_instansi = [
    "Universitas Lampung",
    "Institut Teknologi Sumatera",
    "Politeknik Negeri Lampung",
    "Universitas Teknokrat Indonesia",
    "Institut Informatika dan Bisnis Darmajaya",
    "Umum / Instansi Lainnya"
];

$daftar_sesi = [
    "Seminar Nasional AI",
    "Workshop Web Modern",
    "Workshop Keamanan Siber",
    "Kompetisi UI/UX"
];

// 3. Fungsi Kustom dengan Variable Scope GLOBAL
function getBannerEvent() {
    global $daftar_sesi;
    $jumlah_sesi = count($daftar_sesi);
    return NAMA_EVENT . " (" . $jumlah_sesi . " Rangkaian Kegiatan Utama)";
}

// 4. Fungsi Kustom dengan Variable Scope STATIC (Nomor Urut Otomatis Tabel)
function nomorUrutOtomatis() {
    static $nomor = 0;
    $nomor++;
    return $nomor;
}
?>