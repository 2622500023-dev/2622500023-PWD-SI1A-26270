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