<?php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "db_klinik_hewan";


$koneksi = new mysqli($host, $user, $password, $dbname);

if ($koneksi->connect_error) {
    die("❌ Koneksi gagal: " . $koneksi->connect_error);
}

?>