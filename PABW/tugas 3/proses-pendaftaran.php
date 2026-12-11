
<?php

// 1. Menghubungkan file dengan database
include "koneksi.php";

// 2. Memeriksa apakah formulir dikirim menggunakan tombol daftar
if (isset($_POST['daftar'])) {

    // 3. Mengambil data dari formulir
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $agama = $_POST['agama'];
    $sekolah_asal = $_POST['sekolah_asal'];

    // 4. Menyiapkan query untuk menyimpan data
    $query = "INSERT INTO calon_siswa
              (nama, alamat, jenis_kelamin, agama, sekolah_asal)
              VALUES (?, ?, ?, ?, ?)";

    // 5. Menyiapkan dan menjalankan query
    $stmt = mysqli_prepare($db, $query);

    if ($stmt) {
        mysqli_stmt_bind_param(
            $stmt,
            "sssss",
            $nama,
            $alamat,
            $jenis_kelamin,
            $agama,
            $sekolah_asal
        );

        if (mysqli_stmt_execute($stmt)) {
            header("Location: index.php?status=sukses");
            exit;
        } else {
            header("Location: index.php?status=gagal");
            exit;
        }

    } else {
        die("Query gagal disiapkan: " . mysqli_error($db));
    }

} else {
    // Jika halaman dibuka tanpa mengirim formulir
    header("Location: form-daftar.php");
    exit;
}

?>
