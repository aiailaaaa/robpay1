<?php
require 'config/koneksi.php';
$pesan = "";

// PROSES 1.0: REGISTRASI AKUN BARU (Simpan ke D1_Pengguna & buat D2_Saldo = 0)
if (isset($_POST['register'])) {
    $nama  = mysqli_real_escape_string($conn, $_POST['nama']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $no_hp = mysqli_real_escape_string($conn, $_POST['no_hp']);
    $pass  = mysqli_real_escape_string($conn, $_POST['password']);

    $cek = mysqli_query($conn, "SELECT id_user FROM d1_pengguna WHERE email='$email' OR no_hp='$no_hp'");
    if (mysqli_num_rows($cek) > 0) {
        $pesan = "Email atau Nomor HP sudah terdaftar.";
    } else {
        mysqli_query($conn, "INSERT INTO d1_pengguna (nama, email, no_hp, password, role) VALUES ('$nama', '$email', '$no_hp', '$pass', 'user')");
        $id_baru = mysqli_insert_id($conn);
        mysqli_query($conn, "INSERT INTO d2_saldo (id_user, saldo) VALUES ('$id_baru', 0)");
        $pesan = "Registrasi berhasil (Proses 1.0). Silakan login.";
    }
}

// PROSES 2.0: LOGIN PENGGUNA
if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass  = mysqli_real_escape_string($conn, $_POST['password']);

    $q = mysqli_query($conn, "SELECT * FROM d1_pengguna WHERE email='$email' AND password='$pass'");
    if ($user = mysqli_fetch_assoc($q)) {
        $_SESSION['id_user'] = $user['id_user'];
        $_SESSION['nama']    = $user['nama'];
        $_SESSION['role']    = $user['role'];
        header("Location: dashboard.php");
        exit;
    } else {
        $pesan = "Email atau password salah.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Masuk - RobPay</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div style="max-width: 820px; margin: 50px auto; padding: 0 20px;">
    <a href="index.php" style="font-size: 13px;">&larr; Kembali ke Beranda</a>
    <?php if ($pesan): ?><div class="alert" style="margin-top:12px;"><?= $pesan ?></div><?php endif; ?>

    <div class="grid-2" style="margin-top: 16px;">
        <!-- FORM LOGIN (PROSES 2.0) -->
        <div class="card">
            <h3>Masuk Akun</h3>
            <span class="dfd-tag">Modul A - Proses 2.0: Login Pengguna</span>
            <form method="POST">
                <label>Email</label>
                <input type="email" name="email" required placeholder="budi@mail.com">
                <label>Password</label>
                <input type="password" name="password" required placeholder="123456">
                <button type="submit" name="login" style="width:100%;">Masuk</button>
            </form>

            <div style="margin-top: 20px; padding-top: 14px; border-top: 1px solid #E5E5E5; font-size: 12px;">
                <strong>Akun Pengujian Cepat (Password: 123456):</strong><br>
                - User (Verified): <code>budi@mail.com</code><br>
                - User (Belum KYC): <code>siti@mail.com</code><br>
                - Merchant: <code>merchant@robpay.id</code><br>
                - Admin: <code>admin@robpay.id</code>
            </div>
        </div>

        <!-- FORM REGISTRASI (PROSES 1.0) -->
        <div class="card">
            <h3>Daftar Pengguna Baru</h3>
            <span class="dfd-tag">Modul A - Proses 1.0: Registrasi Akun</span>
            <form method="POST">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" required>
                <label>Email</label>
                <input type="email" name="email" required>
                <label>Nomor HP (Rekening RobPay)</label>
                <input type="text" name="no_hp" required placeholder="0812...">
                <label>Password</label>
                <input type="password" name="password" required>
                <button type="submit" name="register" class="btn-outline" style="width:100%;">Daftar Sekarang</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>