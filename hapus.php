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


$stmt = $conn->prepare("SELECT id, kode_tiket, nama_peserta, instansi FROM peserta_event WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();
$stmt->close();

if (!$data) {
    header("Location: index.php");
    exit;
}


if (isset($_POST['konfirmasi_hapus'])) {
    $del = $conn->prepare("DELETE FROM peserta_event WHERE id = ?");
    $del->bind_param("i", $id);
    if ($del->execute()) {
        header("Location: index.php?status=hapus_sukses");
        exit;
    }
    $del->close();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Hapus Peserta - <?php echo NAMA_EVENT; ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <div class="brand-title"><?php echo NAMA_EVENT; ?></div>
    <nav>
        <ul>
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="index.php">Data Peserta</a></li>
            <li><a href="logout.php">Logout (<?php echo htmlspecialchars($_SESSION['user_nama']); ?>)</a></li>
        </ul>
    </nav>
</header>

<main>
    <section class="card">
        <h2>Konfirmasi Penghapusan Data Peserta</h2>
        <div class="alert alert-error">
            Apakah Anda yakin ingin menghapus data peserta berikut? Tindakan ini tidak dapat dibatalkan.
        </div>

        <p><strong>Kode Tiket:</strong> <?php echo htmlspecialchars($data['kode_tiket']); ?></p>
        <p><strong>Nama Peserta:</strong> <?php echo htmlspecialchars($data['nama_peserta']); ?></p>
        <p><strong>Instansi:</strong> <?php echo htmlspecialchars($data['instansi']); ?></p>
        <br>

        <form action="hapus.php?id=<?php echo $id; ?>" method="POST">
            <button type="submit" name="konfirmasi_hapus" class="btn btn-danger">Ya, Hapus Data</button>
            <a href="index.php" class="btn btn-secondary">Batal</a>
        </form>
    </section>
</main>

<footer>
    <p>&copy; 2026 <?php echo PENYELENGGARA; ?></p>
</footer>

</body>
</html>