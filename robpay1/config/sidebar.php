<?php
if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}
$id_user = $_SESSION['id_user'];
$role    = $_SESSION['role'];
$saldo   = getSaldo($conn, $id_user);
$halaman = basename($_SERVER['PHP_SELF']);
?>
<div class="sidebar">
    <div>
        <h2>RobPay</h2>
        <div class="menu">
            <a href="dashboard.php" class="<?= $halaman == 'dashboard.php' ? 'active' : '' ?>">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <rect x="3" y="3" width="7" height="7" />
                    <rect x="14" y="3" width="7" height="7" />
                    <rect x="14" y="14" width="7" height="7" />
                    <rect x="3" y="14" width="7" height="7" />
                </svg>
                Ringkasan
            </a>

            <?php if ($role != 'admin'): ?>
                <a href="transaksi.php" class="<?= $halaman == 'transaksi.php' ? 'active' : '' ?>">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path d="M12 2v20M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6" />
                    </svg>
                    Top-Up & Transaksi
                </a>
            <?php endif; ?>

            <a href="riwayat.php" class="<?= $halaman == 'riwayat.php' ? 'active' : '' ?>">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z" />
                    <path d="M14 2v6h6M16 13H8M16 17H8" />
                </svg>
                Riwayat & Pengaduan
            </a>

            <a href="akun.php" class="<?= $halaman == 'akun.php' ? 'active' : '' ?>">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <circle cx="12" cy="8" r="4" />
                    <path d="M4 20c0-4 4-6 8-6s8 2 8 6" />
                </svg>
                Profil & KYC
            </a>

            <?php if ($role == 'admin'): ?>
                <a href="admin.php" class="<?= $halaman == 'admin.php' ? 'active' : '' ?>">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                    </svg>
                    Monitoring Admin
                </a>
            <?php endif; ?>
        </div>
    </div>

    <div class="menu">
        <a href="logout.php">
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4M16 17l5-5-5-5M21 12H9" />
            </svg>
            Keluar
        </a>
    </div>
</div>