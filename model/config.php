<?php
$servername = "polman-bandung.ac.id";
$username = "praktikan"; // Ganti dengan username MySQL Anda
$password = "12345"; // Ganti dengan password MySQL Anda
$dbname = "praktikum_db";

// Membuat koneksi
$conn = new mysqli($servername, $username, $password, $dbname);

// Mengecek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
