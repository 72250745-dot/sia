<?php
// config/koneksi.php
declare(strict_types=1);

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$host = "sql303.infinityfree.com";
$user = "if0_43556431";
$pass = "Liam180906";
$db   = "if0_43556431_sia";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Koneksi database gagal: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");

// Alias agar file yang memanggil $koneksi maupun $conn sama-sama jalan
$koneksi = $conn;

// Base URL otomatis sesuai domain aktif (72250745.freedev.app)
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https://" : "http://";
$hostName = $_SERVER['HTTP_HOST'];
$base_url = $protocol . $hostName . "/";