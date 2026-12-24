# Jelajah Majalengka — Temukan Cerita di Setiap Perjalanan

Website promosi wisata alam Kabupaten Majalengka, Jawa Barat. Pengunjung bisa melihat destinasi, membaca detail paket wisata, lalu mengisi formulir pemesanan yang datanya tersimpan di database MySQL.

Proyek ini dibuat untuk **Tugas Akhir Capstone** mata kuliah Pengembangan Aplikasi Berbasis Web.

## Identitas

| | |
|---|---|
| Nama | Matra Archi Sumantri|
| NIM | 2514101051 |
| Program Studi | Informatika |
| Mata Kuliah | Pengembangan Aplikasi Berbasis Web |


## Tautan

- **Website:** https://jelajah-majalengka.freedev.app
- **Video YouTube:** https://youtu.be/XQYVUCoFCeU?si=YVxyh_jgu0ZfH0_i

## Fitur

- Navbar sticky dengan menu yang menggulir ke tiap bagian halaman.
- Hero section dengan foto latar dan dua tombol aksi.
- Empat kartu destinasi wisata: Situ Cikuda, Bukit Sampora, Bumi Pakuwon, dan Terasering Panyaweuyan, masing-masing dengan foto, lokasi, deskripsi, aktivitas, tombol detail, dan tautan pencarian video YouTube.
- Empat kartu paket wisata dengan harga, durasi, destinasi, dan deskripsi. Tombol **Lihat Detail** membuka modal berisi itinerary, aktivitas, fasilitas, biaya yang tidak termasuk, serta catatan.
- Formulir pemesanan (nama, nomor kontak, jumlah peserta, tanggal, paket) dengan validasi di browser dan di server.
- Data pemesanan disimpan ke database MySQL lewat PHP.
- Halaman admin (`admin.php`) untuk melihat, mengubah, dan menghapus data pemesanan.
- Tampilan responsif untuk laptop dan HP.

## Teknologi

- HTML5, CSS3, JavaScript
- Bootstrap 5 dan Bootstrap Icons (lewat CDN)
- PHP dan MySQL
- XAMPP untuk pengembangan lokal
- InfinityFree untuk hosting

## Struktur Folder

```text
Tugas_Akhir_Capstone/
├── index.html                  Halaman utama
├── simpan_pesanan.php          Memvalidasi & menyimpan pemesanan ke MySQL
├── admin.php                   Melihat, mengubah, dan menghapus data pemesanan
├── koneksi.example.php         Contoh pengaturan koneksi database
├── .gitignore                  Mengecualikan koneksi.php (berisi password)
├── assets/
│   ├── css/style.css           Tampilan website
│   ├── js/script.js            Interaksi (kartu, modal, formulir)
│   └── image/                  Foto destinasi dan paket
├── database/
│   └── jelajah_majalengka.sql  Struktur (dan data contoh) database
└── docs/
    └── Laporan.pdf             Laporan tugas
```

## Cara Menjalankan di Komputer

1. Pasang [XAMPP](https://www.apachefriends.org/), lalu jalankan **Apache** dan **MySQL** dari XAMPP Control Panel.
2. Salin folder proyek ini ke `C:\xampp\htdocs\`.
3. Buka `http://localhost/phpmyadmin`, klik **New**, lalu buat database bernama `jelajah_majalengka` dengan collation `utf8mb4_unicode_ci`.
4. Masuk ke database tersebut, klik tab **Import**, pilih `database/jelajah_majalengka.sql`, lalu klik **Import**.
5. Salin `koneksi.example.php` menjadi `koneksi.php`. Pengaturan bawaan XAMPP (`localhost`, user `root`, password kosong) sudah sesuai untuk komputer lokal.
6. Buka `http://localhost/Tugas_Akhir_Capstone/` di browser.

> Website harus dibuka lewat alamat `localhost` agar PHP berjalan. Membuka `index.html` langsung dengan klik dua kali atau memakai Live Server tidak akan menyimpan data ke database.

Halaman admin ada di `http://localhost/Tugas_Akhir_Capstone/admin.php`.

## Database

Satu tabel bernama `pesanan`:

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | INT (auto increment) | Primary key |
| nama | VARCHAR(60) | Nama pemesan |
| kontak | VARCHAR(14) | Nomor kontak (angka) |
| peserta | INT | Jumlah peserta (1–30) |
| tanggal | DATE | Tanggal perjalanan |
| paket_id | VARCHAR(10) | Kode paket (p1–p4) |
| paket | VARCHAR(60) | Nama paket |
| total | INT | Total estimasi biaya |
| dibuat | TIMESTAMP | Waktu data dibuat |

## Alur Data Pemesanan

1. Pengunjung mengisi formulir, lalu JavaScript memvalidasi isiannya.
2. Data dikirim dengan `fetch` ke `simpan_pesanan.php`.
3. PHP memvalidasi ulang, menghitung total dari daftar harga di server, lalu menyimpan ke MySQL memakai prepared statement.
4. Server membalas dalam format JSON, lalu JavaScript menampilkan konfirmasi.

## Catatan Penting

- Website ini adalah **proyek pembelajaran mahasiswa**, bukan agen atau biro perjalanan resmi.
- **Harga paket bukan harga resmi pengelola wisata.** Harga dan rincian paket dibuat sebagai contoh untuk keperluan tugas.
- Informasi lokasi, fasilitas, dan jam kegiatan perlu dicek ke pengelola masing-masing destinasi sebelum dijadikan acuan perjalanan.
- Tombol "Video" membuka hasil pencarian YouTube sesuai nama destinasi, bukan video tertentu.
- Halaman `admin.php` pada versi online terbuka tanpa login. Gunakan data contoh saja. Halaman ini dapat dikunci dengan mengubah `$pakai_login` menjadi `true` di dalam `admin.php`.
- File `koneksi.php` sengaja tidak disertakan di repository karena berisi kredensial database.

## Sumber Foto

GANTI: tuliskan sumber foto yang kamu pakai, misalnya "Foto dokumentasi pribadi" atau nama pemilik dan lisensi foto.

## Lisensi

Dibuat untuk keperluan akademik.