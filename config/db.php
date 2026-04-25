<?php
$host = "localhost:4306";
$user = "root";
$pass = "";
$db   = "spk_beasiswa";
$conn = new mysqli($host, $user, $pass, $db);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi database gagal: " . $conn->connect_error);
}
