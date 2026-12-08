# README PERTEMUAN 13
# PEMILIHAN DATA DAN FORMULIR EDIT

## B.1 Pemeriksaan Artefak Baseline P12 
 - Direktori sumber: `pertemuan-12/` 
 - Status aplikasi: Dapat dijalankan 
 - Tampilan profil dan navigasi: Berfungsi 
 - Formulir Kontak: Dapat ditampilkan 
 - Fitur READ: Data kontak berhasil ditampilkan 
 - Fitur CREATE: Data kontak baru berhasil disimpan 
 
Catatan hasil pemeriksaan: 
Aplikasi P12 dapat dijalankan melalui localhost. Data kontak dari tabel `tbl_kontak_nim` berhasil 
ditampilkan. Formulir tambah juga dapat digunakan untuk menyimpan data kontak baru. 
 
Status pemeriksaan: Berhasil 
 
Catatan kendala: 
["Tidak ada"] 

## B.2 Pemeriksaan Struktur Direktori dan Lingkungan Pengembangan 
**Lokasi direktori proyek:** 
`C:/laragon/www/2622500023-PWD-SI1A-26270-1/pertemuan-13/` 
 
**Hasil pemeriksaan struktur direktori:** 
 - `index.php`: [Sesuai] 
 - `fungsi.php`: [Tersedia] 
 - `koneksi.php`: [Tersedia] 
 - `script.js`: [Tersedia] 
 - `style.css`: [Tersedia] 
 - `README.md`: [Tersedia] 
 - `db_pwd_nim.sql`: [Tersedia] 
 - Direktori `img/` dan berkas `foto-profil.jpg`: [Tersedia] 
 
**Hasil pemeriksaan layanan:** 
 - Apache: [Berjalan] 
 - MySQL: [Berjalan] 
 
**Alamat aplikasi P13:** 
 
`http://localhost/2622500023-PWD-SI1A-26270-1/pertemuan-13/` 
 
**Hasil pengujian aplikasi:** 
 - Halaman utama: [Dapat diakses] 
 - Tampilan profil dan navigasi: [Sesuai] 
 - Formulir Kontak: [Dapat ditampilkan] 
 - Penyajian data kontak: [Data berhasil ditampilkan] 
 
**Catatan hasil pemeriksaan:** 
 
[Direktori pertemuan 13 berhasil disiapkan dan seluruh file proyek dapat diakses dengan baik. Aplikasi berhasil dijalankan melalui localhost tanpa kendala. Halaman utama dapat ditampilkan dan data kontak juga berhasil dimuat serta ditampilkan dengan baik. Tidak ditemukan kendala selama proses pemeriksaan.] 
 
**Status pemeriksaan:** [Berhasil] 
 
**Catatan kendala:** 
["Tidak ada"] 

## B.3 Pemeriksaan Basis Data dan Tabel Kontak 
- Nama basis data: db_pwd_2622500023
- Nama tabel: tbl_kontak_2622500023
- Atribut primary key: id 
- Tipe data id: INT 
- AUTO_INCREMENT: Ya 
- Jumlah record saat pemeriksaan: [7] 
- Record yang tersedia untuk pengujian: [7] 
Hasil pemeriksaan: 
- Basis data tersedia: Ya 
- Tabel kontak tersedia: Ya
- Primary key dan AUTO_INCREMENT sesuai: Ya
- Record kontak tersedia: Ya
Catatan: [Tidak ada] 

## D.3 Pengujian Tautan Edit dan Pengiriman Primary Key 
 
**Hasil pemeriksaan tautan Edit:** 
 
| ID Record | Tautan Edit | Parameter ID pada URL | Hasil | 
|---|---|---|---| 
| 3 | Dipilih | `id=3` | [Sesuai] | 
| 4 | Dipilih | `id=4` | [Sesuai] | 
 
**Contoh URL yang dihasilkan:** 
 - Record ID 3: `index.php?id=3#contact` 
 - Record ID 4: `index.php?id=4#contact` 
 
**Catatan hasil pengujian:** 
 
[Tautan edit berhasil diuji pada data kontak. Nilai parameter id yang muncul pada URL sesuai dengan ID record yang dipilih. Setelah tautan diklik, halaman berhasil diarahkan ke bagian formulir Kontak. Tidak ditemukan kendala selama pengujian.] 
 
**Status pengujian:** [Berhasil] 
 
**Catatan kendala:** 
["Tidak ada".] 

## E.4 Pengujian Penerimaan dan Validasi Primary Key melalui GET 
 
**Hasil pengujian:** 
 
| Parameter ID | Kondisi yang Diuji       | Hasil Aktual             | 
| ------------ | ------------------------ | ------------------------ | 
| `2`          | Bilangan bulat positif   | [Lolos validasi] | 
| `abc`        | Bukan bilangan bulat     | [Ditolak]       | 
| `0`          | Di bawah batas minimal 1 | [Ditolak]       | 
 
**Contoh URL yang diuji:** 
 - ID valid: `index.php?id=2#contact` 
 - ID tidak valid: `index.php?id=abc#contact` 
 - ID tidak valid: `index.php?id=0#contact` 
 
**Catatan hasil pengujian:** 

[Pengujian berhasil dilakukan sesuai hasil yang diharapkan. ID 2 diterima tanpa menampilkan pesan kesalahan validasi. Sementara itu, nilai abc dan 0 ditolak dan menampilkan pesan "ID data tidak valid".] 
 
**Status pengujian:** [Berhasil] 
 
**Catatan kendala:** 
["Tidak ada".] 

## F.7 Pengujian Pengambilan Satu Record Menggunakan MySQLi Prepared Statement 
 
### 1. Kueri SELECT 
 
Kueri yang digunakan untuk mengambil satu record berdasarkan primary key: 
 
```sql 
SELECT * FROM tbl_kontak_2622500023 WHERE id = ? 
``` 
 
### 2. Penggunaan MySQLi Prepared Statement 
 - `mysqli_prepare()`: menyiapkan statement SELECT. 
 - `mysqli_stmt_bind_param()`: mengikat parameter ID menggunakan tipe `i` (integer). 
 - `mysqli_stmt_execute()`: menjalankan statement. 
 - `mysqli_stmt_get_result()`: mengambil hasil kueri. 
 - `mysqli_fetch_assoc()`: mengambil satu record dalam bentuk larik asosiatif. 
 - `mysqli_free_result()`: melepaskan hasil kueri. 
 - `mysqli_stmt_close()`: menutup statement. 
 
### 3. Penanganan Kondisi 
 
| Kondisi                   | Pesan aplikasi                           | 
| ------------------------- | ---------------------------------------- | 
| Persiapan statement gagal | Kueri pengambilan data gagal disiapkan.  | 
| Eksekusi kueri gagal      | Kueri pengambilan data gagal dijalankan. | 
| Hasil kueri gagal dibaca  | Hasil pengambilan data gagal dibaca.     | 
| Record tidak ditemukan    | Data dengan ID tersebut tidak ditemukan. | 
| Record ditemukan          | Data berhasil ditemukan.                 | 
 
### 4. Hasil Pengujian 
 
| ID yang Diuji | Kondisi Record        | Pesan Aktual                              | Hasil                 | 
| ------------- | --------------------- | ----------------------------------------- | --------------------- | 
| 2             | Record tersedia       | [Data berhasil ditemukan]                 | [Sesuai]              | 
| 122           | Record tidak tersedia | [Data dengan ID tersebut tidak ditemukan] | [Sesuai]              | 
 
### 5. Catatan Hasil Pengujian 
[Pengujian berhasil dilakukan sesuai hasil yang diharapkan. Aplikasi berhasil mengambil dan menampilkan record berdasarkan ID yang dimasukkan. Jika ID tidak ditemukan dalam database, aplikasi juga berhasil menampilkan pesan bahwa data tersebut tidak ditemukan, begitupun sebaliknya.] 
 
**Status pengujian:** [Berhasil] 
 
**Catatan kendala:** 
["Tidak ada".] 

## G.1 Penentuan Sumber Nilai Formulir 
 
**Variabel yang digunakan:** 
 
| Variabel           | Fungsi                                                     | 
| ------------------ | ---------------------------------------------------------- | 
| `$modeEdit`        | Menentukan apakah URL memuat parameter `id`                | 
| `$recordDitemukan` | Menentukan apakah record berhasil diperoleh melalui SELECT | 
| `$nilaiForm`       | Menentukan sumber nilai awal formulir                      | 
| `$oldInput`        | Mempertahankan masukan sebelumnya pada formulir tambah     | 
 
**Hasil pemeriksaan kode:** 
 - Kode pengambilan `$oldInput` dari session: [Tetap tersedia] 
 - Deklarasi `$modeEdit`: [Sesuai] 
 - Deklarasi `$recordDitemukan`: [Sesuai] 
 - Penentuan `$nilaiForm`: [Sesuai] 
 
**Catatan hasil pemeriksaan:** 
[Pemeriksaan menunjukkan bahwa sumber nilai formulir telah dibedakan dengan benar. Ketika record berhasil ditemukan, formulir menggunakan $dataEdit sebagai sumber nilai awal. Sementara itu, pada mode tambah, formulir tetap menggunakan $oldInput untuk mempertahankan input sebelumnya dari session. Dengan demikian, data record hasil SELECT dan old input dari proses CREATE sudah memiliki sumber nilai yang berbeda.] 
 
**Status pemeriksaan:** [Sesuai] 
 
**Catatan kendala:** 
["Tidak ada".] 

## G. 2 Pengolahan Data Minat untuk Checkbox 
 
**Kode pengolahan:** 
 
```php 
$minatForm = $recordDitemukan 
    ? array_map("trim", explode(",", $dataEdit["minat"])) 
    : ($oldInput["minat"] ?? []); 
``` 
 
**Hasil pemeriksaan kode:** 
 - Sumber data mode edit: `$dataEdit["minat"]` 
 - Pemisah data: koma (`,`) 
 - Fungsi pemisah teks: `explode()` 
 - Fungsi penghapus spasi: `array_map("trim", ...)` 
 - Sumber data mode tambah: `$oldInput["minat"]` 
 
**Contoh perubahan data:** 
 
Data teks: `HTML, CSS` 
 
Hasil larik: `["HTML", "CSS"]` 
 
**Catatan hasil pemeriksaan:** 
 
[Kode pengolahan data minat telah sesuai. Data minat dari database berhasil diolah menjadi larik dengan memisahkan setiap pilihan berdasarkan tanda koma dan menghapus spasi yang tidak diperlukan. Jika menggunakan mode tambah, data minat tetap mengambil pilihan dari $oldInput.] 
 
**Status pemeriksaan:** [Sesuai] 
 
**Catatan kendala:** 
["Tidak ada".] 

## G.3 Penerapan Nilai Awal pada Input dan Textarea 
 
**Elemen formulir yang diperbarui:** 
 
| Elemen   | Sumber nilai             | Pengamanan keluaran | 
| -------- | ------------------------ | ------------------- | 
| Nama     | `$nilaiForm["nama"]`     | `bersihkan()`       | 
| Email    | `$nilaiForm["email"]`    | `bersihkan()`       | 
| Semester | `$nilaiForm["semester"]` | `bersihkan()`       | 
| Tanggal  | `$ nilaiForm["tanggal"]` | `bersihkan()`       | 
| Pesan    | `$nilaiForm["pesan"]`    | `bersihkan()`       | 
 
**Hasil pemeriksaan kode:** 
 - Input nama: [Sesuai] 
 - Input email: [Sesuai] 
 - Input semester: [Sesuai] 
 - Input tanggal: [Sesuai] 
 - Textarea pesan: [Sesuai] 
 
**Catatan hasil pemeriksaan:** 
 
[Pemeriksaan menunjukkan bahwa kelima elemen formulir sudah menggunakan $nilaiForm sebagai sumber nilai awal dan bersihkan() sebelum nilai ditampilkan ke HTML. Dengan demikian, input nama, email, semester, tanggal, dan textarea pesan sudah sesuai dengan ketentuan G.3.] 
 
**Status pemeriksaan:** [Sesuai] 
 
**Catatan kendala:** 
["Tidak ada".] 

## G.4 Pengujian Prefill Radio, Checkbox, dan Select 
 
**Data pilihan pada record yang diuji:** 
 - ID record: [2] 
 - Jenis pesan: [Pertanyaan] 
 - Minat: [HTML] 
 - Program studi: [Teknik Informatika] 
 
**Hasil pemeriksaan formulir edit:** 
 
| Elemen               | Data pada record        | Hasil tampilan        | 
| -------------------- | ----------------------- | --------------------- | 
| Radio jenis pesan    | [pertanyaan]            | [Sesuai]              | 
| Checkbox HTML        | [Dipilih]               | [Sesuai]              | 
| Checkbox CSS         | [Dipilih]               | [Sesuai]              | 
| Select program studi | [Teknik Informatika]    | [Sesuai]              | 
 
**Pemeriksaan formulir tambah:** 
 - Radio jenis pesan: [Sesuai] 
 - Checkbox minat: [Sesuai] 
 - Select program studi: [Sesuai] 
 
**Catatan hasil pengujian:** 
 
[Pengujian menunjukkan bahwa pilihan radio, checkbox, dan select pada formulir edit berhasil ditampilkan sesuai dengan data yang tersimpan pada record. Selain itu, mekanisme old input pada formulir tambah tetap berfungsi sehingga pilihan sebelumnya dapat ditampilkan kembali ketika diperlukan.] 
 
**Status pengujian:** [Berhasil] 
 
**Catatan kendala:** 
["Tidak ada".] 

## G.5 Pengujian Mode Formulir Tambah dan Edit 
  
### 1. Mode Tambah 

- Tombol Kirim: [Ditampilkan] 
- Tombol Batal: [Ditampilkan] 
- Validasi JavaScript: [Berfungsi] 

### 2. Mode Edit 

- Data awal formulir: [Sesuai] 
- Tombol Kirim: [Tidak ditampilkan] 
- Tombol Batal: [Tidak ditampilkan] 
- Keterangan penyimpanan perubahan P14: [Ditampilkan] 
- Pengiriman formulir edit: [Dicegah]

**Catatan hasil pengujian:** 

[Pemeriksaan menunjukkan bahwa formulir tambah tetap berfungsi seperti sebelumnya. Sementara itu, formulir edit hanya menampilkan data awal dari record yang dipilih dan pengiriman formulir telah dinonaktifkan sesuai ketentuan P13.] 

**Batas implementasi P13:** 

Formulir edit belum memiliki mekanisme penyimpanan perubahan. Operasi UPDATE akan dikembangkan pada P14. 

**Status pengujian:** [Berhasil] 

**Catatan kendala:** 
["Tidak ada".] 