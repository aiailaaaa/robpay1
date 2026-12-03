<?php
session_start();

$host = "localhost";
$user = "root";
$pass = "";
$db   = "robpay_db";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Fungsi bantu untuk mengambil saldo user yang sedang login
function getSaldo($conn, $id_user) {
    $q = mysqli_query($conn, "SELECT saldo FROM d2_saldo WHERE id_user = '$id_user'");
    $data = mysqli_fetch_assoc($q);
    return $data ? $data['saldo'] : 0;
}
?>