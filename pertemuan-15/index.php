<?php 
session_start(); # P12 
require_once("fungsi.php"); 
require_once("koneksi.php"); # P11

// P11: Mengambil data kontak dari basis data menggunakan operasi READ. 
$sql = "SELECT * FROM tbl_kontak_2622500023"; 
$hasil = mysqli_query($koneksi, $sql); 

if (!$hasil) { 
  die("Kueri SELECT gagal dijalankan."); 
} 

// P11
$dataKontak = []; 
while ($baris = mysqli_fetch_assoc($hasil)) { 
  $dataKontak[] = $baris; 
} 

// P12/P14: Memproses formulir tambah dan edit.
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

  // P14: Mengambil aksi formulir.
  $aksiForm = is_string($_POST["aksi"] ?? null)
    ? $_POST["aksi"]
    : "";

  // P14: Memvalidasi aksi formulir.
  if (!in_array($aksiForm, ["tambah", "update", "hapus"], true)) {
  $_SESSION["form_errors"] = ["Aksi formulir tidak valid. Tidak ada perubahan data yang dilakukan."];
  $_SESSION["blokir_form"] = true;
  header("Location: index.php#contact");
  exit;
}

// P15: menambahkan aksi hapus 
if (!in_array($aksiForm, ["tambah", "update", "hapus"], true)) { 
  $_SESSION["form_errors"] = ["Aksi formulir tidak valid. Tidak ada perubahan data yang dilakukan."];
  $_SESSION["blokir_form"] = true;
    header("Location: index.php#contact");
    exit;
  }
 
// P15: Memvalidasi primary key sebelum proses DELETE. 
if ($aksiForm === "hapus") { 
  $idInput = is_string($_POST["id"] ?? null) ? trim($_POST["id"]) : ""; 
  $idHapus = filter_var($idInput, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]); 
 
  if ($idHapus === false) { 
    $_SESSION["form_errors"] = ["ID data tidak valid. Penghapusan tidak dapat dilakukan."]; 
     unset($_SESSION["status_validasi"], $_SESSION["old_input"]); 
  } else { 
    $sqlDelete = "DELETE FROM tbl_kontak_2622500023 WHERE id = ?"; 
$stmtDelete = mysqli_prepare($koneksi, $sqlDelete); 
 
if (!$stmtDelete) { 
  $_SESSION["form_errors"] = ["Kueri DELETE gagal disiapkan."]; 
  unset($_SESSION["status_validasi"], $_SESSION["old_input"]); 
} else { 
  mysqli_stmt_bind_param($stmtDelete, "i", $idHapus); 
 
  if (mysqli_stmt_execute($stmtDelete)) { 
  if (mysqli_stmt_affected_rows($stmtDelete) === 1) { 
$_SESSION["status_validasi"] = "Data berhasil dihapus."; 
unset($_SESSION["form_errors"], $_SESSION["old_input"]); 
} else { 
$_SESSION["form_errors"] = ["Data tidak ditemukan atau tidak ada data yang dihapus."]; 
unset($_SESSION["status_validasi"], $_SESSION["old_input"]); 
} 
} else { 
$_SESSION["form_errors"] = ["Penghapusan data gagal dijalankan."]; 
unset($_SESSION["status_validasi"], $_SESSION["old_input"]); 
} 
mysqli_stmt_close($stmtDelete); 
} 
} 
 
  header("Location: index.php#contact"); 
  exit; 
}

  // P14: Memvalidasi ID untuk proses UPDATE.
  $idUpdate = null;

  if ($aksiForm === "update") {
    $idInput = is_string($_POST["id"] ?? null)
      ? trim($_POST["id"])
      : "";

    $idUpdate = filter_var(
      $idInput,
      FILTER_VALIDATE_INT,
      ["options" => ["min_range" => 1]]
    );

    if ($idUpdate === false) {
      $_SESSION["form_errors"] = ["ID data tidak valid. Perubahan tidak dapat disimpan."];
      $_SESSION["old_input"] = [];
      $_SESSION["blokir_form"] = true;
      header("Location: index.php#contact");
      exit;
    }
  } 
$nama = is_string($_POST["nama"] ?? null) 
  ? trim($_POST["nama"]) 
  : ""; 
 
$email = is_string($_POST["email"] ?? null) 
  ? trim($_POST["email"]) 
  : ""; 
 
$semesterForm = is_string($_POST["semester"] ?? null) 
  ? trim($_POST["semester"]) 
  : ""; 
 
$tanggal = is_string($_POST["tanggal"] ?? null) 
  ? trim($_POST["tanggal"]) 
  : ""; 
 
$jenisPesan = is_string($_POST["jenis_pesan"] ?? null) 
  ? trim($_POST["jenis_pesan"]) 
  : ""; 
 
$prodi = is_string($_POST["prodi"] ?? null) 
  ? trim($_POST["prodi"]) 
  : ""; 
 
$pesan = is_string($_POST["pesan"] ?? null) 
  ? trim($_POST["pesan"]) 
  : ""; 

 // Mengambil data checkbox. 
$minatInput = $_POST["minat"] ?? []; 
$minatValid = []; 

if (is_array($minatInput)) { 
  foreach ($minatInput as $pilihan) { 
    if (is_string($pilihan) && in_array($pilihan, ["HTML", "CSS"], true)) { 
      $minatValid[] = $pilihan; 
    } 
  } 
}
$minatValid = array_values(array_unique($minatValid));

    // Validasi nama.
    if (strlen($nama) < 3 || strlen($nama) > 50) {
      $errors[] = "Nama harus diisi 3 sampai 50 karakter.";
    }

    // Validasi email.
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
      $errors[] = "Alamat email tidak valid.";
    }

    // Validasi semester.
    $semesterValid = filter_var($semesterForm, FILTER_VALIDATE_INT);
    if ($semesterValid === false || $semesterValid < 1 || $semesterValid > 14) {
      $errors[] = "Semester harus berupa angka 1 sampai 14.";
    }

    // Validasi tanggal.
    $tanggalValid = false;
    if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
      $bagianTanggal = explode("-", $tanggal);
      $tanggalValid = checkdate(
        (int) $bagianTanggal[1],
        (int) $bagianTanggal[2],
        (int) $bagianTanggal[0]
      );
    }

    if (!$tanggalValid) {
      $errors[] = "Tanggal kunjungan tidak valid.";
    }

    // Validasi jenis pesan.
    if (!in_array($jenisPesan, ["pertanyaan", "saran"], true)) {
      $errors[] = "Jenis pesan tidak valid.";
    }

    // Validasi topik yang diminati.
    if (count($minatValid) === 0) {
      $errors[] = "Pilih minimal satu topik yang diminati.";
    }

    // Validasi program studi.
    if (!in_array($prodi, ["SI", "TI"], true)) {
      $errors[] = "Program studi tidak valid.";
    }

    // Validasi pesan.
    if ($pesan === "" || strlen($pesan) > 300) {
      $errors[] = "Pesan harus diisi dan maksimal 300 karakter.";
    }

    // Menyimpan input untuk ditampilkan kembali jika validasi atau simpan gagal.
    $oldInput = [
      "nama"        => $nama,
      "email"       => $email,
      "semester"    => $semesterForm,
      "tanggal"     => $tanggal,
      "jenis_pesan" => $jenisPesan,
      "minat"       => $minatValid,
      "prodi"       => $prodi,
      "pesan"       => $pesan
    ];
  
    if (count($errors) > 0) {
  $_SESSION["form_errors"] = $errors;
  $_SESSION["old_input"] = $oldInput;
  unset($_SESSION["status_validasi"]);

      } elseif ($aksiForm === "update") {

  // Memeriksa apakah data dengan ID tersebut tersedia.
  $sqlCek = "SELECT id FROM tbl_kontak_2622500023 WHERE id = ?";
  $stmtCek = mysqli_prepare($koneksi, $sqlCek);
  $recordAda = false;

  if ($stmtCek) {
    mysqli_stmt_bind_param($stmtCek, "i", $idUpdate);

    if (mysqli_stmt_execute($stmtCek)) {
      $hasilCek = mysqli_stmt_get_result($stmtCek);
      $recordAda = $hasilCek && mysqli_num_rows($hasilCek) === 1;

      if ($hasilCek) {
        mysqli_free_result($hasilCek);
      }
    }

    mysqli_stmt_close($stmtCek);
  }

  if (!$recordAda) {
    $_SESSION["form_errors"] = [
      "Data yang akan diubah tidak ditemukan atau tidak dapat diperiksa."
    ];
    $_SESSION["old_input"] = $oldInput;
    unset($_SESSION["status_validasi"]);

  } else {

    $minat = implode(", ", $minatValid);

    $sqlUpdate = "UPDATE tbl_kontak_2622500023
      SET nama = ?, email = ?, semester = ?, tanggal = ?,
          jenis_pesan = ?, minat = ?, prodi = ?, pesan = ?
      WHERE id = ?";

    $stmtUpdate = mysqli_prepare($koneksi, $sqlUpdate);

    if ($stmtUpdate) {
      mysqli_stmt_bind_param(
        $stmtUpdate,
        "ssisssssi",
        $nama,
        $email,
        $semesterValid,
        $tanggal,
        $jenisPesan,
        $minat,
        $prodi,
        $pesan,
        $idUpdate
      );

      if (mysqli_stmt_execute($stmtUpdate)) {
        $_SESSION["status_validasi"] = "Perubahan data berhasil disimpan.";
        unset($_SESSION["form_errors"], $_SESSION["old_input"]);
      } else {
        $_SESSION["form_errors"] = [
          "Perubahan data gagal disimpan ke database."
        ];
        $_SESSION["old_input"] = $oldInput;
        unset($_SESSION["status_validasi"]);
      }

      mysqli_stmt_close($stmtUpdate);

    } else {
      $_SESSION["form_errors"] = [
        "Kueri UPDATE gagal disiapkan."
      ];
      $_SESSION["old_input"] = $oldInput;
      unset($_SESSION["status_validasi"]);
    }
  }

      } else {

        // Menyiapkan kueri INSERT.
      $minat = implode(", ", $minatValid);
      $sqlInsert = "INSERT INTO tbl_kontak_2622500023
        (nama, email, semester, tanggal, jenis_pesan, minat, prodi, pesan)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

      $stmt = mysqli_prepare($koneksi, $sqlInsert);

      if ($stmt) {
      // Mengikat nilai ke parameter kueri.
        mysqli_stmt_bind_param(
          $stmt,
          "ssisssss",
          $nama,
          $email,
          $semesterValid,
          $tanggal,
          $jenisPesan,
          $minat,
          $prodi,
          $pesan
        );

        // Menjalankan kueri INSERT.
        if (mysqli_stmt_execute($stmt)) {
          $_SESSION["status_validasi"] =
            "Data berhasil disimpan ke database.";

          unset($_SESSION["form_errors"]);
          unset($_SESSION["old_input"]);
        } else {
          $_SESSION["form_errors"] = [
            "Data gagal disimpan ke database."
          ];

          $_SESSION["old_input"] = $oldInput;
          unset($_SESSION["status_validasi"]);
        }

        mysqli_stmt_close($stmt);
      } else {
        $_SESSION["form_errors"] = [
          "Kueri penyimpanan data gagal disiapkan."
        ];

        $_SESSION["old_input"] = $oldInput;
        unset($_SESSION["status_validasi"]);
      }
      }
 
  $updateGagal = (
  $aksiForm === "update" &&
  !empty($_SESSION["form_errors"])
);

$tujuan = $updateGagal
  ? "index.php?id=" . $idUpdate . "#contact"
  : "index.php#contact";

header("Location: " . $tujuan);
exit;
}

// P12: Mengambil pesan sementara dari session setelah redirect.
$statusValidasi = $_SESSION["status_validasi"] ?? "";
$errors = $_SESSION["form_errors"] ?? [];
$oldInput = $_SESSION["old_input"] ?? [];
$hasOldInput = isset($_SESSION["old_input"]); // P14
// P14 
$blokirForm = $_SESSION["blokir_form"] ?? false;

// Menghapus pesan sementara setelah diambil.
unset(
  $_SESSION["status_validasi"],
  $_SESSION["form_errors"],
  $_SESSION["old_input"]
);
// P14 
unset($_SESSION["blokir_form"]);

// P6: PHP dasar dan pemrograman sisi peladen 
// Bagian 1: Variabel dan konstanta 
$nim = "2622500023"; 
$namaMahasiswa = "Puteri Diana"; 
$programStudi = "SI"; 
$tahunAkademik = "2026/2027"; 
$semester = 1; 
$ipk = 3.75; 
$statusAktif = true; 
$catatanTambahan = null; 

const NAMA_MATA_KULIAH = "Pemrograman Web Dasar"; 
const PROFIL_GITHUB = "2622500023-dev"; 

// Bagian 2: Operator 
$batasSemester = 8; 
$sisaSemester = $batasSemester - $semester;
$semesterValid = $semester >= 1 && $semester <= $batasSemester;
$statusSemester = ($semesterValid && $statusAktif) ? "Sesuai rentang" : "Perlu diperiksa";
// Bagian 3: Percabangan if-elseif-else 
if ($semester < 3) { 
  $keteranganSemester = "Semester awal"; 
} elseif ($semester <= 6) { 
  $keteranganSemester = "Semester menengah"; 
} else { 
  $keteranganSemester = "Semester akhir"; 
}
$namaProdi = ($programStudi == "SI") ? "Sistem Informasi" : (($programStudi == "TI") ? "Teknik Informatika" : "Lainnya"); 
// Bagian 4: Percabangan switch-case-default 
switch ($programStudi) { 
  case "SI":
    $fokusProgramStudi = "Sistem informasi dan proses bisnis"; 
    break; 
  case "TI": 
    $fokusProgramStudi = "Komputasi dan pengembangan perangkat lunak"; 
    break; 
  default: 
    $fokusProgramStudi = "Belum ditentukan"; 
} 

// P7: Larik terindeks untuk menyimpan teknologi web yang dipelajari. 
$teknologiWeb = ["HTML", "CSS", "JavaScript", "PHP", "MySQL"]; 

// P13: Menerima dan memvalidasi ID record melalui GET.
$pesanEdit = "";
$dataEdit = null;
$idInput = "";

if (isset($_GET["id"])) {
  // Memastikan parameter ID berupa teks.
  $idInput = is_string($_GET["id"]) ? trim($_GET["id"]) : "";

  // Memvalidasi ID sebagai bilangan bulat positif.
  $idValid = filter_var(
    $idInput,
    FILTER_VALIDATE_INT,
    ["options" => ["min_range" => 1]]
  );

  if ($idValid === false) {
    $pesanEdit = "ID data tidak valid.";
  } else {
    // P13: Mengambil satu record berdasarkan ID.
    $sqlEdit = "SELECT * FROM tbl_kontak_2622500023 WHERE id = ?";
    $stmtEdit = mysqli_prepare($koneksi, $sqlEdit);

    if (!$stmtEdit) {
      $pesanEdit = "Kueri pengambilan data gagal disiapkan.";
    } else {
      mysqli_stmt_bind_param($stmtEdit, "i", $idValid);

      if (!mysqli_stmt_execute($stmtEdit)) {
        $pesanEdit = "Kueri pengambilan data gagal dijalankan.";
      } else {
        $hasilEdit = mysqli_stmt_get_result($stmtEdit);

        if ($hasilEdit === false) {
          $pesanEdit = "Hasil pengambilan data gagal dibaca.";
        } else {
          $dataEdit = mysqli_fetch_assoc($hasilEdit);

          if ($dataEdit === null) {
            $pesanEdit = "Data dengan ID tersebut tidak ditemukan.";
          } else {
            $pesanEdit = "Data berhasil ditemukan.";
          }

          mysqli_free_result($hasilEdit);
        }
      }

      mysqli_stmt_close($stmtEdit);
    }
  }
}

// Menentukan mode formulir.
$modeEdit = isset($_GET["id"]);
$recordDitemukan = ($dataEdit !== null);

// Menentukan mode formulir.
$modeEdit = isset($_GET["id"]);
$recordDitemukan = ($dataEdit !== null);

// P14: Modif penentuan sumber nilai awal formulir.
$nilaiForm = ($recordDitemukan && !$hasOldInput) ? $dataEdit : $oldInput;

// P14: Modif mengubah data minat dari database menjadi larik.
$minatForm = ($recordDitemukan && !$hasOldInput)
  ? array_map("trim", explode(",", $dataEdit["minat"]))
  : ($oldInput["minat"] ?? []);
?> 
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Mahasiswa</title>
    <link rel="stylesheet" href="style.css" /> 
</head>
<body> 
    <header>
      <div class="header-top"> 
        <h1>Profil Mahasiswa</h1>

        <button 
          class="nav-toggle" 
          id="navToggle" 
          type="button" 
          aria-label="Buka navigasi" 
          aria-controls="navMenu" 
          aria-expanded="false"
        > 
          &#9776; 
        </button> 
      </div> 

      <nav>
        <ul id="navMenu"> 
          <li><a href="#home">Beranda</a></li>
          <li><a href="#about">Tentang</a></li>
          <li><a href="#contact">Kontak</a></li>
        </ul>
      </nav>
    </header>

    <main>
      <section id="home">
        <h2>Selamat Datang</h2>
        <p>Halo, saya <?= tebal($namaMahasiswa); ?>. Saya sedang mempelajari matakuliah <strong><?= bersihkan(NAMA_MATA_KULIAH); ?></strong> pada tahun akademik <?= bersihkan($tahunAkademik); ?>.</p>

        <img src="img/foto-mahasiswa.jpeg" width="100" height="140" alt="Foto profil Puteri Diana"/>      
      </section>

      <section id="about">
        <h2>Tentang Saya</h2>

        <article>
          <h3>Profil Singkat</h3>
          <p>Program Studi: <?= bersihkan($namaProdi . " (" . $programStudi . ")"); ?></p>
          <p>Fokus program studi: <?= bersihkan($fokusProgramStudi); ?></p>
          <p>Status mahasiswa: <?= $statusAktif ? "Aktif" : "Tidak aktif"; ?></p>
          <p>Semester: <?= bersihkan($semester . " (" . $keteranganSemester . ")"); ?></p>
          <p>Sisa semester hingga batas: <?= bersihkan($sisaSemester); ?></p>
          <p>IPK: <?= number_format($ipk, 2, ',', '.'); ?></p>
          <p>Pemeriksaan rentang semester: <?= bersihkan($statusSemester); ?></p>
          <p>Catatan tambahan: <?= $catatanTambahan === null ? "Belum ada" : bersihkan($catatanTambahan); ?></p>

          <h3>Target Belajar (Perulangan for)</h3>
          <ol> 
            <?php 
            // Perulangan for tanpa array; materi larik dibahas pada P9. 
            for ($i = 1; $i <= 5; $i++) { 
              echo "<li>Target belajar ke-" . $i . ": "; 
              switch ($i) { 
                case 1: 
                  echo "Memahami sintaks dasar PHP."; 
                  break; 
                case 2: 
                  echo "Menggunakan variabel dan konstanta."; 
                  break; 
                case 3: 
                  echo "Menerapkan operator dan percabangan."; 
                  break; 
                case 4: 
                  echo "Menggunakan perulangan for dan while."; 
                  break; 
                default: 
                  echo "Belum dipetakan"; 
                  break; 
              } 
              echo "</li>"; 
            } 
            ?> 
            </ol>

             <!-- P9: contoh penggunaan array terindeks --> 
        <h3>Teknologi Web yang Dipelajari</h3> 
 
        <p> 
          Teknologi pertama yang dipelajari: 
          <?= bersihkan($teknologiWeb[0]); ?> 
        </p> 
 
        <p>Daftar teknologi yang dipelajari:</p> 
 
        <ul> 
          <?php foreach ($teknologiWeb as $teknologi): ?> 
            <li><?= bersihkan($teknologi); ?></li> 
          <?php endforeach; ?> 
        </ul>

          <h3>Semester (Perulangan while):</h3> 
          <ol> 
            <?php 
            $nomorSemester = 1; 
            while ($nomorSemester <= 3) { 
              echo "<li>Semester " . $nomorSemester . "</li>"; 
              $nomorSemester++; // operator penugasan 
            } 
            ?> 
          </ol>
        </article>  
      </section>  

      <section id="contact">
        <h2>Kontak</h2>
        <?php if (count($errors) > 0): ?> 
<ul class="form-feedback-error"> 
<?php foreach ($errors as $error): ?> 
<li><?= bersihkan($error); ?></li> 
<?php endforeach; ?> 
</ul> 
<?php elseif ($statusValidasi !== ""): ?> 
<p class="form-feedback-success"> 
<?= bersihkan($statusValidasi); ?> 
</p> 
<?php endif; ?> 
        <p>
          Kunjungi 
            <a target="_blank" href="https://github.com/<?= bersihkan(PROFIL_GITHUB); ?>">profil GitHub saya</a>.
        </p>
        
        <?php if (!$blokirForm): ?> 
        <form id="contactForm"
          class="js-contact-form <?= $modeEdit ? 'form-edit' : 'form-tambah' ?>"
          <?= !$modeEdit ? 'data-validation="contact"' : '' ?>
          action="index.php" method="post" novalidate>
          <?php if ($modeEdit && $recordDitemukan): ?> 
            <input type="hidden" name="aksi" value="update" /> 
            <input type="hidden" name="id" value="<?= bersihkan($dataEdit["id"]); ?>" /> 
            <?php elseif (!$modeEdit): ?> 
            <input type="hidden" name="aksi" value="tambah" /> 
          <?php endif; ?> 
          <div class="form-group"> 
            <label for="nama">Nama Lengkap</label><br> 
            <input 
              class="input-form" 
              type="text" 
              id="nama"
              name="nama" 
              placeholder="Masukkan nama lengkap" 
              minlength="3" 
              maxlength="50"
              value="<?= bersihkan($nilaiForm["nama"] ?? "") ?>"
              required
              />
          </div> 
 
          <div class="form-group"> 
            <label for="email">Email</label><br> 
            <input class="input-form" 
                    type="email" 
                    id="email" 
                    name="email" 
                    placeholder="nama@email.com" 
                    value="<?= bersihkan($nilaiForm["email"] ?? "") ?>"
                    required
                    />
          </div> 
 
          <div class="form-group"> 
            <label for="semester">Semester</label><br> 
            <input class="input-form" 
                    type="number" 
                    id="semester" 
                    name="semester" 
                    min="1" 
                    max="14" 
                    value="<?= bersihkan($nilaiForm["semester"] ?? "") ?>" 
                    required
                    />
          </div> 

          <div class="form-group"> 
            <label for="tanggal">Tanggal Kunjungan</label><br> 
            <input class="input-form" 
                    type="date" 
                    id="tanggal" 
                    name="tanggal" 
                    value="<?= bersihkan($nilaiForm["tanggal"] ?? "") ?>" 
                    required
                    />
          </div>

          <div class="form-group">
            <p>Jenis Pesan</p>

            <input type="radio" id="pertanyaan" name="jenis_pesan"
              value="pertanyaan"
              <?= ($nilaiForm["jenis_pesan"] ?? "") === "pertanyaan" ? "checked" : "" ?>
            />
            <label for="pertanyaan">Pertanyaan</label>

            <input type="radio" id="saran" name="jenis_pesan"
              value="saran"
              <?= ($nilaiForm["jenis_pesan"] ?? "") === "saran" ? "checked" : "" ?>
            />
            <label for="saran">Saran</label>
          </div>

          <div class="form-group">
            <p>Topik yang Diminati</p>

            <input type="checkbox" id="minat-html" name="minat[]" value="HTML"
              <?= in_array("HTML", $minatForm, true) ? "checked" : "" ?>
            />
            <label for="minat-html">HTML</label>

            <input type="checkbox" id="minat-css" name="minat[]" value="CSS"
              <?= in_array("CSS", $minatForm, true) ? "checked" : "" ?>
            />
            <label for="minat-css">CSS</label>
          </div>

          <div class="form-group"> 
            <label for="prodi">Program Studi</label><br> 
            <select class="input-form" id="prodi" name="prodi" required> 
              <option value="">-- Pilih Program Studi --</option> 
              <option value="SI" <?= ($nilaiForm["prodi"] ?? "") === "SI" ? "selected" : "" ?>>Sistem Informasi</option> 
              <option value="TI" <?= ($nilaiForm["prodi"] ?? "") === "TI" ? "selected" : "" ?>>Teknik Informatika</option> 
            </select> 
          </div>

          <div class="form-group"> 
            <label for="pesan">Pesan</label><br> 
            <textarea class="input-form" 
                      id="pesan" name="pesan" 
                      maxlength="300" 
                      placeholder="Tulis pesan Anda" 
                      required><?= bersihkan($nilaiForm["pesan"] ?? "") ?> 
            </textarea> 
          </div>
        <?php if ($modeEdit && $recordDitemukan): ?> 
<button type="submit">Simpan Perubahan</button> 
<a href="index.php#contact">Batal</a> 
<?php elseif (!$modeEdit): ?> 
<button type="submit">Kirim</button> 
<button type="reset">Batal</button> 
<?php endif; ?> 

<?php if (!empty($errors)): ?>
  <div class="form-feedback-error">
    <ul>
      <?php foreach ($errors as $error): ?>
        <li><?= bersihkan($error); ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<p class="form-feedback" data-form-feedback aria-live="polite"></p>
      </form>
      <?php endif; ?> 

      <?php if (isset($_GET["id"])): ?> 
        <p><?= bersihkan($pesanEdit); ?></p> 
      <?php endif; ?> 

        <article id="hasilKontak" class="submission-result" aria-live="polite"> 
  <h3>Data Kontak dari Basis Data</h3> 
  <?php if (count($dataKontak) > 0): ?>
  <!-- Perulangan foreach untuk menampilkan data kontak. -->
  <?php foreach ($dataKontak as $data): ?> 
    <section> 
      
    <!-- P13/P15--> 
    <div class="aksi-data"> 
      <a class="btn-edit" href="index.php?id=<?= bersihkan($data["id"]); ?>#contact">Edit</a> 
 
      <form action="index.php" method="post" 
        onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');"> 
        <input type="hidden" name="aksi" value="hapus" /> 
        <input type="hidden" name="id" value="<?= bersihkan($data["id"]); ?>" /> 
        <button class="btn-delete" type="submit">Delete</button> 
      </form> 
    </div> 
    <!-- Data kontak ditampilkan di sini. --> 
      <p><strong>ID:</strong> <?= bersihkan($data["id"]); ?></p> 
      <p><strong>Nama:</strong> <?= bersihkan($data["nama"]); ?></p> 
      <p><strong>Email:</strong> <?= bersihkan($data["email"]); ?></p> 
      <p><strong>Semester:</strong> <?= bersihkan($data["semester"]); ?></p> 
      <p><strong>Tanggal Kunjungan:</strong> <?= bersihkan($data["tanggal"]); ?></p> 
      <p><strong>Jenis Pesan:</strong> <?= bersihkan($data["jenis_pesan"]); ?></p> 
      <p><strong>Topik yang Diminati:</strong> <?= bersihkan($data["minat"]); ?></p> 
      <p><strong>Program Studi:</strong> <?= bersihkan($data["prodi"]); ?></p> 
      <p><strong>Pesan:</strong> <?= nl2br(bersihkan($data["pesan"])); ?></p> 
    </section> 
    <?php endforeach; ?> 
<?php else: ?> 
<p>Belum ada data kontak yang tersimpan.</p> 
<?php endif; ?> 
</article>

      </section>
    </main>

    <footer>
      <p>&copy; <?= date("Y") ?> <?= bersihkan($namaMahasiswa); ?> [<?= bersihkan($nim); ?>]</p>
    </footer>
    <script src="script.js"></script>
</body>
</html>