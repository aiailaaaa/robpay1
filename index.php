<?php require 'config/koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>RobPay - Sistem Dompet Digital</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div style="max-width: 720px; margin: 90px auto; padding: 0 20px;">
        <div class="card" style="padding: 40px;">
            <span class="badge">Sistem Informasi E-Wallet</span>
            <h1 style="font-size: 32px; margin-top: 14px;">RobPay</h1>
            <p style="color: #444; margin-top: 10px;">
                Platform dompet digital terintegrasi untuk manajemen saldo, top-up perbankan, transfer antar pengguna, pembayaran merchant, serta pemantauan transaksi secara terpusat.
            </p>
            <div style="margin-top: 24px; display: flex; gap: 12px;">
                <a href="login.php" class="btn">Masuk ke Aplikasi</a>
                <a href="login.php?mode=register" class="btn btn-outline">Daftar Akun Baru</a>
            </div>
        </div>
    </div>
</body>
</html>