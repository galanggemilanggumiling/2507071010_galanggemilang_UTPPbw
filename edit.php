<?php
session_start();
require_once 'koneksi.php';


if (!isset($_SESSION['user_id'])) {
    header("Location: auth.php");
    exit;
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = (int)$_GET['id'];
$error = "";


$stmt = $conn->prepare("SELECT * FROM peserta_event WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();
$stmt->close();

if (!$data) {
    header("Location: index.php");
    exit;
}


$fasilitas_lama = explode(", ", $data['fasilitas']);

if (isset($_POST['update'])) {
    $kode_tiket     = trim($_POST['kode_tiket']);
    $nama_peserta   = trim($_POST['nama_peserta']);
    $instansi       = trim($_POST['instansi']);
    $jumlah_tiket   = (int)$_POST['jumlah_tiket'];
    $jenis_peserta  = isset($_POST['jenis_peserta']) ? $_POST['jenis_peserta'] : '';
    $fasilitas_arr  = isset($_POST['fasilitas']) ? $_POST['fasilitas'] : [];
    $tanggal_daftar = $_POST['tanggal_daftar'];
    $jam_sesi       = $_POST['jam_sesi'];

    if (empty($kode_tiket) || empty($nama_peserta) || empty($instansi) || $jumlah_tiket < 1 || empty($jenis_peserta) || empty($tanggal_daftar) || empty($jam_sesi)) {
        $error = "Semua kolom wajib diisi!";
    } else {
        $fasilitas = !empty($fasilitas_arr) ? implode(", ", $fasilitas_arr) : "Tidak Ada";

        $upd = $conn->prepare("UPDATE peserta_event SET kode_tiket = ?, nama_peserta = ?, instansi = ?, jumlah_tiket = ?, jenis_peserta = ?, fasilitas = ?, tanggal_daftar = ?, jam_sesi = ? WHERE id = ?");
        $upd->bind_param("sssissssi", $kode_tiket, $nama_peserta, $instansi, $jumlah_tiket, $jenis_peserta, $fasilitas, $tanggal_daftar, $jam_sesi, $id);

        if ($upd->execute()) {
            header("Location: index.php?status=edit_sukses");
            exit;
        } else {
            $error = "Gagal memperbarui data: " . $conn->error;
        }
        $upd->close();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Peserta - <?php echo NAMA_EVENT; ?></title>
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
        <h2>Edit Data Peserta</h2>
        <form action="edit.php?id=<?php echo $id; ?>" method="POST">
            <fieldset>
                <legend>Perbarui Data Peserta #<?php echo $id; ?></legend>

                <input type="hidden" name="panitia_pencatat" value="<?php echo htmlspecialchars($_SESSION['user_nama']); ?>">

                <div class="form-grid">
                    <div class="form-group">
                        <label for="kode_tiket">Kode Tiket</label>
                        <input type="text" id="kode_tiket" name="kode_tiket" list="saran_tiket" value="<?php echo htmlspecialchars($data['kode_tiket']); ?>" required>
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
                        <input type="text" id="nama_peserta" name="nama_peserta" value="<?php echo htmlspecialchars($data['nama_peserta']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="instansi">Instansi / Asal Kampus</label>
                        <select id="instansi" name="instansi" required>
                            <option value="">-- Pilih Instansi --</option>
                            <?php foreach ($daftar_instansi as $inst): ?>
                                <option value="<?php echo htmlspecialchars($inst); ?>" <?php echo ($data['instansi'] === $inst) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($inst); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="jumlah_tiket">Jumlah Tiket</label>
                        <input type="number" id="jumlah_tiket" name="jumlah_tiket" min="1" max="10" value="<?php echo (int)$data['jumlah_tiket']; ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="tanggal_daftar">Tanggal Daftar</label>
                        <input type="date" id="tanggal_daftar" name="tanggal_daftar" value="<?php echo htmlspecialchars($data['tanggal_daftar']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="jam_sesi">Jam Sesi</label>
                        <input type="time" id="jam_sesi" name="jam_sesi" value="<?php echo substr($data['jam_sesi'], 0, 5); ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Jenis Peserta</label>
                        <div class="option-group">
                            <label><input type="radio" name="jenis_peserta" value="Mahasiswa" <?php echo ($data['jenis_peserta'] === 'Mahasiswa') ? 'checked' : ''; ?> required> Mahasiswa</label>
                            <label><input type="radio" name="jenis_peserta" value="Umum" <?php echo ($data['jenis_peserta'] === 'Umum') ? 'checked' : ''; ?> required> Umum</label>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Fasilitas Tambahan</label>
                        <div class="option-group">
                            <label><input type="checkbox" name="fasilitas[]" value="Sertifikat Cetak" <?php echo in_array("Sertifikat Cetak", $fasilitas_lama) ? 'checked' : ''; ?>> Sertifikat Cetak</label>
                            <label><input type="checkbox" name="fasilitas[]" value="Modul Workshop" <?php echo in_array("Modul Workshop", $fasilitas_lama) ? 'checked' : ''; ?>> Modul Workshop</label>
                            <label><input type="checkbox" name="fasilitas[]" value="Makan Siang" <?php echo in_array("Makan Siang", $fasilitas_lama) ? 'checked' : ''; ?>> Makan Siang</label>
                        </div>
                    </div>
                </div>

                <button type="submit" name="update" class="btn">Simpan Perubahan</button>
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