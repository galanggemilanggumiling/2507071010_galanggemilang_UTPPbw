<?php
session_start();
require_once 'koneksi.php';


if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}


$mode   = (isset($_GET['mode']) && $_GET['mode'] === 'register') ? 'register' : 'login';
$error  = "";
$sukses = "";


if (isset($_POST['register'])) {
    $mode     = 'register';
    $nama     = trim($_POST['nama']);
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($nama) || empty($email) || empty($password)) {
        $error = "Semua kolom registrasi wajib diisi!";
    } elseif (strlen($password) < 6) {
        $error = "Password minimal harus 6 karakter!";
    } else {
        $cek = $conn->prepare("SELECT id FROM users WHERE nama = ?");
        $cek->bind_param("s", $nama);
        $cek->execute();
        $cek->store_result();

        if ($cek->num_rows > 0) {
            $error = "Nama panitia sudah terdaftar, silakan gunakan nama lain.";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (nama, email, password) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $nama, $email, $hashed_password);

            if ($stmt->execute()) {
                $sukses = "Registrasi panitia berhasil! Silakan login menggunakan akun Anda.";
                $mode   = 'login'; 
            } else {
                $error = "Gagal mendaftarkan akun: " . $conn->error;
            }
            $stmt->close();
        }
        $cek->close();
    }
}


if (isset($_POST['login'])) {
    $mode     = 'login';
    $nama     = trim($_POST['nama']);
    $password = $_POST['password'];

    if (empty($nama) || empty($password)) {
        $error = "Nama panitia dan password wajib diisi!";
    } elseif (strlen($password) < 6) {
        $error = "Password minimal 6 karakter!";
    } else {
        $stmt = $conn->prepare("SELECT id, nama, email, password FROM users WHERE nama = ?");
        $stmt->bind_param("s", $nama);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($row = $result->fetch_assoc()) {
            if (password_verify($password, $row['password'])) {
                $_SESSION['user_id']    = $row['id'];
                $_SESSION['user_nama']  = $row['nama'];
                $_SESSION['user_email'] = $row['email'];

                header("Location: dashboard.php");
                exit;
            } else {
                $error = "Password yang Anda masukkan salah!";
            }
        } else {
            $error = "Akun panitia tidak ditemukan!";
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
    <title><?php echo ($mode === 'register') ? 'Registrasi Panitia' : 'Login Panitia'; ?> - <?php echo NAMA_EVENT; ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <div class="brand-title"><?php echo NAMA_EVENT; ?></div>
    <nav>
        <ul>
            <li><a href="auth.php">Login</a></li>
            <li><a href="auth.php?mode=register">Registrasi</a></li>
            <li><a href="https://www.unila.ac.id" target="_blank">Portal Unila</a></li>
        </ul>
    </nav>
</header>

<main>
    <div class="auth-container">
        <?php if ($error != ""): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <?php if ($sukses != ""): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($sukses); ?></div>
        <?php endif; ?>

        <?php if ($mode === 'login'): ?>
            <section class="card">
                <h2>Login Panitia</h2>
                <form action="auth.php" method="POST">
                    <fieldset>
                        <legend>Masuk ke Sistem SIM-EVENT</legend>
                        <div class="form-group">
                            <label for="login_nama">Nama Panitia</label>
                            <input type="text" id="login_nama" name="nama" placeholder="Masukkan nama terdaftar" required>
                        </div>
                        <div class="form-group">
                            <label for="login_password">Password</label>
                            <input type="password" id="login_password" name="password" minlength="6" placeholder="Minimal 6 karakter" required>
                        </div>
                        <button type="submit" name="login" class="btn btn-block">Login Sekarang</button>
                    </fieldset>
                </form>
                <p class="auth-switch">
                    Belum punya akun panitia? <a href="auth.php?mode=register">Daftar di sini</a>
                </p>
            </section>
        <?php else: ?>
            <section class="card">
                <h2>Registrasi Panitia Baru</h2>
                <form action="auth.php?mode=register" method="POST">
                    <fieldset>
                        <legend>Buat Akun Panitia</legend>
                        <div class="form-group">
                            <label for="reg_nama">Nama Panitia (Unik)</label>
                            <input type="text" id="reg_nama" name="nama" placeholder="Contoh: Galang Gemilang" required>
                        </div>
                        <div class="form-group">
                            <label for="reg_email">Email Panitia</label>
                            <input type="email" id="reg_email" name="email" placeholder="panitia@unila.ac.id" required>
                        </div>
                        <div class="form-group">
                            <label for="reg_password">Password</label>
                            <input type="password" id="reg_password" name="password" minlength="6" placeholder="Minimal 6 karakter" required>
                        </div>
                        <button type="submit" name="register" class="btn btn-block">Daftar Akun</button>
                    </fieldset>
                </form>
                <p class="auth-switch">
                    Sudah memiliki akun panitia? <a href="auth.php">Login di sini</a>
                </p>
            </section>
        <?php endif; ?>
    </div>
</main>

<footer>
    <p>&copy; 2026 <?php echo PENYELENGGARA; ?>. Seluruh Hak Cipta Dilindungi.</p>
</footer>

</body>
</html>