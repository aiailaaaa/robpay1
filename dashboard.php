<?php
require 'config/koneksi.php';
$id = $_SESSION['id_user'] ?? 0;
$u  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM d1_pengguna WHERE id_user='$id'"));
// Ambil 3 transaksi terakhir sebagai info notifikasi aktivitas terbaru
$notif = mysqli_query($conn, "SELECT * FROM d3_transaksi WHERE id_pengirim='$id' OR id_penerima='$id' ORDER BY id_transaksi DESC LIMIT 3");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - RobPay</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="wrapper">
    <?php include 'config/sidebar.php'; ?>
    <div class="main">
        <div class="topbar">
            <div>
                <h3>Selamat Datang, <?= htmlspecialchars($u['nama']) ?></h3>
                <span style="font-size:12px; color:#555;">Peran: <strong><?= strtoupper($u['role']) ?></strong> | No. Rek: <?= $u['no_hp'] ?></span>
            </div>
            <div style="display:flex; align-items:center; gap:14px;">
                <span class="badge">KYC: <?= strtoupper($u['status_kyc']) ?></span>
                <!-- Ikon Lonceng Notifikasi Sederhana -->
                <a href="riwayat.php" title="Notifikasi Transaksi">
                    <svg width="20" height="20" fill="none" stroke="#111" stroke-width="1.8" viewBox="0 0 24 24"><path d="M18 8A6 6 0 006 8c0 7-3 9-3 9h18s-3-2-3-9M13.73 21a2 2 0 01-3.46 0"/></svg>
                </a>
            </div>
        </div>

        <div class="grid-3">
            <div class="card">
                <span style="font-size:12px; color:#555;">Saldo Aktif (D2_Saldo)</span>
                <h2 style="margin-top:6px;">Rp <?= number_format($saldo, 0, ',', '.') ?></h2>
            </div>
            <div class="card">
                <span style="font-size:12px; color:#555;">Status Verifikasi (Proses 3.0)</span>
                <h3 style="margin-top:8px;"><?= ucfirst($u['status_kyc']) ?></h3>
            </div>
            <div class="card">
                <span style="font-size:12px; color:#555;">Aksi Cepat</span>
                <div style="margin-top:8px;">
                    <?php if ($u['role'] == 'admin'): ?>
                        <a href="admin.php" class="btn" style="margin-top:0;">Buka Monitoring Admin</a>
                    <?php else: ?>
                        <a href="transaksi.php" class="btn" style="margin-top:0;">Top-Up / Transfer</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="card">
            <h4>Notifikasi Aktivitas Terakhir</h4>
            <table>
                <tr><th>Jenis</th><th>Nominal</th><th>Keterangan</th><th>Waktu</th></tr>
                <?php while ($n = mysqli_fetch_assoc($notif)): ?>
                <tr>
                    <td><span class="badge"><?= strtoupper($n['jenis']) ?></span></td>
                    <td>Rp <?= number_format($n['nominal'], 0, ',', '.') ?></td>
                    <td><?= htmlspecialchars($n['keterangan']) ?></td>
                    <td><?= $n['tanggal'] ?></td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>
</div>
</body>
</html>