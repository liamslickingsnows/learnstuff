<?php

$servername = getenv('DB_HOST') ?: 'localhost';
$database = getenv('DB_NAME') ?: 'converse_store';
$username = getenv('DB_USER') ?: 'root';
$password = getenv('DB_PASSWORD') ?: '';

// membuat koneksi
$conn = mysqli_connect($servername, $username, $password, $database);

// cek koneksi
if(!$conn){
    die("Koneksi Gagal:". mysqli_connect_error());
}

mysqli_set_charset($conn, 'utf8mb4');

?>