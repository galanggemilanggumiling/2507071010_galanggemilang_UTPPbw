<?php
session_start();
require_once 'koneksi.php';


if (!isset($_SESSION['user_id'])) {
    header("Location: auth.php");
    exit;
}


$cari            = isset($_GET['cari']) ? trim($_GET['cari']) : '';
$filter_instansi = isset($_GET['filter_instansi']) ? trim($_GET['filter_instansi']) : '';
$filter_jenis    = isset($_GET['filter_jenis']) ? trim($_GET['filter_jenis']) : '';


$sql    = "SELECT * FROM peserta_event WHERE 1=1";
$params = [];
$types  = "";

if ($cari !== "") {
    $sql .= " AND (kode_tiket LIKE ? OR nama_peserta LIKE ? OR fasilitas LIKE ?)";
    $keyword = "%" . $cari . "%";
    $params[] = $keyword;
    $params[] = $keyword;
    $params[] = $keyword;
    $types .= "sss";
}

if ($filter_instansi !== "") {
    $sql .= " AND instansi = ?";
    $params[] = $filter_instansi;
    $types .= "s";
}

if ($filter_jenis !== "") {
    $sql .= " AND jenis_peserta = ?";
    $params[] = $filter_jenis;
    $types .= "s";
}

$sql .= " ORDER BY id DESC";

$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Peserta Event - <?php echo NAMA_EVENT; ?></title>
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
    <?php if (isset($_GET['status'])): ?>
        <?php if ($_GET['status'] == 'tambah_sukses'): ?>
            <div class="alert alert-success">Data peserta baru berhasil ditambahkan!</div>
        <?php elseif ($_GET['status'] == 'edit_sukses'): ?>
            <div class="alert alert-success">Data peserta berhasil diperbarui!</div>
        <?php elseif ($_GET['status'] == 'hapus_sukses'): ?>
            <div class="alert alert-success">Data peserta berhasil dihapus!</div>
        <?php endif; ?>
    <?php endif; ?>

    <section class="card">
        <h2>Daftar Peserta Terdaftar</h2>
        <p>Kelola data peserta seminar dan workshop melalui tabel di bawah ini.</p>

        <!-- Form Pencarian & Filter Bonus dengan Method GET -->
        <form action="index.php" method="GET" class="filter-bar">
            <div class="form-group">
                <label for="cari">Cari Kode / Nama / Fasilitas</label>
                <input type="search" id="cari" name="cari" value="<?php echo htmlspecialchars($cari); ?>" placeholder="Ketik kata kunci...">
            </div>

            <div class="form-group">
                <label for="filter_instansi">Filter Instansi</label>
                <select id="filter_instansi" name="filter_instansi">
                    <option value="">-- Semua Instansi --</option>
                    <?php foreach ($daftar_instansi as $inst): ?>
                        <option value="<?php echo htmlspecialchars($inst); ?>" <?php echo ($filter_instansi === $inst) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($inst); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="filter_jenis">Filter Jenis Peserta</label>
                <select id="filter_jenis" name="filter_jenis">
                    <option value="">-- Semua Jenis --</option>
                    <option value="Mahasiswa" <?php echo ($filter_jenis === 'Mahasiswa') ? 'selected' : ''; ?>>Mahasiswa</option>
                    <option value="Umum" <?php echo ($filter_jenis === 'Umum') ? 'selected' : ''; ?>>Umum</option>
                </select>
            </div>

            <div>
                <button type="submit" class="btn">Cari / Filter</button>
                <a href="index.php" class="btn btn-secondary">Reset</a>
                <a href="tambah.php" class="btn">+ Tambah Peserta</a>
            </div>
        </form>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Tiket</th>
                    <th>Nama Peserta</th>
                    <th>Instansi</th>
                    <th>Tiket</th>
                    <th>Jenis</th>
                    <th>Fasilitas Tambahan</th>
                    <th>Tanggal &amp; Jam Sesi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?php echo nomorUrutOtomatis(); ?></td>
                            <td><strong><?php echo htmlspecialchars($row['kode_tiket']); ?></strong></td>
                            <td><?php echo htmlspecialchars($row['nama_peserta']); ?></td>
                            <td><?php echo htmlspecialchars($row['instansi']); ?></td>
                            <td><?php echo (int)$row['jumlah_tiket']; ?></td>
                            <td><?php echo htmlspecialchars($row['jenis_peserta']); ?></td>
                            <td><?php echo htmlspecialchars($row['fasilitas']); ?></td>
                            <td><?php echo htmlspecialchars($row['tanggal_daftar']) . " (" . substr($row['jam_sesi'], 0, 5) . ")"; ?></td>
                            <td>
                                <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-sm">Edit</a>
                                <a href="hapus.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm">Hapus</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="9" class="table-note">Data peserta tidak ditemukan.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </section>

    <aside>
        <span>Butuh melihat jadwal rundown dan ketentuan ulang acara?</span>
        <a href="dashboard.php#aturan-acara">Kembali ke Rundown &amp; Aturan &rarr;</a>
    </aside>
</main>

<footer>
    <p>&copy; 2026 <?php echo PENYELENGGARA; ?></p>
</footer>

</body>
</html>