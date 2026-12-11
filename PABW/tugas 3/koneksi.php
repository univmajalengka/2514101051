
<?php

$server = "127.0.0.1";
$user = "root";
$password = "";
$nama_database = "pendaftaran-siswa";
$port = 3306;

$db = mysqli_connect(
    $server,
    $user,
    $password,
    $nama_database,
    $port
);

if (!$db) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

mysqli_set_charset($db, "utf8mb4");

?>
