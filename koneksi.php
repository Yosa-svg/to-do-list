<?php
$databaseHost = 'localhost';
$databaseName = 'todolist_db';
$databaseUsername = 'root'; // Sesuaikan jika Anda menggunakan password di localhost
$databasePassword = '';

$mysqli = mysqli_connect($databaseHost, $databaseUsername, $databasePassword, $databaseName);

// Cek koneksi sederhana
if (!$mysqli) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>