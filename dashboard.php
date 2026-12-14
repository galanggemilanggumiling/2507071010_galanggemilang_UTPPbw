<?php
session_start();
require_once 'koneksi.php';

// Proteksi Session: Redirect ke auth.php jika belum login
if (!isset($_SESSION['user_id'])) {
    header("Location: auth.php");
    exit;
}

// Ambil statistik ringkasan dari tabel peserta_event
$query_total = mysqli_query($conn, "SELECT COUNT(*) AS total_pendaftar, COALESCE(SUM(jumlah_tiket), 0) AS total_tiket FROM peserta_event");
$stat = mysqli_fetch_assoc($query_total);

$query_mhs = mysqli_query($conn, "SELECT COUNT(*) AS total_mhs FROM peserta_event WHERE jenis_peserta = 'Mahasiswa'");
$stat_mhs = mysqli_fetch_assoc($query_mhs);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Panitia - <?php echo NAMA_EVENT; ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <div class="brand-title"><?php echo NAMA_EVENT; ?></div>
    <nav>
        <ul>
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="index.php">Data Peserta</a></li>
            <li><a href="tambah.php">Tambah Peserta</a></li>
            <li><a href="#aturan-acara">Aturan Acara</a></li>
            <li><a href="logout.php">Logout (<?php echo htmlspecialchars($_SESSION['user_nama']); ?>)</a></li>
        </ul>
    </nav>
</header>

<main>
    <!-- Hero Banner dengan Tag img -->
    <section id="hero-banner" class="card">
        <img src="assets/logo-event.png" alt="Logo Banner SIM-EVENT HMJ Ilmu Komputer" width="110" height="110">
        <div>
            <h1>Selamat Datang, <?php echo htmlspecialchars($_SESSION['user_nama']); ?>!</h1>
            <p><?php echo getBannerEvent(); ?></p>
            <p>Penyelenggara: <strong><?php echo PENYELENGGARA; ?></strong></p>
        </div>
    </section>

    <!-- Kartu Ringkasan dengan Position Relative & Badge Absolute -->
    <section class="stats-grid">
        <div class="stat-card">
            <span class="badge-status">Aktif</span>
            <h3>Total Pendaftar</h3>
            <p class="stat-number"><?php echo $stat['total_pendaftar']; ?> Orang</p>
        </div>
        <div class="stat-card">
            <span class="badge-status">Terkonfirmasi</span>
            <h3>Total Tiket Terjual</h3>
            <p class="stat-number"><?php echo $stat['total_tiket']; ?> Tiket</p>
        </div>
        <div class="stat-card">
            <span class="badge-status">Kategori</span>
            <h3>Peserta Mahasiswa</h3>
            <p class="stat-number"><?php echo $stat_mhs['total_mhs']; ?> Orang</p>
        </div>
    </section>

    <!-- Kotak Ketentuan Acara (Float Left & Clear Both) -->
    <div class="info-wrapper">
        <article id="aturan-acara" class="card">
            <h2>Alur Registrasi Ulang & Ketentuan Acara</h2>
            <ol class="styled-list">
                <li>Peserta hadir di lokasi minimal 30 menit sebelum sesi dimulai.</li>
                <li>Menunjukkan Kode Tiket (contoh: EVT-VIP-01 atau EVT-REG-02) kepada panitia.</li>
                <li>Verifikasi identitas mahasiswa/umum sesuai data pendaftaran.</li>
                <li>Pengambilan fasilitas tambahan (Sertifikat Cetak, Modul, & Kupon Makan Siang).</li>
            </ol>
        </article>

        <article class="card sesi-box">
            <h2>Daftar Sesi Workshop & Seminar</h2>
            <ul class="styled-list">
                <?php foreach ($daftar_sesi as $sesi): ?>
                    <li><?php echo htmlspecialchars($sesi); ?></li>
                <?php endforeach; ?>
            </ul>
        </article>
        <div class="clear-fix"></div>
    </div>

    <!-- Tabel Rundown Acara dengan Colspan & Rowspan -->
    <section class="card">
        <h2>Tabel Rundown Kegiatan SIM-EVENT</h2>
        <table>
            <thead>
                <tr>
                    <th rowspan="2">Hari</th>
                    <th colspan="2">Jadwal Kegiatan</th>
                    <th rowspan="2">Lokasi</th>
                </tr>
                <tr>
                    <th>Sesi Pagi</th>
                    <th>Sesi Siang</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Hari ke-1</td>
                    <td>Seminar Nasional AI</td>
                    <td>Workshop Web Modern</td>
                    <td>Aula Gedung G</td>
                </tr>
                <tr>
                    <td>Hari ke-2</td>
                    <td>Workshop Keamanan Siber</td>
                    <td>Kompetisi UI/UX</td>
                    <td>Lab Komputer 1 &amp; 2</td>
                </tr>
                <tr>
                    <td colspan="4" class="table-note">
                        Catatan: Peserta wajib melakukan registrasi ulang 30 menit sebelum sesi dimulai
                    </td>
                </tr>
            </tbody>
        </table>
    </section>

    <!-- Aside & External Link -->
    <aside>
        <span>Informasi resmi kampus dan kalender akademik Universitas Lampung:</span>
        <a href="https://www.unila.ac.id" target="_blank">Kunjungi Website Resmi Unila &rarr;</a>
    </aside>
</main>

<footer>
    <p>&copy; 2026 <?php echo PENYELENGGARA; ?> | Sistem Manajemen Event & Pendaftaran Peserta</p>
</footer>

</body>
</html>