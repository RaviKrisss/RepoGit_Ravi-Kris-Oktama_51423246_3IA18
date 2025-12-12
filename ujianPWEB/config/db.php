<?php
// config db
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "workout_tracker_db2";

// Buat koneksi baru
$conn = new mysqli($servername, $username, $password, $dbname);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi Database Gagal: " . $conn->connect_error);
}


?>