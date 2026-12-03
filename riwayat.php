<?php
require 'config/koneksi.php';
$id = $_SESSION['id_user'] ?? 0;
$role = $_SESSION['role'] ?? 'user';
$pesan = "";

// PROSES 20.0: PENGELOLAAN PENGADUAN (User mengirim laporan ke D6_Pengaduan)
if (isset($_POST['kirim_pengaduan'])) {
    $isi = mysqli_real_escape_string($conn, $_POST['pesan']);
    mysqli_query($conn, "INSERT INTO d6_pengaduan (id_user, pesan) VALUES ('$id', '$isi')");
    $pesan = "Laporan pengaduan berhasil dikirim ke Admin (Proses 20.0).";
}

// BALAS PENGADUAN DARI HALAMAN RIWAYAT (Jika diakses oleh Admin)
if (isset($_POST['balas_aduan']) && $role == 'admin') {
    $id_aduan = (int) $_POST['id_pengaduan'];
    $balasan  = mysqli_real_escape_string($conn, $_POST['balasan_admin']);
    mysqli_query($conn, "UPDATE d6_pengaduan SET balasan_admin='$balasan', status='selesai' WHERE id_pengaduan='$id_aduan'");
    $pesan = "Balasan pengaduan terkirim dan status tiket diperbarui menjadi Selesai.";
}

// PROSES 19.0: RIWAYAT TRANSAKSI (Ambil dari D3_Transaksi)
if ($role == 'admin') {
    $q_trx   = mysqli_query($conn, "SELECT * FROM d3_transaksi ORDER BY id_transaksi DESC");
    $q_aduan = mysqli_query($conn, "SELECT a.*, p.nama FROM d6_pengaduan a JOIN d1_pengguna p ON a.id_user=p.id_user ORDER BY a.id_pengaduan DESC");
} else {
    $q_trx   = mysqli_query($conn, "SELECT * FROM d3_transaksi WHERE id_pengirim='$id' OR id_penerima='$id' ORDER BY id_transaksi DESC");
    $q_aduan = mysqli_query($conn, "SELECT * FROM d6_pengaduan WHERE id_user='$id' ORDER BY id_pengaduan DESC");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat & Pengaduan - RobPay</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="wrapper">
    <?php include 'config/sidebar.php'; ?>
    <div class="main">
        <div class="topbar">
            <h3>Riwayat Transaksi & Pengaduan</h3>
            <span class="badge">Modul E (Proses 19.0 & 20.0)</span>
        </div>

        <?php if ($pesan): ?><div class="alert"><?= $pesan ?></div><?php endif; ?>

        <!-- PROSES 19.0: RIWAYAT TRANSAKSI -->
        <div class="card">
            <h4>Riwayat Transaksi (D3_Transaksi)</h4>
            <span class="dfd-tag">Proses 19.0: Menampilkan catatan arus dana masuk dan keluar</span>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Jenis</th>
                    <th>Nominal</th>
                    <th>Keterangan</th>
                    <th>Status</th>
                    <th>Waktu</th>
                </tr>
                <?php while ($t = mysqli_fetch_assoc($q_trx)): ?>
                <tr>
                    <td>#<?= $t['id_transaksi'] ?></td>
                    <td><span class="badge"><?= strtoupper($t['jenis']) ?></span></td>
                    <td>Rp <?= number_format($t['nominal'], 0, ',', '.') ?></td>
                    <td><?= htmlspecialchars($t['keterangan']) ?></td>
                    <td><?= $t['status'] ?></td>
                    <td><?= $t['tanggal'] ?></td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>

        <!-- PROSES 20.0: PENGELOLAAN PENGADUAN -->
        <?php if ($role == 'admin'): ?>
        <div class="card">
            <h4>Daftar Seluruh Pengaduan Masuk (D6_Pengaduan)</h4>
            <span class="dfd-tag">Proses 20.0: Monitoring & Tanggapan Keluhan Pengguna</span>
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
        <?php else: ?>
        <div class="grid-2">
            <div class="card">
                <h4>Kirim Pengaduan Baru</h4>
                <span class="dfd-tag">Proses 20.0: Simpan laporan ke D6_Pengaduan</span>
                <form method="POST">
                    <label>Detail Keluhan / Kendala Transaksi</label>
                    <textarea name="pesan" rows="4" required placeholder="Tuliskan ID transaksi dan kendala Anda..."></textarea>
                    <button type="submit" name="kirim_pengaduan">Kirim Laporan</button>
                </form>
            </div>

            <div class="card">
                <h4>Status Pengaduan Saya</h4>
                <table>
                    <tr><th>Pesan</th><th>Balasan Admin</th><th>Status</th></tr>
                    <?php while ($a = mysqli_fetch_assoc($q_aduan)): ?>
                    <tr>
                        <td><?= htmlspecialchars($a['pesan']) ?></td>
                        <td><?= $a['balasan_admin'] ? htmlspecialchars($a['balasan_admin']) : '<em>Menunggu respon</em>' ?></td>
                        <td><span class="badge"><?= strtoupper($a['status']) ?></span></td>
                    </tr>
                    <?php endwhile; ?>
                </table>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>
</body>
</html>