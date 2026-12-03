<?php
require 'config/koneksi.php';
if (($_SESSION['role'] ?? '') != 'admin') {
    header("Location: dashboard.php");
    exit;
}
$pesan = "";

// AKSI 1: VERIFIKASI KYC OLEH ADMIN (Update D4_Verifikasi & D1_Pengguna)
if (isset($_POST['aksi_kyc'])) {
    $id_verif = (int) $_POST['id_verifikasi'];
    $id_usr   = (int) $_POST['id_user'];
    $status   = $_POST['aksi_kyc']; // 'verified' atau 'ditolak'

    mysqli_query($conn, "UPDATE d4_verifikasi SET status='$status' WHERE id_verifikasi='$id_verif'");
    $status_user = ($status == 'verified') ? 'verified' : 'belum';
    mysqli_query($conn, "UPDATE d1_pengguna SET status_kyc='$status_user' WHERE id_user='$id_usr'");
    $pesan = "Status KYC pengguna berhasil diperbarui menjadi: " . strtoupper($status);
}

// AKSI 2: BALAS PENGADUAN PENGGUNA (Update D6_Pengaduan)
if (isset($_POST['balas_aduan'])) {
    $id_aduan = (int) $_POST['id_pengaduan'];
    $balasan  = mysqli_real_escape_string($conn, $_POST['balasan_admin']);
    mysqli_query($conn, "UPDATE d6_pengaduan SET balasan_admin='$balasan', status='selesai' WHERE id_pengaduan='$id_aduan'");
    $pesan = "Balasan pengaduan terkirim dan tiket ditutup.";
}

// DATA MONITORING SISTEM (PROSES 18.0)
$tot_saldo = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(saldo) AS total FROM d2_saldo"))['total'] ?? 0;
$tot_user  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM d1_pengguna"))['total'] ?? 0;
$tot_trx   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM d3_transaksi"))['total'] ?? 0;

$q_kyc   = mysqli_query($conn, "SELECT v.*, p.nama, p.email FROM d4_verifikasi v JOIN d1_pengguna p ON v.id_user=p.id_user ORDER BY v.id_verifikasi DESC");
$q_users = mysqli_query($conn, "SELECT p.*, s.saldo FROM d1_pengguna p JOIN d2_saldo s ON p.id_user=s.id_user ORDER BY p.id_user ASC");
$q_aduan = mysqli_query($conn, "SELECT a.*, p.nama FROM d6_pengaduan a JOIN d1_pengguna p ON a.id_user=p.id_user ORDER BY a.id_pengaduan DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Monitoring Admin - RobPay</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="wrapper">
    <?php include 'config/sidebar.php'; ?>
    <div class="main">
        <div class="topbar">
            <div>
                <h3>Monitoring & Administrasi Sistem</h3>
                <span style="font-size:12px; color:#555;">Modul E - Proses 18.0: Monitoring Admin</span>
            </div>
            <span class="badge">ADMIN PANEL</span>
        </div>

        <?php if ($pesan): ?><div class="alert"><?= $pesan ?></div><?php endif; ?>

        <!-- 3 KARTU RINGKASAN SISTEM -->
        <div class="grid-3">
            <div class="card">
                <span style="font-size:12px; color:#555;">Total Dana Sistem (D2_Saldo)</span>
                <h2 style="margin-top:6px;">Rp <?= number_format($tot_saldo, 0, ',', '.') ?></h2>
            </div>
            <div class="card">
                <span style="font-size:12px; color:#555;">Total Akun Terdaftar (D1_Pengguna)</span>
                <h2 style="margin-top:6px;"><?= $tot_user ?> Akun</h2>
            </div>
            <div class="card">
                <span style="font-size:12px; color:#555;">Total Transaksi Berhasil (D3_Transaksi)</span>
                <h2 style="margin-top:6px;"><?= $tot_trx ?> Transaksi</h2>
            </div>
        </div>

        <!-- TABEL 1: PERSETUJUAN KYC -->
        <div class="card">
            <h4>Antrean Verifikasi Identitas KYC (D4_Verifikasi)</h4>
            <table>
                <tr><th>Nama Pengguna</th><th>NIK</th><th>Status</th><th>Aksi Admin</th></tr>
                <?php while ($k = mysqli_fetch_assoc($q_kyc)): ?>
                <tr>
                    <td><?= htmlspecialchars($k['nama']) ?> (<?= $k['email'] ?>)</td>
                    <td><?= htmlspecialchars($k['nik']) ?></td>
                    <td><span class="badge"><?= strtoupper($k['status']) ?></span></td>
                    <td>
                        <?php if ($k['status'] == 'pending'): ?>
                        <form method="POST" style="display:inline;">
                            <input type="hidden" name="id_verifikasi" value="<?= $k['id_verifikasi'] ?>">
                            <input type="hidden" name="id_user" value="<?= $k['id_user'] ?>">
                            <button type="submit" name="aksi_kyc" value="verified" style="margin-top:0; padding:5px 10px;">Setujui</button>
                            <button type="submit" name="aksi_kyc" value="ditolak" class="btn-outline" style="margin-top:0; padding:5px 10px;">Tolak</button>
                        </form>
                        <?php else: ?>
                            <span>Selesai</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>

        <!-- TABEL 2: MONITORING PENGGUNA & SALDO -->
        <div class="card">
            <h4>Monitoring Data Pengguna & Saldo (D1_Pengguna + D2_Saldo)</h4>
            <table>
                <tr><th>ID</th><th>Nama</th><th>No. HP</th><th>Role</th><th>KYC</th><th>Saldo Aktif</th></tr>
                <?php while ($u = mysqli_fetch_assoc($q_users)): ?>
                <tr>
                    <td>#<?= $u['id_user'] ?></td>
                    <td><?= htmlspecialchars($u['nama']) ?></td>
                    <td><?= $u['no_hp'] ?></td>
                    <td><?= strtoupper($u['role']) ?></td>
                    <td><span class="badge"><?= strtoupper($u['status_kyc']) ?></span></td>
                    <td>Rp <?= number_format($u['saldo'], 0, ',', '.') ?></td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>

        <!-- TABEL 3: PENYELESAIAN PENGADUAN -->
        <div class="card">
            <h4>Tiket Pengaduan Pengguna (D6_Pengaduan)</h4>
            <table>
                <tr><th>Pengirim</th><th>Keluhan</th><th>Status</th><th>Tanggapan Admin</th></tr>
                <?php while ($a = mysqli_fetch_assoc($q_aduan)): ?>
                <tr>
                    <td><?= htmlspecialchars($a['nama']) ?></td>
                    <td><?= htmlspecialchars($a['pesan']) ?></td>
                    <td><span class="badge"><?= strtoupper($a['status']) ?></span></td>
                    <td>
                        <?php if ($a['status'] == 'terbuka'): ?>
                        <form method="POST" style="display:flex; gap:8px;">
                            <input type="hidden" name="id_pengaduan" value="<?= $a['id_pengaduan'] ?>">
                            <input type="text" name="balasan_admin" required placeholder="Tulis balasan..." style="margin:0;">
                            <button type="submit" name="balas_aduan" style="margin:0; padding:6px 12px;">Kirim</button>
                        </form>
                        <?php else: ?>
                            <?= htmlspecialchars($a['balasan_admin']) ?>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>
</div>
</body>
</html>