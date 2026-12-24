<?php
// Koneksi database: otomatis memilih pengaturan lokal (XAMPP) atau hosting
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$lokal = in_array($_SERVER["SERVER_NAME"] ?? "", ["localhost", "127.0.0.1"]);

if ($lokal) {
  // Pengaturan XAMPP (di laptop)
  $host = "localhost";
  $user = "root";
  $password = "";
  $database = "jelajah_majalengka";
} else {
  // Pengaturan InfinityFree (website online)
  $host = "sql113.byetcluster.com";
  $user = "if0_43762474";
  $password = "TUGASPABW";
  $database = "if0_43762474_jelajah";
}

$koneksi = new mysqli($host, $user, $password, $database);
$koneksi->set_charset("utf8mb4");