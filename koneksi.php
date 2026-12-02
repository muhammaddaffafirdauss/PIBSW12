<?php
// koneksi.php - hanya berisi instruksi koneksi ke DBMS MySQL
$host = "localhost";
$user = "root";
$pass = "";
$db   = "profil_personil";

$koneksi = mysqli_connect($host, $user, $pass, $db);
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
mysqli_set_charset($koneksi, "utf8mb4");
