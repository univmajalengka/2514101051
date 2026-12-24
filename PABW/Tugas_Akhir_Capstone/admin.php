<?php
// ===== PENGATURAN =====
// false = halaman ini terbuka untuk siapa saja. true = wajib login.
$pakai_login = false;
$user = "admin"; $pass = "ganti-password-ini";

if ($pakai_login) {
  if (($_SERVER["PHP_AUTH_USER"] ?? "") !== $user || ($_SERVER["PHP_AUTH_PW"] ?? "") !== $pass) {
    header('WWW-Authenticate: Basic realm="Admin Jelajah Majalengka"');
    http_response_code(401);
    echo "Login diperlukan.";
    exit;
  }
}

require "koneksi.php";

// Daftar paket & harga (harus sama dengan simpan_pesanan.php)
$paketList = [
  "p1" => ["Cikuda Nature Escape", 125000],
  "p2" => ["Sampora Hill Adventure", 150000],
  "p3" => ["Pakuwon Nature Experience", 175000],
  "p4" => ["Panyaweuyan Sunrise Trip", 200000],
];

// Fungsi untuk menampilkan teks dengan aman di HTML
function bersih($s) { return htmlspecialchars((string)$s, ENT_QUOTES, "UTF-8"); }

$error = [];
$edit = null;   // data yang sedang diedit (null = form edit tidak tampil)

/* ===== PROSES HAPUS & UBAH (dikirim lewat POST) ===== */
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $aksi = $_POST["aksi"] ?? "";
  $id   = (int)($_POST["id"] ?? 0);

  // HAPUS
  if ($aksi === "hapus") {
    $stmt = $koneksi->prepare("DELETE FROM pesanan WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: admin.php?info=hapus");
    exit;
  }

  // UBAH
  if ($aksi === "ubah") {
    $nama    = trim($_POST["nama"] ?? "");
    $kontak  = trim($_POST["kontak"] ?? "");
    $peserta = (int)($_POST["peserta"] ?? 0);
    $tanggal = $_POST["tanggal"] ?? "";
    $paketId = $_POST["paket_id"] ?? "";

    // Validasi di server
    if (mb_strlen($nama) < 3 || mb_strlen($nama) > 60) $error[] = "Nama harus 3-60 karakter.";
    if (!preg_match('/^[0-9]{9,14}$/', $kontak))        $error[] = "Nomor kontak harus 9-14 digit angka.";
    if ($peserta < 1 || $peserta > 30)                  $error[] = "Jumlah peserta harus 1-30.";
    $d = DateTime::createFromFormat("Y-m-d", $tanggal);
    if (!$d || $d->format("Y-m-d") !== $tanggal)        $error[] = "Tanggal tidak valid.";
    if (!isset($paketList[$paketId]))                   $error[] = "Paket tidak dikenal.";

    if (!$error) {
      [$namaPaket, $harga] = $paketList[$paketId];
      $total = $harga * $peserta;                       // total dihitung ulang di server
      $stmt = $koneksi->prepare(
        "UPDATE pesanan SET nama=?, kontak=?, peserta=?, tanggal=?, paket_id=?, paket=?, total=? WHERE id=?"
      );
      $stmt->bind_param("ssisssii", $nama, $kontak, $peserta, $tanggal, $paketId, $namaPaket, $total, $id);
      $stmt->execute();
      header("Location: admin.php?info=ubah");
      exit;
    }
    // Jika ada error, tampilkan lagi form edit dengan isian tadi
    $edit = ["id"=>$id, "nama"=>$nama, "kontak"=>$kontak, "peserta"=>$peserta, "tanggal"=>$tanggal, "paket_id"=>$paketId];
  }
}

/* ===== BUKA FORM EDIT (dari tombol Edit di tabel) ===== */
if ($edit === null && isset($_GET["edit"])) {
  $id = (int)$_GET["edit"];                              // diubah jadi angka, jadi aman
  $edit = $koneksi->query("SELECT * FROM pesanan WHERE id = $id")->fetch_assoc();
}

$hasil = $koneksi->query("SELECT * FROM pesanan ORDER BY id DESC");
$info  = $_GET["info"] ?? "";
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <title>Data Pesanan Simulasi</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
  <h1 class="h3 mb-3">Data Pesanan Simulasi</h1>

  <?php if ($info === "hapus"): ?><div class="alert alert-success">Data berhasil dihapus.</div><?php endif; ?>
  <?php if ($info === "ubah"):  ?><div class="alert alert-success">Data berhasil diubah.</div><?php endif; ?>
  <?php if ($error): ?><div class="alert alert-danger"><?= bersih(implode(" ", $error)) ?></div><?php endif; ?>

  <?php if ($edit): ?>
  <!-- FORM EDIT -->
  <div class="card mb-4">
    <div class="card-header bg-warning-subtle fw-semibold">Edit Pesanan #<?= (int)$edit["id"] ?></div>
    <div class="card-body">
      <form method="post" class="row g-3">
        <input type="hidden" name="aksi" value="ubah">
        <input type="hidden" name="id" value="<?= (int)$edit["id"] ?>">
        <div class="col-md-4"><label class="form-label">Nama</label>
          <input class="form-control" name="nama" required minlength="3" maxlength="60" value="<?= bersih($edit["nama"]) ?>"></div>
        <div class="col-md-4"><label class="form-label">Nomor Kontak</label>
          <input class="form-control" name="kontak" required pattern="[0-9]{9,14}" value="<?= bersih($edit["kontak"]) ?>"></div>
        <div class="col-md-4"><label class="form-label">Jumlah Peserta</label>
          <input type="number" class="form-control" name="peserta" required min="1" max="30" value="<?= (int)$edit["peserta"] ?>"></div>
        <div class="col-md-4"><label class="form-label">Tanggal Perjalanan</label>
          <input type="date" class="form-control" name="tanggal" required value="<?= bersih($edit["tanggal"]) ?>"></div>
        <div class="col-md-8"><label class="form-label">Paket</label>
          <select class="form-select" name="paket_id" required>
            <?php foreach ($paketList as $kode => $p): ?>
              <option value="<?= $kode ?>" <?= $kode === $edit["paket_id"] ? "selected" : "" ?>>
                <?= bersih($p[0]) ?> — Rp<?= number_format($p[1], 0, ",", ".") ?>/orang
              </option>
            <?php endforeach; ?>
          </select></div>
        <div class="col-12">
          <button class="btn btn-success" type="submit">Simpan Perubahan</button>
          <a class="btn btn-secondary" href="admin.php">Batal</a>
        </div>
      </form>
    </div>
  </div>
  <?php endif; ?>

  <!-- TABEL DATA -->
  <div class="table-responsive">
    <table class="table table-striped table-bordered align-middle">
      <thead class="table-success">
        <tr><th>No</th><th>Nama</th><th>Kontak</th><th>Peserta</th><th>Tanggal</th><th>Paket</th><th>Total</th><th>Dibuat</th><th>Aksi</th></tr>
      </thead>
      <tbody>
        <?php if ($hasil->num_rows === 0): ?>
          <tr><td colspan="9" class="text-center text-muted">Belum ada data pesanan.</td></tr>
        <?php endif; ?>
        <?php while ($r = $hasil->fetch_assoc()): ?>
        <tr>
          <td><?= (int)$r["id"] ?></td>
          <td><?= bersih($r["nama"]) ?></td>
          <td><?= bersih($r["kontak"]) ?></td>
          <td><?= (int)$r["peserta"] ?></td>
          <td><?= bersih($r["tanggal"]) ?></td>
          <td><?= bersih($r["paket"]) ?></td>
          <td>Rp<?= number_format($r["total"], 0, ",", ".") ?></td>
          <td><?= bersih($r["dibuat"]) ?></td>
          <td class="text-nowrap">
            <a class="btn btn-sm btn-warning" href="admin.php?edit=<?= (int)$r["id"] ?>">Edit</a>
            <form method="post" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
              <input type="hidden" name="aksi" value="hapus">
              <input type="hidden" name="id" value="<?= (int)$r["id"] ?>">
              <button class="btn btn-sm btn-danger" type="submit">Hapus</button>
            </form>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
  <a href="index.html" class="btn btn-success">Kembali ke website</a>
</body>
</html>