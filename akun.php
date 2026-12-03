<?php
require 'config/koneksi.php';
$id = $_SESSION['id_user'] ?? 0;
$pesan = "";

// PROSES 4.0: PENGELOLAAN PROFIL (Update D1_Pengguna)
if (isset($_POST['update_profil'])) {
    $nama  = mysqli_real_escape_string($conn, $_POST['nama']);
    $no_hp = mysqli_real_escape_string($conn, $_POST['no_hp']);
    mysqli_query($conn, "UPDATE d1_pengguna SET nama='$nama', no_hp='$no_hp' WHERE id_user='$id'");
    $_SESSION['nama'] = $nama;
    $pesan = "Profil berhasil diperbarui (Proses 4.0).";
}

// PROSES 3.0: VERIFIKASI IDENTITAS KYC (Simpan ke D4_Verifikasi & update status D1_Pengguna)
if (isset($_POST['ajukan_kyc'])) {
    $nik = mysqli_real_escape_string($conn, $_POST['nik']);
    mysqli_query($conn, "INSERT INTO d4_verifikasi (id_user, nik, status) VALUES ('$id', '$nik', 'pending')");
    mysqli_query($conn, "UPDATE d1_pengguna SET status_kyc='pending' WHERE id_user='$id'");
    $pesan = "Pengajuan KYC terkirim ke Admin (Proses 3.0).";
}

$u = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM d1_pengguna WHERE id_user='$id'"));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil & KYC - RobPay</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="wrapper">
    <?php include 'config/sidebar.php'; ?>
    <div class="main">
        <div class="topbar">
            <h3>Manajemen Akun</h3>
            <span class="badge">Modul A</span>
        </div>
        <?php if ($pesan): ?><div class="alert"><?= $pesan ?></div><?php endif; ?>

        <div class="grid-2">
            <!-- PROSES 4.0 -->
            <div class="card">
                <h4>Pengelolaan Profil</h4>
                <span class="dfd-tag">Proses 4.0: Update Data ke D1_Pengguna</span>
                <form method="POST">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama" value="<?= htmlspecialchars($u['nama']) ?>" required>
                    <label>Nomor HP (Rekening)</label>
                    <input type="text" name="no_hp" value="<?= htmlspecialchars($u['no_hp']) ?>" required>
                    <label>Email (Tidak dapat diubah)</label>
                    <input type="text" value="<?= htmlspecialchars($u['email']) ?>" disabled>
                    <button type="submit" name="update_profil">Simpan Perubahan</button>
                </form>
            </div>

            <!-- PROSES 3.0 -->
            <div class="card">
                <h4>Verifikasi Identitas (KYC)</h4>
                <span class="dfd-tag">Proses 3.0: Kirim Dokumen ke D4_Verifikasi</span>
                <p style="margin-bottom: 12px;">Status saat ini: <span class="badge"><?= strtoupper($u['status_kyc']) ?></span></p>

                <?php if ($u['status_kyc'] == 'belum'): ?>
                <form method="POST">
                    <label>Nomor Induk Kependudukan (NIK 16 Digit)</label>
                    <input type="text" name="nik" required placeholder="3202xxxxxxxxxxxx">
                    <button type="submit" name="ajukan_kyc">Ajukan Verifikasi KYC</button>
                </form>
                <?php else: ?>
                    <p style="color:#555;">Pengajuan KYC Anda sedang diproses atau sudah diverifikasi oleh Admin.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
</body>
</html>