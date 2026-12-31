<?php
// Koneksi ke database MySQL (XAMPP default: user root, tanpa password)
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_homepage";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
