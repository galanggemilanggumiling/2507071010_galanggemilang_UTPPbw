<?php
session_start();
require_once 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: auth.php");
    exit;
}

$error = "";

if (isset($_POST['simpan'])) {
    $kode_tiket    = trim($_POST['kode_tiket']);
    $nama_peserta  = trim($_POST['nama_peserta']);
    $instansi      = trim($_POST['instansi']);
    $jumlah_tiket  = (int)$_POST['jumlah_tiket'];
    $jenis_peserta = isset($_POST['jenis_peserta']) ? $_POST['jenis_peserta'] : '';
    $fasilitas_arr = isset($_POST['fasilitas']) ? $_POST['fasilitas'] : [];
    $tanggal_daftar = $_POST['tanggal_daftar'];
    $jam_sesi      = $_POST['jam_sesi'];

    if (empty($kode_tiket) || empty($nama_peserta) || empty($instansi) || $jumlah_tiket < 1 || empty($jenis_peserta) || empty($tanggal_daftar) || empty($jam_sesi)) {
        $error = "Harap lengkapi semua kolom yang wajib diisi!";
    } else {
        $fasilitas = !empty($fasilitas_arr) ? implode(", ", $fasilitas_arr) : "Tidak Ada";

        $stmt = $conn->prepare("INSERT INTO peserta_event (kode_tiket, nama_peserta, instansi, jumlah_tiket, jenis_peserta, fasilitas, tanggal_daftar, jam_sesi) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssissss", $kode_tiket, $nama_peserta, $instansi, $jumlah_tiket, $jenis_peserta, $fasilitas, $tanggal_daftar, $jam_sesi);

        if ($stmt->execute()) {
            header("Location: index.php?status=tambah_sukses");
            exit;
        } else {
            $error = "Gagal menyimpan data peserta: " . $conn->error;
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Peserta - <?php echo NAMA_EVENT; ?></title>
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
            <li><a href="logout.php">Logout (<?php echo htmlspecialchars($_SESSION['user_nama']); ?>)</a></li>
        </ul>
    </nav>
</header>

<main>
    <?php if ($error != ""): ?>
        <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <section class="card">
        <h2>Form Pendaftaran Peserta Baru</h2>
        <form action="tambah.php" method="POST">
            <fieldset>
                <legend>Identitas &amp; Detail Tiket Peserta</legend>

                <!-- Input Hidden Nama Panitia Pencatat -->
                <input type="hidden" name="panitia_pencatat" value="<?php echo htmlspecialchars($_SESSION['user_nama']); ?>">

                <div class="form-grid">
                    <div class="form-group">
                        <label for="kode_tiket">Kode Tiket</label>
                        <input type="text" id="kode_tiket" name="kode_tiket" list="saran_tiket" placeholder="Pilih atau ketik kode tiket" required>
                        <datalist id="saran_tiket">
                            <option value="EVT-VIP-01">
                            <option value="EVT-VIP-02">
                            <option value="EVT-REG-01">
                            <option value="EVT-REG-02">
                            <option value="EVT-MHS-01">
                        </datalist>
                    </div>

                    <div class="form-group">
                        <label for="nama_peserta">Nama Lengkap Peserta</label>
                        <input type="text" id="nama_peserta" name="nama_peserta" placeholder="Masukkan nama peserta" required>
                    </div>

                    <div class="form-group">
                        <label for="instansi">Instansi / Asal Kampus</label>
                        <select id="instansi" name="instansi" required>
                            <option value="">-- Pilih Instansi --</option>
                            <?php foreach ($daftar_instansi as $inst): ?>
                                <option value="<?php echo htmlspecialchars($inst); ?>"><?php echo htmlspecialchars($inst); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="jumlah_tiket">Jumlah Tiket</label>
                        <input type="number" id="jumlah_tiket" name="jumlah_tiket" min="1" max="10" value="1" required>
                    </div>

                    <div class="form-group">
                        <label for="tanggal_daftar">Tanggal Daftar</label>
                        <input type="date" id="tanggal_daftar" name="tanggal_daftar" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="jam_sesi">Jam Sesi</label>
                        <input type="time" id="jam_sesi" name="jam_sesi" value="08:30" required>
                    </div>

                    <div class="form-group">
                        <label>Jenis Peserta</label>
                        <div class="option-group">
                            <label><input type="radio" name="jenis_peserta" value="Mahasiswa" required> Mahasiswa</label>
                            <label><input type="radio" name="jenis_peserta" value="Umum" required> Umum</label>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Fasilitas Tambahan</label>
                        <div class="option-group">
                            <label><input type="checkbox" name="fasilitas[]" value="Sertifikat Cetak"> Sertifikat Cetak</label>
                            <label><input type="checkbox" name="fasilitas[]" value="Modul Workshop"> Modul Workshop</label>
                            <label><input type="checkbox" name="fasilitas[]" value="Makan Siang"> Makan Siang</label>
                        </div>
                    </div>
                </div>

                <button type="submit" name="simpan" class="btn">Simpan Data Peserta</button>
                <a href="index.php" class="btn btn-secondary">Batal</a>
            </fieldset>
        </form>
    </section>
</main>

<footer>
    <p>&copy; 2026 <?php echo PENYELENGGARA; ?></p>
</footer>

</body>
</html>