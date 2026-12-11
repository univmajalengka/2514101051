
<?php
$status = isset($_GET['status']) ? $_GET['status'] : '';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Siswa Baru</title>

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

        header h2 {
            font-size: 22px;
        }

        .container {
            max-width: 900px;
            margin: 50px auto;
            padding: 0 20px;
        }

        .welcome {
            margin-bottom: 30px;
        }

        .welcome h1 {
            font-size: 30px;
            margin-bottom: 10px;
        }

        .welcome p {
            color: #64748b;
            line-height: 1.6;
        }

        .card {
            background-color: white;
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        }

        .card h3 {
            margin-bottom: 12px;
        }

        .card p {
            color: #64748b;
            line-height: 1.6;
        }

        .button {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 22px;
            background-color: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 8px;
        }

        .button:hover {
            background-color: #1d4ed8;
        }

        /* Notifikasi */
        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .success {
            background-color: #dcfce7;
            color: #166534;
            border: 1px solid #86efac;
        }

        .error {
            background-color: #fee2e2;
            color: #991b1b;
            border: 1px solid #fca5a5;
        }

        footer {
            text-align: center;
            padding: 25px;
            color: #94a3b8;
            font-size: 14px;
        }
    </style>
</head>

<body>

    <header>
        <h2>PPDB Online</h2>
    </header>

    <main class="container">

        <section class="welcome">
            <h1>Selamat Datang!</h1>
            <p>
                Sistem Pendaftaran Peserta Didik Baru.
                Silakan lakukan pendaftaran dengan mengisi
                formulir yang telah disediakan.
            </p>
        </section>

        <!-- Notifikasi pendaftaran -->
        <?php if ($status == 'sukses') : ?>

            <div class="alert success">
                Pendaftaran berhasil! Data kamu sudah tersimpan.
            </div>

        <?php elseif ($status == 'gagal') : ?>

            <div class="alert error">
                Pendaftaran gagal. Silakan coba kembali.
            </div>

        <?php endif; ?>

        <section class="card">
            <h3>Pendaftaran Siswa Baru</h3>

            <p>
                Klik tombol di bawah untuk mulai mengisi
                formulir pendaftaran siswa baru.
            </p>

            <a href="form-daftar.php" class="button">
                Mulai Pendaftaran
            </a>
            <a href="data-siswa.php" class="button">
    Lihat Data Siswa
</a>
        </section>

    </main>

    <footer>
        &copy; 2026 PPDB Online
    </footer>

</body>
</html>
