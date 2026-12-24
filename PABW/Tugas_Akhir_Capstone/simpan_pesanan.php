<?php
header("Content-Type: application/json; charset=utf-8");

function balas($ok, $pesan, $kode = 200, $tambahan = []) {
  http_response_code($kode);
  echo json_encode(array_merge(["ok" => $ok, "pesan" => $pesan], $tambahan));
  exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") balas(false, "Metode tidak diizinkan.", 405);

// Daftar paket & harga ada di server, jadi harga tidak bisa diubah dari browser.
// Jika kamu mengganti nama/harga paket di script.js, ubah juga di sini.
$paketList = [
  "p1" => ["Cikuda Nature Escape", 125000],
  "p2" => ["Sampora Hill Adventure", 150000],
  "p3" => ["Pakuwon Nature Experience", 175000],
  "p4" => ["Panyaweuyan Sunrise Trip", 200000],
];

$nama    = trim($_POST["nama"] ?? "");
$kontak  = trim($_POST["kontak"] ?? "");
$peserta = (int)($_POST["peserta"] ?? 0);
$tanggal = $_POST["tanggal"] ?? "";
$paketId = $_POST["paket_id"] ?? "";

// Validasi di sisi server (wajib, karena validasi browser bisa dilewati)
$error = [];
if (mb_strlen($nama) < 3 || mb_strlen($nama) > 60) $error[] = "Nama harus 3-60 karakter.";
if (!preg_match('/^[0-9]{9,14}$/', $kontak))        $error[] = "Nomor kontak harus 9-14 digit angka.";
if ($peserta < 1 || $peserta > 30)                  $error[] = "Jumlah peserta harus 1-30.";
$d = DateTime::createFromFormat("Y-m-d", $tanggal);
if (!$d || $d->format("Y-m-d") !== $tanggal || $tanggal < date("Y-m-d")) $error[] = "Tanggal tidak valid.";
if (!isset($paketList[$paketId]))                   $error[] = "Paket tidak dikenal.";
if ($error) balas(false, implode(" ", $error), 400);

[$namaPaket, $harga] = $paketList[$paketId];
$total = $harga * $peserta;

try {
  require "koneksi.php";
  // Prepared statement: mencegah SQL injection
  $stmt = $koneksi->prepare(
    "INSERT INTO pesanan (nama, kontak, peserta, tanggal, paket_id, paket, total) VALUES (?,?,?,?,?,?,?)"
  );
  $stmt->bind_param("ssisssi", $nama, $kontak, $peserta, $tanggal, $paketId, $namaPaket, $total);
  $stmt->execute();
  balas(true, "Tersimpan.", 200, ["paket" => $namaPaket, "total" => $total]);
} catch (Throwable $e) {
  balas(false, "Gagal menyimpan ke database. Pastikan MySQL di XAMPP sudah menyala.", 500);
}