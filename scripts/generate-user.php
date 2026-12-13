<?php
require_once __DIR__ . '/../config/koneksi.php';

$username = "admin";
$email = "admin@gmail.com";
$password = password_hash("123456", PASSWORD_DEFAULT);
$nama_lengkap = "Administrator Website";

$query = "INSERT INTO users (username, email, password, nama_lengkap)
          VALUES ('$username', '$email', '$password', '$nama_lengkap')";

if(mysqli_query($conn, $query)){
    echo "Akun Admin Berhasil Dibuat!";
}
else {
    echo "Gagal Membuat akun: ". mysqli_error($conn);
}

?>