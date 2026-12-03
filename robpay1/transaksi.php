<?php
require 'config/koneksi.php';
$id = $_SESSION['id_user'] ?? 0;
$pesan = "";

// =========================================================================
// MODUL B: PENGELOLAAN TOP-UP (Proses 5.0, 6.0, 7.0, 8.0)
// =========================================================================
if (isset($_POST['submit_topup'])) {
    // 5.0 Permintaan Top-Up & 6.0 Validasi Pembayaran Bank/Gateway
    $nominal = (float) $_POST['nominal_topup'];
    $metode  = mysqli_real_escape_string($conn, $_POST['metode']);

    if ($nominal >= 10000) {
        // 7.0 Penambahan Saldo ke D2_Saldo
        mysqli_query($conn, "UPDATE d2_saldo SET saldo = saldo + $nominal WHERE id_user = '$id'");
        // Catat ke D3_Transaksi & 8.0 Notifikasi Top-Up
        mysqli_query($conn, "INSERT INTO d3_transaksi (id_penerima, jenis, nominal, keterangan) VALUES ('$id', 'topup', '$nominal', 'Top-Up via $metode')");
        $pesan = "Notifikasi Top-Up (Proses 8.0): Saldo berhasil ditambah Rp " . number_format($nominal, 0, ',', '.');
    } else {
        $pesan = "Minimal Top-Up adalah Rp 10.000.";
    }
}

// =========================================================================
// MODUL C: PENGELOLAAN TRANSFER (Proses 9.0, 10.0, 11.0, 12.0, 13.0)
// =========================================================================
if (isset($_POST['submit_transfer'])) {
    // 9.0 Permintaan Transfer
    $no_tujuan = mysqli_real_escape_string($conn, $_POST['no_tujuan']);
    $nominal   = (float) $_POST['nominal_transfer'];
    $catatan   = mysqli_real_escape_string($conn, $_POST['catatan']);

    // 10.0 Validasi Rekening Tujuan di D1_Pengguna
    $q_tujuan = mysqli_query($conn, "SELECT id_user, nama FROM d1_pengguna WHERE no_hp = '$no_tujuan' AND id_user != '$id'");
    $penerima = mysqli_fetch_assoc($q_tujuan);

    // 11.0 Pengecekan Saldo di D2_Saldo
    $saldo_sekarang = getSaldo($conn, $id);

    if (!$penerima) {
        $pesan = "Validasi Gagal (Proses 10.0): Nomor HP tujuan tidak ditemukan atau milik sendiri.";
    } elseif ($nominal <= 0 || $saldo_sekarang < $nominal) {
        $pesan = "Pengecekan Saldo Gagal (Proses 11.0): Saldo Anda tidak mencukupi.";
    } else {
        // 12.0 Pemrosesan Transfer (Potong pengirim, tambah penerima)
        $id_penerima = $penerima['id_user'];
        mysqli_query($conn, "UPDATE d2_saldo SET saldo = saldo - $nominal WHERE id_user = '$id'");
        mysqli_query($conn, "UPDATE d2_saldo SET saldo = saldo + $nominal WHERE id_user = '$id_penerima'");

        // 13.0 Pencatatan Transaksi ke D3_Transaksi
        $ket = "Transfer ke " . $penerima['nama'] . ($catatan ? " ($catatan)" : "");
        mysqli_query($conn, "INSERT INTO d3_transaksi (id_pengirim, id_penerima, jenis, nominal, keterangan) VALUES ('$id', '$id_penerima', 'transfer', '$nominal', '$ket')");
        $pesan = "Transfer berhasil dicatat (Proses 13.0) ke " . $penerima['nama'] . ".";
    }
}

// =========================================================================
// MODUL D: PEMBAYARAN MERCHANT (Proses 14.0, 15.0, 16.0, 17.0)
// =========================================================================
if (isset($_POST['submit_merchant'])) {
    // 14.0 Permintaan Pembayaran
    $id_merchant = (int) $_POST['id_merchant'];
    $nominal     = (float) $_POST['nominal_merchant'];

    // 15.0 Validasi Pembayaran (Cek D5_Merchant & D2_Saldo)
    $q_mrc = mysqli_query($conn, "SELECT * FROM d5_merchant WHERE id_merchant = '$id_merchant'");
    $mrc   = mysqli_fetch_assoc($q_mrc);
    $saldo_sekarang = getSaldo($conn, $id);

    if (!$mrc || $nominal <= 0 || $saldo_sekarang < $nominal) {
        $pesan = "Validasi Pembayaran Gagal (Proses 15.0): Merchant tidak valid atau saldo kurang.";
    } else {
        // 16.0 Pengurangan Saldo Pengguna & Penambahan ke Akun Merchant
        $id_user_mrc = $mrc['id_user'];
        mysqli_query($conn, "UPDATE d2_saldo SET saldo = saldo - $nominal WHERE id_user = '$id'");
        mysqli_query($conn, "UPDATE d2_saldo SET saldo = saldo + $nominal WHERE id_user = '$id_user_mrc'");

        // 17.0 Status Pembayaran & Simpan ke D3_Transaksi
        $ket = "Bayar ke Merchant: " . $mrc['nama_toko'] . " (" . $mrc['kode_merchant'] . ")";
        mysqli_query($conn, "INSERT INTO d3_transaksi (id_pengirim, id_penerima, jenis, nominal, keterangan) VALUES ('$id', '$id_user_mrc', 'merchant', '$nominal', '$ket')");
        $pesan = "Status Pembayaran Berhasil (Proses 17.0) untuk " . $mrc['nama_toko'] . ".";
    }
}

$list_merchant = mysqli_query($conn, "SELECT * FROM d5_merchant");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Transaksi - RobPay</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="wrapper">
    <?php include 'config/sidebar.php'; ?>
    <div class="main">
        <div class="topbar">
            <h3>Layanan Transaksi</h3>
            <span>Saldo Aktif: <strong>Rp <?= number_format($saldo, 0, ',', '.') ?></strong></span>
        </div>

        <?php if ($pesan): ?><div class="alert"><?= $pesan ?></div><?php endif; ?>

        <div class="grid-3">
            <!-- MODUL B: TOP-UP -->
            <div class="card">
                <h4>1. Top-Up Saldo</h4>
                <span class="dfd-tag">Modul B (Proses 5.0 - 8.0)</span>
                <form method="POST">
                    <label>Metode Bank / Gateway</label>
                    <select name="metode">
                        <option value="BCA Virtual Account">BCA Virtual Account</option>
                        <option value="Mandiri VA">Mandiri VA</option>
                        <option value="BNI VA">BNI VA</option>
                    </select>
                    <label>Nominal Top-Up (Rp)</label>
                    <input type="number" name="nominal_topup" min="10000" required placeholder="50000">
                    <button type="submit" name="submit_topup" style="width:100%;">Konfirmasi Top-Up</button>
                </form>
            </div>

            <!-- MODUL C: TRANSFER -->
            <div class="card">
                <h4>2. Transfer Sesama</h4>
                <span class="dfd-tag">Modul C (Proses 9.0 - 13.0)</span>
                <form method="POST">
                    <label>No. HP Tujuan</label>
                    <input type="text" name="no_tujuan" required placeholder="Contoh: 0812000003">
                    <label>Nominal Transfer (Rp)</label>
                    <input type="number" name="nominal_transfer" min="1000" required placeholder="25000">
                    <label>Catatan</label>
                    <input type="text" name="catatan" placeholder="Opsional">
                    <button type="submit" name="submit_transfer" style="width:100%;">Kirim Saldo</button>
                </form>
            </div>

            <!-- MODUL D: PEMBAYARAN MERCHANT -->
            <div class="card">
                <h4>3. Bayar Merchant</h4>
                <span class="dfd-tag">Modul D (Proses 14.0 - 17.0)</span>
                <form method="POST">
                    <label>Pilih Merchant (D5_Merchant)</label>
                    <select name="id_merchant" required>
                        <?php while ($m = mysqli_fetch_assoc($list_merchant)): ?>
                            <option value="<?= $m['id_merchant'] ?>"><?= $m['nama_toko'] ?> (<?= $m['kode_merchant'] ?>)</option>
                        <?php endwhile; ?>
                    </select>
                    <label>Nominal Belanja (Rp)</label>
                    <input type="number" name="nominal_merchant" min="1000" required placeholder="30000">
                    <button type="submit" name="submit_merchant" style="width:100%;">Bayar Sekarang</button>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>