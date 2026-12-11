
<?php
include "koneksi.php";

// Mengambil seluruh data siswa dari database
$query = "SELECT * FROM calon_siswa ORDER BY id DESC";
$result = mysqli_query($db, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa - PPDB Online</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background-color: #f3f6fb;
            color: #1e293b;
        }

        header {
            background-color: #142b4a;
            color: white;
            padding: 22px 8%;
        }

        .container {
            max-width: 1100px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .back {
            display: inline-block;
            margin-bottom: 20px;
            color: #2563eb;
            text-decoration: none;
        }

        .card {
            background-color: white;
            padding: 25px;
            border-radius: 14px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            overflow-x: auto;
        }

        h1 {
            margin-bottom: 10px;
        }

        .description {
            color: #64748b;
            margin-bottom: 25px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        th, td {
            padding: 14px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
            font-size: 14px;
        }

        th {
            background-color: #eff6ff;
            color: #1e3a8a;
        }

        tr:hover {
            background-color: #f8fafc;
        }

        .empty {
            text-align: center;
            color: #64748b;
            padding: 25px;
        }
    </style>
</head>

<body>

    <header>
        <h2>PPDB Online</h2>
    </header>

    <main class="container">

        <a href="index.php" class="back">
            ← Kembali ke Beranda
        </a>

        <section class="card">

            <h1>Data Siswa Terdaftar</h1>

            <p class="description">
                Berikut adalah daftar calon siswa yang telah melakukan pendaftaran.
            </p>

            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Lengkap</th>
                        <th>Alamat</th>
                        <th>Jenis Kelamin</th>
                        <th>Agama</th>
                        <th>Sekolah Asal</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    if ($result && mysqli_num_rows($result) > 0) :
                        $no = 1;

                        while ($siswa = mysqli_fetch_assoc($result)) :
                    ?>

                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo htmlspecialchars($siswa['nama']); ?></td>
                        <td><?php echo htmlspecialchars($siswa['alamat']); ?></td>
                        <td><?php echo htmlspecialchars($siswa['jenis_kelamin']); ?></td>
                        <td><?php echo htmlspecialchars($siswa['agama']); ?></td>
                        <td><?php echo htmlspecialchars($siswa['sekolah_asal']); ?></td>
                    </tr>

                    <?php
                        endwhile;
                    else :
                    ?>

                    <tr>
                        <td colspan="6" class="empty">
                            Belum ada data siswa yang terdaftar.
                        </td>
                    </tr>

                    <?php endif; ?>
                </tbody>
            </table>

        </section>

    </main>

</body>
</html>
