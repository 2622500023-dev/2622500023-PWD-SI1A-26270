# PWD – Pertemuan 14 (UPDATE II) 
 
## Identitas Pengembangan 
 - Mata kuliah: Pemrograman Web Dasar 
 - Pertemuan: 14 
 - Topik: CRUD 
 – UPDATE II: Validasi dan Penyimpanan Perubahan Data 
 - Direktori pengembangan: `pertemuan-14/` 
 - Baseline: Kode final P13 
 
## Ruang Lingkup P14 
 
Pengembangan P14 melanjutkan aplikasi P13 dengan menambahkan proses validasi dan penyimpanan 
perubahan data melalui operasi UPDATE pada tabel `tbl_kontak_2622500023`. 
 
Ruang lingkup pengembangan meliputi: 
 
1. Pemrosesan formulir edit menggunakan metode POST. 
2. Validasi primary key dan data masukan di sisi peladen. 
3. Normalisasi masukan sebelum penyimpanan. 
4. Penyimpanan perubahan menggunakan MySQLi Prepared Statement. 
5. Penerapan PRG dan flash message berbasis session. 
6. Pemertahanan nilai masukan ketika validasi atau UPDATE tidak berhasil. 
7. Pengujian UPDATE dan verifikasi hasil melalui READ. 
8. Dokumentasi dan pengelolaan perkembangan kode menggunakan Git/GitHub. 
 
Operasi CREATE dan READ dari P13 tetap dipertahankan. Operasi DELETE tidak termasuk dalam pembahasan 
P14. 
 
## Catatan Tahapan Pengembangan 
 
**Tahap A – Pendahuluan** 
 - Posisi P14: Melanjutkan proses UPDATE dari pemilihan data dan formulir edit pada P13. 
 - Fokus pengembangan: Validasi dan penyimpanan perubahan data. 
 - Status: Ruang lingkup pengembangan telah dipahami. 
 - Perubahan kode: Belum dilakukan pada tahap ini. 

 ## B.1 Pemeriksaan Artefak P13 
 - Direktori sumber: `pertemuan-13/` 
 - Status aplikasi: [Dapat dijalankan] 
 - Tampilan profil dan navigasi: [Berfungsi] 
 - Fitur READ: [Data berhasil ditampilkan] 
 - Formulir edit: [Data record berhasil ditampilkan] 
 - Fitur CREATE: [Berhasil] 
 
**Catatan hasil pemeriksaan:** 
 
[Aplikasi P13 berhasil dijalankan melalui localhost. Tampilan profil dan navigasi berfungsi dengan baik. Daftar data kontak berhasil ditampilkan melalui fitur READ. Ketika tombol Edit dipilih, formulir edit menampilkan data sesuai dengan record yang dipilih. Formulir tambah juga dapat ditampilkan dan digunakan untuk menambahkan data kontak baru. Secara keseluruhan, fitur yang telah dikembangkan pada P13 berjalan dengan baik.] 
 
**Status pemeriksaan:** [Berhasil] 
 
**Catatan kendala:** 
 
["Tidak ada".] 

## B.2 Pemeriksaan Struktur Direktori dan Lingkungan Pengembangan 
 
**Lokasi direktori proyek:** 
 
`C:/laragon/www/2622500023-PWD-SI1A-26270-1/pertemuan-14/` 
 
**Hasil pemeriksaan struktur direktori:** 
 - `index.php`: [Tersedia] 
 - `fungsi.php`: [Tersedia] 
 - `koneksi.php`: [Tersedia] 
 - `script.js`: [Tersedia] 
 - `style.css`: [Tersedia] 
 - `README.md`: [Tersedia] 
 - `database p13.sql`: [Tersedia] 
 - Direktori `img/` dan berkas `foto-profil.jpg`: [Tersedia] 
 
**Hasil pemeriksaan layanan:** 
 - Apache: [Berjalan] 
 - MySQL: [Berjalan] 
 
**Alamat aplikasi P14:** 
 
`http://localhost/2622500023-PWD-SI1A-26270-1/pertemuan-14/` 
 
**Hasil pengujian aplikasi:** 
 - Halaman utama: [Dapat diakses] 
 - Tampilan profil dan navigasi: [Sesuai] 
 - Penyajian data kontak: [Data berhasil ditampilkan] 
 
**Catatan hasil pemeriksaan:** 
 
[Struktur direktori P14 beserta berkas pendukung tersedia sesuai ketentuan. Layanan Apache dan MySQL berjalan dengan baik. Aplikasi berhasil diakses melalui localhost, tampilan profil dan navigasi sesuai, serta data kontak berhasil ditampilkan.] 
 
**Status pemeriksaan:** [Berhasil] 
 
**Catatan kendala:** 
 
["Tidak ada".] 

## B.3 Pemeriksaan Basis Data dan Tabel Kontak 
 - Nama basis data: `db_pwd_2622500023` 
 - Nama tabel: `tbl_kontak_2622500023` 
 - Atribut primary key: `id` 
 - Tipe data `id`: `INT` 
 - `AUTO_INCREMENT`: [Ya] 
 - Jumlah record saat pemeriksaan: [8] 
 - Record yang tersedia untuk pengujian: [2] 
 
**Hasil pemeriksaan:** 
 - Basis data tersedia: [Ya] 
 - Tabel kontak tersedia: [Ya] 
 - Struktur atribut sesuai: [Ya] 
 - Primary key dan `AUTO_INCREMENT` sesuai: [Ya] 
 - Record kontak tersedia : [Ya] 
 
**Catatan hasil pemeriksaan:** 
 
[Basis data dan tabel kontak tersedia. Struktur atribut sesuai dengan ketentuan, primary key id menggunakan INT dan AUTO_INCREMENT, serta record kontak tersedia dan dapat digunakan untuk pengujian.] 
 
**Status pemeriksaan:** [Berhasil] 
 
**Catatan kendala:** 

[Tidak ada.] 

## C. Pemahaman Alur Validasi dan Penyimpanan Perubahan Data 
 
Materi yang telah dipelajari: 
 
1. Alur UPDATE tahap kedua. 
2. Pengiriman data formulir edit menggunakan POST. 
3. Pemeriksaan metode permintaan dan aksi formulir. 
4. Validasi primary key sebelum UPDATE. 
5. Normalisasi dan validasi data masukan. 
6. Penyimpanan perubahan menggunakan MySQLi Prepared Statement. 
7. Pola Post-Redirect-Get (PRG) dan flash message. 
8. Pemertahanan nilai masukan menggunakan session. 
9. Verifikasi perubahan melalui operasi READ. 
 
**Hasil pemahaman:** 
 
[Saya memahami bahwa proses UPDATE P14 dilakukan secara bertahap, mulai dari pengiriman formulir edit, validasi data dan primary key, hingga penyimpanan perubahan ke database. Setiap tahap saling berkaitan untuk memastikan data yang diperbarui sesuai record yang dipilih dan hasilnya dapat diperiksa kembali melalui fitur READ.]
 
**Status pembelajaran:** [Selesai] 
 
**Perubahan kode:** Belum ada. Pembahasan bagian C berfokus pada pemahaman konsep dan alur 
pengembangan P14. 

 ## D.1 Pemeriksaan Struktur Formulir Edit 

 - Berkas yang diperiksa: `index.php` 
 - Elemen formulir: `#contactForm` 
 - Metode formulir: `POST` 
 - Tujuan pengiriman: `index.php` 
 - Pencegahan pengiriman pada mode edit: [Ditemukan] 
 - Data lama pada formulir edit: [Ditampilkan] 
 - Tombol formulir tambah: [Tersedia] 
 
**Hasil pemeriksaan aktual:** 
 
[Struktur formulir pada mode tambah dan mode edit telah sesuai dengan ketentuan modul. Formulir menggunakan metode POST dengan tujuan pengiriman ke index.php. Pada mode edit, data lama berhasil ditampilkan dan pengiriman formulir masih dicegah. Sementara itu, pada mode tambah, tombol Kirim dan Batal tetap tersedia.]
 
**Status pemeriksaan:** [Selesai] 

## D.2 Mengaktifkan Pengiriman Formulir Edit 

 - Berkas: `index.php` 
 - Lokasi perubahan: Elemen pembuka `#contactForm` 
 - Metode pengiriman: `POST` 
 - Atribut `onsubmit="return false;"`: [Sudah dihapus] 
 
**Hasil pemeriksaan aktual:** 
 
[Atribut onsubmit="return false;" telah dihapus dari elemen formulir #contactForm. Formulir edit sekarang sudah dapat dikirim menggunakan metode POST ke index.php. Struktur kelas formulir dan atribut data-validation pada mode tambah tetap dipertahankan. Namun, proses UPDATE belum dapat dilakukan karena informasi aksi dan primary key belum ditambahkan.] 
 
**Status:** [Selesai] 
 
**Catatan:** Pengiriman formulir telah diaktifkan. Informasi aksi dan primary key akan ditambahkan 
pada tahap berikutnya. 

## D.3 Menambahkan Aksi Formulir dan Primary Key

 - Berkas: `index.php` 
 - Lokasi penambahan: Setelah elemen pembuka `<form>` dan sebelum `form-feedback`. 
 - Input tersembunyi `aksi`: [Sudah ditambahkan] 
 - Input tersembunyi `id` pada mode edit: [Sudah ditambahkan] 
 
**Hasil pemeriksaan formulir edit:** 
 - Nilai `aksi`: [update] 
 - Nilai `id`: [2] 
 
**Hasil pemeriksaan formulir tambah:** 
 - Nilai `aksi`: [tambah] 
 
**Status:** [Selesai] 
 
**Catatan kendala:** 
 
["Tidak ada".] 

## D.4 Pemisahan Tombol Formulir Tambah dan Edit 
 
**Hasil pemeriksaan formulir tambah:** 
 - Tombol Kirim: [Ditampilkan] 
 - Tombol Batal: [Ditampilkan] 
 
**Hasil pemeriksaan formulir edit:** 
 - Tombol Simpan Perubahan: [Ditampilkan] 
 - Tautan Batal: [Ditampilkan] 
 - Tujuan tautan Batal: [Sesuai] 
 
**Hasil pemeriksaan record tidak ditemukan:** 
 - Tombol pengiriman formulir: [Tidak ditampilkan] 
 
**Catatan hasil pengujian:** 
 
[Pemeriksaan berhasil dilakukan pada mode tambah dan mode edit. Pada mode tambah, tombol Kirim dan Batal ditampilkan seperti semestinya. Pada mode edit dengan record yang ditemukan, tombol Simpan Perubahan dan tautan Batal berhasil ditampilkan. Tautan Batal juga mengarahkan kembali ke bagian formulir Kontak. Sementara itu, apabila record tidak ditemukan, tombol pengiriman formulir tidak ditampilkan.] 
 
**Status:** [Selesai] 
 
**Catatan kendala:** 
 
["Tidak ada".] 

## E.1 Pemeriksaan Metode Permintaan 
 - Berkas: `index.php` 
 - Pemeriksaan: `$_SERVER["REQUEST_METHOD"] === "POST"` 
 - Kondisi pemeriksaan: [Tetap tersedia] 
- Posisi pemeriksaan: Sebelum pemrosesan data formulir. 
 
**Hasil pemeriksaan aktual:** 
 
[Pemeriksaan metode permintaan menggunakan $_SERVER["REQUEST_METHOD"] === "POST" sudah tersedia pada berkas index.php. Kondisi tersebut berada sebelum proses pengambilan dan pemrosesan data formulir, sehingga pemrosesan hanya dijalankan ketika formulir dikirim menggunakan metode POST. Kode yang sudah tersedia tetap dipertahankan tanpa penambahan kode baru.] 
 
**Status:** [Selesai] 

## E.2 Pemeriksaan Aksi Formulir 
 - Berkas: `index.php` 
 - Variabel aksi: `$aksiForm` 
 - Nilai yang diizinkan: `tambah` dan `update` 
 - Pemeriksaan menggunakan: `in_array()` 
 - Penanganan aksi tidak valid: Session, redirect, dan `exit`. 
 
**Hasil pemeriksaan aktual:** 
 
[Kode pemeriksaan aksi formulir telah ditambahkan di dalam blok POST, sebelum proses pengambilan data formulir. Variabel $aksiForm digunakan untuk membaca nilai aksi yang dikirim melalui $_POST. Pemeriksaan menggunakan in_array() memastikan bahwa hanya aksi tambah dan update yang diizinkan. Jika aksi tidak sesuai, aplikasi menyimpan pesan kesalahan ke session, melakukan redirect ke index.php#contact, dan menghentikan pemrosesan menggunakan exit. Nilai aksi tersebut juga telah disesuaikan dengan hidden input pada formulir tambah dan edit.] 
 
**Status:** [Selesai] 
 
**Catatan kendala:** 
 
["Tidak ada".] 


## E.3 Validasi Primary Key 
 - Berkas: `index.php` 
 - Variabel masukan: `$idInput` 
 - Variabel hasil validasi: `$idUpdate` 
 - Sumber nilai: `$_POST["id"]` 
 - Fungsi validasi: `FILTER_VALIDATE_INT` 
 - Batas minimum: `1` 
 - Penanganan primary key tidak valid: Session, redirect, dan `exit`. 
 
**Hasil pemeriksaan aktual:** 
 
[Validasi primary key sudah ditambahkan setelah pemeriksaan aksi formulir dan sebelum proses pengambilan data. ID diambil dari $_POST["id"] dan diperiksa menggunakan FILTER_VALIDATE_INT dengan batas minimum 1. Validasi hanya dijalankan pada aksi update. Jika ID tidak valid, aplikasi menampilkan pesan kesalahan melalui session, melakukan redirect, dan menghentikan pemrosesan.] 
 
**Status:** [Selesai] 

## E.4 Pemeriksaan Penanganan Permintaan Tidak Valid 
 
**Hasil pemeriksaan kode:** 
 - Aksi formulir tidak valid: [Ditangani] 
 - Primary key tidak valid: [Ditangani] 
 - Pesan kesalahan disimpan melalui session: [Ya] 
 - Redirect dilakukan: [Ya] 
 - Pemrosesan dihentikan menggunakan `exit`: [Ya] 
 - Urutan pemeriksaan: [Sesuai] 
 
**Catatan hasil pemeriksaan:** 
 
[Pemeriksaan berhasil dilakukan pada blok POST. Penanganan aksi formulir dan primary key yang tidak valid sudah tersedia. Keduanya menyimpan pesan kesalahan melalui session, melakukan redirect, dan menghentikan pemrosesan menggunakan exit sebelum data formulir diproses.] 
 
**Status:** [Selesai] 
 
**Catatan kendala:** 
 
["Tidak ada".] 

## F.1 Pengambilan Data Masukan Formulir 
 - Berkas: `index.php` 
 - Sumber data: `$_POST` 
 - Data teks: nama, email, semester, tanggal, jenis pesan, program studi, dan pesan. 
 - Data checkbox: `minat` 
 - Pemeriksaan tipe data: `is_string()` dan `is_array()` 
 - Pembatasan pilihan checkbox: `HTML` dan `CSS` 
 - Penghapusan pilihan ganda: `array_unique()` 
 
**Hasil pemeriksaan aktual:** 
 
[Pengambilan data formulir pada index.php sudah menggunakan sumber $_POST. Seluruh data teks, yaitu nama, email, semester, tanggal, jenis pesan, program studi, dan pesan, diperiksa menggunakan is_string() serta trim(). Data checkbox minat diperiksa menggunakan is_array() dan dibatasi hanya pada pilihan HTML dan CSS. Pilihan ganda juga dihapus menggunakan array_unique().] 
 
**Status:** [Selesai] 
 
**Catatan kendala:** 
 
["Tidak ada".] 

## F.2 Normalisasi Data Masukan 
 - Normalisasi teks: `trim()` 
 - Pembatasan checkbox: `in_array()` dengan nilai `HTML` dan `CSS` 
 - Penghapusan duplikasi: `array_unique()` 
 - Penyusunan ulang indeks: `array_values()` 
 
**Hasil pemeriksaan aktual:** 
 
[Normalisasi data masukan sudah diterapkan pada index.php. Data teks menggunakan trim() untuk menghapus spasi di awal dan akhir. Pilihan checkbox dibatasi menggunakan in_array() agar hanya menerima HTML dan CSS. Selanjutnya, array_unique() digunakan untuk menghapus pilihan ganda dan array_values() untuk menyusun ulang indeks array.] 
 
**Status:** [Selesai] 
 
**Catatan kendala:** 
 
["Tidak ada".] 

## F.3 Validasi Data Masukan 
 
Validasi sisi peladen telah disesuaikan untuk memeriksa nama, email, semester, tanggal, jenis 
pesan, minat, program studi, dan pesan. 
 
**Hasil pemeriksaan aktual:** 
 - Nama: [Sesuai] 
 - Email: [Sesuai] 
 - Semester: [Sesuai] 
- Tanggal: [Sesuai] 
- Jenis pesan: [Sesuai] 
- Minat: [Sesuai] 
- Program studi: [Sesuai] 
- Pesan: [Sesuai] 
 
**Status:** [Selesai] 
 
**Catatan kendala:** 
 
["Tidak ada".] 

## F.4 Penyusunan Nilai Masukan 
 - Nama larik: `$oldInput` 
 - Jumlah elemen: 8 
 - Data yang disimpan: nama, email, semester, tanggal, jenis pesan, minat, program studi, dan pesan. 
 
**Hasil pemeriksaan aktual:** 
 
[Larik $oldInput sudah disusun dengan lengkap dan memuat delapan elemen data formulir. Setiap elemen menggunakan variabel hasil pengambilan dan normalisasi data. Nilai semester menggunakan $semesterForm, sedangkan pilihan checkbox menggunakan $minatValid.] 
 
**Status:** [Selesai] 
 
**Catatan kendala:** 
 
["Tidak ada".] 

## F.5 Penanganan Kesalahan Validasi 

- Pemeriksaan kesalahan: `count($errors) > 0` 
- Session pesan kesalahan: `$_SESSION["form_errors"]` 
- Session nilai masukan: `$_SESSION["old_input"]` 
- Penghapusan pesan keberhasilan sebelumnya: `unset($_SESSION["status_validasi"])` 
- Proses penyimpanan hanya dilanjutkan jika tidak terdapat kesalahan. 

**Hasil pemeriksaan aktual:** 

[Penanganan kesalahan validasi sudah diterapkan pada index.php. Jika terdapat kesalahan, pesan kesalahan disimpan ke dalam $_SESSION["form_errors"] dan nilai masukan sebelumnya disimpan ke dalam $_SESSION["old_input"]. Status validasi sebelumnya juga dihapus menggunakan unset(). Dengan demikian, pesan kesalahan dan nilai masukan dapat digunakan kembali setelah proses redirect.] 

**Status:** [Selesai] 

**Catatan kendala:** 

["Tidak ada".] 

## G.1 Pemeriksaan Keberadaan Record 
 - Berkas: `index.php` 
 - Variabel kueri: `$sqlCek` 
 - Tabel: `tbl_kontak_2622500023` 
 - Kondisi pencarian: `WHERE id = ?` 
 - Variabel statement: `$stmtCek` 
 - Variabel hasil pemeriksaan: `$recordAda` 
 - Parameter: `$idUpdate` 
- Tipe parameter: `i` 
 
**Hasil pemeriksaan aktual:** 
 
[Pemeriksaan keberadaan record sudah ditambahkan pada cabang aksi update di index.php. Kueri menggunakan SELECT id dengan placeholder ? untuk mencari data berdasarkan primary key. Parameter ID diikat menggunakan tipe integer (i). Hasil pemeriksaan disimpan dalam variabel $recordAda untuk mengetahui apakah record ditemukan.] 
 
**Status:** [Selesai] 
 
**Catatan kendala:** 
 
["Tidak ada".] 

## G.2 Penyusunan Kueri UPDATE 
 - Nama tabel: `tbl_kontak_nim` 
 - Variabel kueri: `$sqlUpdate` 
 - Jumlah atribut yang diperbarui: 8 
 - Kondisi record: `WHERE id = ?` 
 - Penggabungan pilihan minat: `implode(", ", $minatValid)` 
 **Hasil pemeriksaan aktual:** 
 
[Kueri UPDATE sudah disusun pada cabang aksi update di dalam index.php. Kueri digunakan untuk memperbarui delapan atribut data kontak, yaitu nama, email, semester, tanggal, jenis pesan, minat, program studi, dan pesan. Pemilihan record menggunakan kondisi WHERE id = ? berdasarkan primary key. Sebelum kueri disusun, pilihan minat digabungkan menggunakan implode(", ", $minatValid).] 
 
**Status:** [Selesai] 

## G.3 Persiapan Kueri UPDATE 
 - Fungsi: `mysqli_prepare()` 
 - Koneksi: `$koneksi` 
 - Kueri: `$sqlUpdate` 
 - Variabel statement: `$stmtUpdate` 
 
**Hasil pemeriksaan aktual:** 
 
[Persiapan kueri UPDATE sudah ditambahkan pada index.php menggunakan fungsi mysqli_prepare(). Fungsi tersebut menggunakan koneksi $koneksi dan kueri $sqlUpdate. Hasil persiapan statement disimpan ke dalam variabel $stmtUpdate untuk digunakan pada proses pengikatan parameter.] 
 
**Status:** [Selesai] 

## G.4 Pengikatan Parameter UPDATE 
 - Fungsi: `mysqli_stmt_bind_param()` 
 - Statement: `$stmtUpdate` 
 - String tipe: `ssisssssi` 
 - Jumlah parameter: 9 
 - Primary key: `$idUpdate` 
 
**Hasil pemeriksaan aktual:** 
 
[Pengikatan parameter UPDATE sudah ditambahkan menggunakan fungsi mysqli_stmt_bind_param(). Seluruh sembilan parameter telah disesuaikan dengan urutan placeholder pada kueri UPDATE. String tipe ssisssssi digunakan untuk membedakan data bertipe string dan integer, dengan $idUpdate sebagai primary key.] 
 
**Status:** [Selesai] 

## G.5 Eksekusi Kueri UPDATE 
 - Fungsi eksekusi: `mysqli_stmt_execute()` 
 - Statement: `$stmtUpdate` 
 - Pesan keberhasilan: `$_SESSION["status_validasi"]` 
 - Pesan kegagalan: `$_SESSION["form_errors"]` 
 - Pemertahanan nilai masukan: `$_SESSION["old_input"]` 
 - Penutupan statement: `mysqli_stmt_close()` 
 
**Hasil pemeriksaan aktual:** 
 
[Eksekusi kueri UPDATE sudah ditambahkan menggunakan fungsi mysqli_stmt_execute() setelah proses pengikatan parameter. Jika eksekusi berhasil, aplikasi menyimpan pesan keberhasilan ke session dan menghapus pesan kesalahan serta nilai masukan sebelumnya. Jika gagal, aplikasi menyimpan pesan kesalahan dan mempertahankan nilai masukan. Statement ditutup menggunakan mysqli_stmt_close().] 
 
**Status:** [Selesai] 

## G.6 Penanganan Hasil dan Kegagalan UPDATE 
**Hasil pemeriksaan kode:** 
-  Record tidak ditemukan atau tidak dapat diperiksa: [Ditangani] 
- Kueri UPDATE gagal disiapkan: [Ditangani] 
- Eksekusi UPDATE gagal: [Ditangani] 
- Eksekusi UPDATE berhasil: [Ditangani] 
- Nilai masukan dipertahankan ketika gagal: [Ya] 
- Statement ditutup: [Ya] 
- Kode CREATE P13 tetap dipertahankan: [Ya] 

**Catatan hasil pemeriksaan:** 

[Penanganan kegagalan proses UPDATE sudah ditambahkan pada index.php. Jika persiapan statement gagal, aplikasi menyimpan pesan kesalahan ke dalam $_SESSION["form_errors"] dan mempertahankan nilai masukan sebelumnya melalui $_SESSION["old_input"]. Penanganan keberhasilan dan kegagalan eksekusi juga sudah tersedia. Statement ditutup menggunakan mysqli_stmt_close() setelah proses eksekusi.] 

**Status:** 

[Selesai] 

**Catatan kendala:** 

["Tidak ada".] 

## H.1 Memahami Pola PRG 
- Metode pengiriman formulir: POST 
- Metode setelah redirect: GET 
- Fungsi redirect: `header()` 
- Penghentian pemrosesan: `exit` 
- Penyimpanan pesan sementara: Session 

**Hasil pemeriksaan aktual:** 

[Pola Post-Redirect-Get (PRG) sudah diterapkan pada index.php. Formulir menggunakan metode POST untuk mengirim data, kemudian aplikasi melakukan redirect menggunakan header() dan menghentikan pemrosesan dengan exit. Dengan pola ini, pemuatan ulang halaman tidak langsung mengirim ulang permintaan POST.] 

**Status:** 

[Selesai] 

## H.2 Penentuan Tujuan Redirect 
 - Variabel pemeriksaan: `$updateGagal` 
 - Kondisi: Aksi `update` dan terdapat pesan kesalahan. 
 - Tujuan ketika UPDATE gagal: `index.php?id={id}#contact` 
 - Tujuan ketika UPDATE berhasil: `index.php#contact` 
 - Fungsi redirect: `header()` 
 - Penghentian pemrosesan: `exit` 
 
**Hasil pemeriksaan aktual:** 
 
[Mekanisme redirect dikembangkan untuk membedakan hasil proses UPDATE. Jika UPDATE gagal, aplikasi mengarahkan kembali ke formulir edit dengan menyertakan ID record yang sama. Jika UPDATE berhasil, aplikasi mengarahkan pengguna ke halaman utama pada bagian Kontak. Pengalihan halaman dilakukan menggunakan header() dan diikuti exit.] 
 
**Status:** [Selesai] 
 
**Catatan kendala:** 
 
["Tidak ada".] 

## H.3 Pemertahanan Konteks Edit 
Hasil pemeriksaan kode:** 
- Kondisi kegagalan UPDATE: [Sesuai] 
- Primary key disertakan pada tujuan redirect ketika gagal: [Ya] 
- Tujuan redirect ketika gagal: `index.php?id={id}#contact` 
- Tujuan redirect ketika berhasil: `index.php#contact` 

**Catatan hasil pemeriksaan:** 

[Mekanisme redirect sudah mempertahankan konteks edit ketika proses UPDATE gagal dengan menyertakan ID record yang sama pada URL. Jika UPDATE berhasil, pengguna diarahkan ke halaman utama pada bagian Kontak tanpa menyertakan parameter ID.] 

**Status:** 

[Selesai] 


## H.4 Penampilan Flash Message 
Variabel pesan kesalahan: `$errors` 
- Variabel pesan keberhasilan: `$statusValidasi` 
- Tampilan pesan kesalahan: `form-feedback-error` 
- Tampilan pesan keberhasilan: `form-feedback-success` 
- Fungsi penanganan keluaran: `bersihkan()`

**Hasil pemeriksaan aktual:** 

- Pesan kesalahan: [Tersedia] 
- Pesan keberhasilan: [Tersedia] 
- Posisi pesan: [Sebelum formulir]

**Status:** 

[Selesai] 

 
## H.5 Pengelolaan Flash Message dan Session 

**Hasil pemeriksaan aktual:** 

- Pengambilan `form_errors`: [Sesuai] 
- Pengambilan `status_validasi`: [Sesuai] 
- Pengambilan `old_input`: [Sesuai] 
- Pemeriksaan `hasOldInput`: [Sesuai] 
- Pengambilan `blokir_form`: [Sesuai] 
- Penghapusan session setelah diambil: [Sesuai] 

**Status:** 

[Selesai] 

**Catatan kendala:**

["Tidak ada".] 

## I.1 Penyimpanan Nilai Masukan ke Session 

**Hasil pemeriksaan kode:** 
- Validasi gagal: [Tersedia] 
- Record tidak ditemukan: [Tersedia] 
- Kueri UPDATE gagal disiapkan: [Tersedia] 
- Eksekusi UPDATE gagal: [Tersedia] 

**Catatan hasil pemeriksaan:** 

[Pada index.php, `$_SESSION["old_input"] = $oldInput;` sudah tersimpan pada keempat kondisi gagal (validasi gagal, record tidak ditemukan, persiapan statement UPDATE gagal, eksekusi UPDATE gagal). Tidak ada penyimpanan berulang di luar kondisi kegagalan. Tidak ada perubahan kode pada tahap ini.] 

**Status pemeriksaan:** 

[Sesuai] 

**Catatan kendala:** 

["Tidak ada".] 

## I.2 Pengambilan Nilai Masukan dari Session 

**Hasil pemeriksaan kode:** 
- Pengambilan `$oldInput`: [Sesuai] 
- Deklarasi `$hasOldInput`: [Sesuai] 
- Penghapusan `$_SESSION["old_input"]`: [Sesuai] 
- Urutan penempatan kode: [Sesuai] 

**Catatan hasil pemeriksaan:** 

[Variabel `$hasOldInput = isset($_SESSION["old_input"]);` ditambahkan tepat setelah pengambilan `$oldInput` dan sebelum `unset()`, serta berada sebelum penentuan sumber nilai formulir.] 

**Status pemeriksaan:** 

[Sesuai] 

**Catatan kendala:** 

["Tidak ada".] 

## I.3 Penentuan Sumber Nilai Formulir 
**Hasil pemeriksaan kode:** 
- `$nilaiForm` menggunakan `$dataEdit` ketika record ditemukan dan tidak terdapat old input: [Sesuai] 
- `$nilaiForm` menggunakan `$oldInput` ketika old input tersedia: [Sesuai] 
- `$minatForm` menggunakan sumber nilai yang sesuai: [Sesuai] 

**Catatan hasil pemeriksaan:** 

[Kondisi `$nilaiForm` dan `$minatForm` diubah dari `!empty($oldInput)` menjadi `($recordDitemukan && !$hasOldInput)`. Blok konversi `is_string($minatForm)` yang lama dihapus karena sudah digantikan oleh kondisi baru.] 

**Status pemeriksaan:** 

[Sesuai] 

**Catatan kendala:** 

["Tidak ada".] 

## I.4 Pengujian Pemertahanan Nilai Formulir 
**Data record yang diuji:** 
- ID record: [2] 
- Nama: [Nadiyah Salma] 

**Hasil pengujian:** 
| Elemen formulir      | Hasil tampilan        | 
| -------------------- | --------------------- | 
| Nama                 | [Sesuai]              | 
| Email                | [Sesuai]              | 
| Semester             | [Sesuai]              | 
| Tanggal              | [Sesuai]              | 
| Radio jenis pesan    | [Sesuai]              | 
| Checkbox minat       | [Sesuai]              | 
| Select program studi | [Sesuai]              | 
| Pesan                | [Sesuai]              |

**Catatan hasil pengujian:** 
[Record dibuka melalui tautan Edit dan seluruh elemen formulir menampilkan data awal sesuai record. Pengujian dilakukan dengan mengubah beberapa isian dan mengisi semester dengan 0, lalu menekan tombol Simpan Perubahan. Validasi sisi peladen menolak data dan menampilkan pesan kesalahan "Semester harus berupa angka 1 sampai 14.". Setelah peramban diarahkan kembali ke formulir edit, seluruh nilai masukan yang dikirim sebelumnya berhasil ditampilkan kembali, termasuk pilihan radio, checkbox, dan select. Data pada daftar kontak tidak berubah.]

**Status pengujian:** 
[Berhasil] 

**Catatan kendala:** 
["Tidak ada".] 

## I.5 Pengujian Primary Key dan Record Tidak Ditemukan 

**Hasil pengujian primary key tidak valid:** 
- ID yang diuji: [abc] 
- Pesan kesalahan: [Ditampilkan] 
- Formulir: [Diblokir] 

**Hasil pengujian record tidak ditemukan:** 
- ID yang diuji: [99] 
- Pesan kesalahan: [Ditampilkan] 
- Formulir edit: [Ditampilkan] 
- Tombol Simpan Perubahan: [Tidak ditampilkan] 

**Catatan hasil pengujian:** 
[Pada ID tidak valid, aplikasi menampilkan pesan kesalahan dan menyimpan blokir_form pada session. Pada ID positif yang tidak memiliki record, aplikasi menampilkan pesan bahwa data tidak ditemukan dan tidak menyediakan tombol Simpan Perubahan.] 

**Status pengujian:** 
[Berhasil] 

**Catatan kendala:** 
["Tidak ada".] 

## J.1 Memastikan Pemisahan Aksi Formulir 

**Hasil pemeriksaan formulir tambah:** 

- Nilai `aksi`: tambah 
- Primary key: Tidak dikirimkan 

**Hasil pemeriksaan formulir edit:** 
- Nilai `aksi`: update 
- Primary key: [2] 

**Hasil pemeriksaan record tidak ditemukan:** 
- Aksi UPDATE: Tidak dikirimkan 
- Primary key UPDATE: Tidak dikirimkan 

**Catatan hasil pemeriksaan:** 
[Kode input hidden sudah tersedia tepat setelah elemen pembuka form (dari tahap D.3). Hasil pemeriksaan melalui Developer Tools menunjukkan formulir tambah mengirim aksi=tambah, formulir edit mengirim aksi=update beserta id record, dan mode edit dengan record tidak ditemukan tidak mengirim aksi maupun id. Tidak ada perubahan kode pada tahap ini.]

**Status:** 
[Selesai] 

## J.2 Memastikan Formulir Edit Berdasarkan Record 

**Hasil pemeriksaan record ditemukan:** 
- Data awal formulir: [Ditampilkan] 
- Tombol Simpan Perubahan: [Ditampilkan] 
- Tautan Batal: [Ditampilkan] 

**Hasil pemeriksaan record tidak ditemukan:** 
- Pesan data tidak ditemukan: [Ditampilkan] 
- Tombol pengiriman formulir: [Tidak ditampilkan] 

**Hasil pemeriksaan mode tambah:** 
- Tombol Kirim: [Ditampilkan] 
- Tombol Batal: [Ditampilkan] 

**Catatan hasil pengujian:** 
[Pada record yang ditemukan, formulir edit menampilkan data awal beserta tombol Simpan Perubahan dan tautan Batal yang mengarah ke index.php#contact. Pada ID yang tidak memiliki record, pesan data tidak ditemukan ditampilkan dan tombol pengiriman tidak tersedia. Pada mode tambah, tombol Kirim dan Batal tetap ditampilkan. Tidak ada perubahan kode pada tahap ini.] 

**Status:** 
[Selesai] 

## J.3 Menerapkan dan Menguji Kondisi Penampilan Formulir

- Kondisi penampilan: `if (!$blokirForm)` 
- Pengujian kondisi normal: Formulir ditampilkan 
- Pengujian sementara `$blokirForm = true`: [Formulir disembunyikan] 
- Setelah perintah sementara dihapus: [Formulir ditampilkan] 
- Perintah pengujian sementara: Sudah dihapus 

**Catatan hasil pengujian:** 
[Kondisi `<?php if (!$blokirForm): ?>` ditambahkan sebelum elemen pembuka form dan `<?php endif; ?>` setelah `</form>`. Pada kondisi normal formulir ditampilkan. Ketika `$blokirForm` diset true secara sementara, formulir tidak ditampilkan. Setelah perintah sementara dihapus, formulir kembali ditampilkan.] 

**Status:** [Selesai] 

## J.4 Memverifikasi Hasil UPDATE melalui READ 
 
**Data record yang diuji:** 
 - ID record: [2] 
 - Nama sebelum UPDATE: [Nadiyah Salma] 
 - Nama setelah UPDATE: [nanad] 
 
**Hasil pengujian:** 
 - Proses UPDATE: [Berhasil] 
 - Pesan keberhasilan: [Ditampilkan] 
 - Data terbaru pada READ: [Ditampilkan] 
 - Kesesuaian data hasil READ: [Sesuai] 
 
**Catatan hasil pengujian:** 
 
[Record dipilih melalui tautan Edit, lalu atribut [nama dan semester] diubah dan dikirim dengan tombol Simpan Perubahan. Setelah redirect, pesan "Perubahan data berhasil disimpan." ditampilkan dan data terbaru muncul pada daftar kontak. Record lain tidak berubah, dan data tetap tersedia setelah halaman dimuat ulang.] 
 
**Status:** [Berhasil] 
 
**Catatan kendala:** 
 
["Tidak ada".] 