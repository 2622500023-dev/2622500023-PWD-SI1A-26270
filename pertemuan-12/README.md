# README PERTEMUAN 12 
# CRUD - CREATE: Penyimpanan Data dengan MySQLi Prepared Statement

## 1. Menyalin Artefak Pertemuan 11 sebagai Baseline

- Menyalin seluruh berkas dan folder dari pertemuan 11 ke direktori pertemuan 12.
- Memeriksa kembali tampilan halaman, navigasi, formulir kontak, dan data kontak.
- Mempertahankan direktori pertemuan 11 tanpa perubahan.

## 2. Menyiapkan Direktori dan Lingkungan Pengembangan

- Memeriksa struktur dan kelengkapan berkas pada direktori pertemuan 12.
- Menjalankan Laragon dan mengaktifkan layanan Apache serta MySQL.
- Membuka aplikasi melalui localhost untuk memastikan halaman dapat diakses.

## 3. Memeriksa Kesiapan Database dan Tabel Kontak

- Memeriksa database "db_pwd_nim" melalui phpMyAdmin.
- Memastikan tabel "tbl_kontak_nim" tersedia.
- Memeriksa struktur kolom, primary key, AUTO_INCREMENT, serta data yang tersimpan.

## 4. Mengaktifkan Session pada Halaman Utama

- Menambahkan "session_start()" pada bagian awal berkas "index.php".
- Menyiapkan session untuk menyimpan pesan kesalahan dan informasi sementara selama pemrosesan formulir.

## 5. Menambahkan Pemeriksaan Metode POST

- Menambahkan pemeriksaan "$_SERVER["REQUEST_METHOD"]" pada proses formulir.
- Memastikan pemrosesan data hanya dilakukan ketika formulir dikirim menggunakan metode POST.

## 6. Mengambil dan Menormalisasi Data Formulir

- Mengambil data formulir menggunakan variabel "$_POST".
- Menggunakan "is_string()" dan "trim()" untuk memeriksa serta merapikan nilai masukan.
- Menyiapkan data nama, email, semester, tanggal, jenis pesan, program studi, dan pesan.

## 7. Menerapkan Validasi Sisi Peladen

- Menambahkan validasi nama berdasarkan panjang karakter.
- Memeriksa format email menggunakan "filter_var()".
- Memvalidasi semester, tanggal, jenis pesan, program studi, dan isi pesan.
- Menampung pesan kesalahan ke dalam larik "$errors".

## 8. Mengolah dan Memvalidasi Pilihan Checkbox

- Mengambil pilihan checkbox minat melalui "$_POST".
- Memeriksa pilihan yang diterima agar hanya HTML atau CSS.
- Menggunakan "implode()" untuk menggabungkan pilihan minat menjadi satu teks sebelum disimpan.

## 9. Menguji Validasi dan Normalisasi Data Formulir

- Menguji pengiriman formulir menggunakan data yang valid dan tidak valid.
- Memeriksa hasil validasi nama, email, semester, tanggal, dan pilihan checkbox.
- Memeriksa pesan kesalahan yang dihasilkan PHP.
- Mengembalikan atribut validasi formulir ke kondisi semula setelah pengujian.

## 10. Menentukan Kueri INSERT Data Kontak

- Menambahkan perintah SQL "INSERT INTO" untuk menyimpan data ke tabel "tbl_kontak_nim".
- Menentukan delapan kolom data yang akan disimpan.
- Menggunakan placeholder tanda tanya ("?") untuk setiap nilai parameter.

## 11. Menyiapkan Statement Menggunakan mysqli_prepare()

- Menambahkan fungsi "mysqli_prepare()" pada proses penyimpanan data.
- Menggunakan koneksi database dari "koneksi.php" dan kueri INSERT yang telah disiapkan.
- Menambahkan penanganan apabila persiapan statement mengalami kegagalan.

## 12. Mengikat Parameter Menggunakan MySQLi

- Menambahkan fungsi "mysqli_stmt_bind_param()" untuk menghubungkan nilai variabel dengan placeholder.
- Menentukan tipe data parameter menggunakan format "ssisssss".
- Menyesuaikan urutan variabel dengan kolom pada kueri INSERT.

## 13. Menjalankan Kueri INSERT Menggunakan MySQLi

- Menambahkan fungsi "mysqli_stmt_execute()" untuk menjalankan proses penyimpanan data.
- Menambahkan kondisi untuk memeriksa keberhasilan atau kegagalan INSERT.
- Menyimpan pesan keberhasilan atau kesalahan melalui session.

## 14. Menutup Statement Setelah Proses INSERT

- Menambahkan fungsi "mysqli_stmt_close()" setelah pemeriksaan hasil eksekusi.
- Memastikan statement ditutup setelah proses penyimpanan selesai.

## 15. Menguji Penyimpanan Data dan Penanganan Kegagalan INSERT

- Mengisi formulir menggunakan data yang memenuhi aturan validasi.
- Mengirim formulir dan memeriksa pesan hasil penyimpanan.
- Memeriksa tabel "tbl_kontak_nim" melalui phpMyAdmin untuk memastikan data baru tersimpan.
- Memeriksa kode penanganan apabila proses INSERT mengalami kegagalan.

## 16. Menerapkan PRG, Flash Message, dan Old Input

- Menerapkan pola Post-Redirect-Get (PRG) setelah formulir dikirim.
- Menambahkan "header("Location: index.php#contact")" untuk mengarahkan kembali halaman.
- Menggunakan session untuk menyimpan dan menampilkan flash message.
- Mempertahankan nilai formulir sebelumnya menggunakan old input ketika validasi atau penyimpanan gagal.
- Menggunakan "htmlspecialchars()" untuk mengamankan nilai masukan yang ditampilkan kembali.

## 17. Menguji PRG, Flash Message, dan Old Input

- Menguji pengiriman formulir dengan data valid dan memeriksa pesan keberhasilan.
- Memeriksa pesan kesalahan ketika formulir dikirim menggunakan data tidak valid.
- Memastikan nilai formulir sebelumnya tetap ditampilkan ketika terjadi kesalahan.
- Memeriksa agar halaman tidak mengirim ulang data POST ketika dimuat ulang.

## Penyelesaian Pertemuan 12

- Memeriksa kembali seluruh fungsi CREATE dan READ pada aplikasi.
- Memastikan data kontak yang berhasil disimpan dapat ditampilkan melalui halaman aplikasi.
- Memperbarui dokumentasi README pertemuan 12.
- Memperbarui dan mengekspor database "db_pwd_nim.sql" beserta struktur tabel dan data terbaru.
- Memastikan seluruh perubahan proyek telah disimpan dan diunggah ke GitHub.