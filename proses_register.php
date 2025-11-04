<?php
include("koneksi.php");

$username = $_POST['username'];
$password = $_POST['password'];
$repeat = $_POST['repeat_password'];
$tipe_user = $_POST['tipe_user'];

// Validasi password
if ($password != $repeat) {
    echo "<script>alert('Password tidak sama!');window.location='register.php';</script>";
    exit;
}

// Simpan ke tabel user
$query = "INSERT INTO user (username, password, tipe_user)
          VALUES ('$username', '$password', '$tipe_user')";

if (mysqli_query($koneksi, $query)) {
    echo "<script>alert('Registrasi berhasil! Silakan login.');window.location='login.php';</script>";
} else {
    echo "<script>alert('Registrasi gagal: " . mysqli_error($koneksi) . "');window.location='register.php';</script>";
}
?>
