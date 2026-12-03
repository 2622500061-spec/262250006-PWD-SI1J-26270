<?php
session_start();

// Memuat fungsi pendukung proyek.
require_once __DIR__ . "/fungsi.php";

// =========================================================
// P6: PHP Dasar dan Pemrograman Sisi Peladen
// =========================================================
$nim = "2622500061";
$namaMahasiswa = "Muhammad Rico";
$programStudi = "SI";
$tahunAkademik = "2026/2027";
$semester = 1;
$ipk = 3.75;
$statusAktif = true;
$catatanTambahan = null;

const NAMA_MATA_KULIAH = "Pemrograman Web Dasar";
const PROFIL_GITHUB = "2622500061-spec";

// Bagian 2: Operator.
$batasSemester = 8;
$sisaSemester = $batasSemester - $semester;
$semesterValid = $semester >= 1 && $semester <= $batasSemester;

$statusSemester = ($semesterValid && $statusAktif)
    ? "Sesuai rentang"
    : "Perlu diperiksa";

// Bagian 3: Percabangan if-elseif-else.
if ($semester < 3) {
    $keteranganSemester = "Semester awal";
} elseif ($semester <= 6) {
    $keteranganSemester = "Semester menengah";
} else {
    $keteranganSemester = "Semester akhir";
}

// Operator ternary untuk menentukan nama program studi.
$namaProdi = ($programStudi === "SI")
    ? "Sistem Informasi"
    : (($programStudi === "TI") ? "Teknik Informatika" : "Lainnya");

// Bagian 4: Percabangan switch-case-default.
switch ($programStudi) {
    case "SI":
        $fokusProgramStudi = "Sistem informasi dan proses bisnis";
        break;

    case "TI":
        $fokusProgramStudi = "Komputasi dan pengembangan perangkat lunak";
        break;

    default:
        $fokusProgramStudi = "Belum ditentukan";
        break;
}

// =========================================================
// P7/P9: Memproses dan memvalidasi formulir menggunakan POST
// =========================================================
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Mengambil input teks dengan aman.
    $ambilInputTeks = static function (string $namaField): string {
        $nilai = $_POST[$namaField] ?? "";
        return is_string($nilai) ? trim($nilai) : "";
    };

    $nama = $ambilInputTeks("nama");
    $email = $ambilInputTeks("email");
    $semesterForm = $ambilInputTeks("semester");
    $tanggal = $ambilInputTeks("tanggal");
    $jenisPesan = $ambilInputTeks("jenis_pesan");
    $prodi = $ambilInputTeks("prodi");
    $pesan = $ambilInputTeks("pesan");

    // Checkbox minat harus berbentuk array.
    $minatInput = $_POST["minat"] ?? [];
    $formatMinatValid = is_array($minatInput);
    $minat = [];

    if ($formatMinatValid) {
        foreach ($minatInput as $topik) {
            if (is_string($topik)) {
                $minat[] = $topik;
            } else {
                $formatMinatValid = false;
            }
        }
    }

    $pesanKesalahan = [];

    // Memeriksa keberadaan dan kelengkapan data.
    if ($nama === "") {
        $pesanKesalahan[] = "Nama lengkap harus diisi.";
    } elseif (strlen($nama) < 3 || strlen($nama) > 50) {
        $pesanKesalahan[] = "Nama harus terdiri dari 3 sampai 50 karakter.";
    }

    if ($email === "") {
        $pesanKesalahan[] = "Email wajib diisi.";
    } elseif (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $pesanKesalahan[] = "Format email tidak valid.";
    }

    if ($semesterForm === "") {
        $pesanKesalahan[] = "Semester wajib diisi.";
    } else {
        $semesterValidForm = filter_var($semesterForm, FILTER_VALIDATE_INT);
        if (
            $semesterValidForm === false ||
            $semesterValidForm < 1 ||
            $semesterValidForm > 14
        ) {
            $pesanKesalahan[] = "Semester harus berupa bilangan bulat antara 1 dan 14.";
        }
    }

    if ($tanggal === "") {
        $pesanKesalahan[] = "Tanggal kunjungan wajib diisi.";
    } else {
        $tanggalValid = DateTimeImmutable::createFromFormat("!Y-m-d", $tanggal);
        if ($tanggalValid === false || $tanggalValid->format("Y-m-d") !== $tanggal) {
            $pesanKesalahan[] = "Format tanggal kunjungan tidak valid.";
        }
    }

    if ($jenisPesan === "") {
        $pesanKesalahan[] = "Jenis pesan wajib dipilih.";
    } elseif (!in_array($jenisPesan, ["pertanyaan", "saran"], true)) {
        $pesanKesalahan[] = "Jenis pesan tidak valid.";
    }

    if ($prodi === "") {
        $pesanKesalahan[] = "Program studi wajib dipilih.";
    } elseif (!in_array($prodi, ["SI", "TI"], true)) {
        $pesanKesalahan[] = "Program studi tidak valid.";
    }

    if ($pesan === "") {
        $pesanKesalahan[] = "Pesan wajib diisi.";
    } else {
        $panjangPesan = function_exists("mb_strlen")
            ? mb_strlen($pesan, "UTF-8")
            : strlen($pesan);

        if ($panjangPesan > 300) {
            $pesanKesalahan[] = "Pesan maksimal 300 karakter.";
        }
    }

    // Memvalidasi pilihan topik/minat.
    $minatDiizinkan = ["HTML", "CSS"];

    if (!$formatMinatValid) {
        $pesanKesalahan[] = "Format pilihan topik tidak valid.";
        $minat = [];
    } elseif (empty($minat)) {
        $pesanKesalahan[] = "Minat wajib dipilih minimal satu.";
    } else {
        foreach ($minat as $topik) {
            if (!in_array($topik, $minatDiizinkan, true)) {
                $pesanKesalahan[] = "Pilihan topik tidak valid.";
                break;
            }
        }
    }

    // Menyimpan data dan hasil validasi ke session.
    // Data tetap disimpan agar input dapat ditampilkan kembali setelah redirect.
    $_SESSION["nama"] = $nama;
    $_SESSION["email"] = $email;
    $_SESSION["semester"] = $semesterForm;
    $_SESSION["tanggal"] = $tanggal;
    $_SESSION["jenis_pesan"] = $jenisPesan;
    $_SESSION["prodi"] = $prodi;
    $_SESSION["minat"] = $minat;
    $_SESSION["pesan"] = $pesan;

    $_SESSION["pesanKesalahan"] = implode(" ", $pesanKesalahan);
    $_SESSION["formBerhasil"] = empty($pesanKesalahan);

    // PRG (Post/Redirect/Get) untuk mencegah pengiriman ulang saat refresh.
    header("Location: index.php");
    exit;
}

// =========================================================
// Mengambil data session setelah proses redirect
// =========================================================
$pesanKesalahan = $_SESSION["pesanKesalahan"] ?? "";
$formBerhasil = $_SESSION["formBerhasil"] ?? false;

// Pesan status hanya ditampilkan satu kali (flash message).
unset($_SESSION["pesanKesalahan"], $_SESSION["formBerhasil"]);

$nama = $_SESSION["nama"] ?? "";
$email = $_SESSION["email"] ?? "";
$semesterForm = $_SESSION["semester"] ?? "";
$tanggal = $_SESSION["tanggal"] ?? date("Y-m-d");
$jenisPesan = $_SESSION["jenis_pesan"] ?? "";
$prodi = $_SESSION["prodi"] ?? "";
$minat = $_SESSION["minat"] ?? [];
$pesan = $_SESSION["pesan"] ?? "";

// Pastikan nilai minat selalu berupa array ketika ditampilkan.
if (!is_array($minat)) {
    $minat = [];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Profil mahasiswa Muhammad Rico untuk praktikum Pemrograman Web Dasar.">
    <title>Profil Mahasiswa | Muhammad Rico</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <div class="header-top">
        <div>
            <h1>Profil Mahasiswa</h1>
            <p>
                Halo, selamat datang di halaman profil praktikum
                Pemrograman Web Dasar saya.
            </p>
        </div>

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

    <nav aria-label="Navigasi utama">
        <ul id="navMenu">
            <li><a href="#home">Beranda</a></li>
            <li><a href="#about">Tentang Saya</a></li>
            <li><a href="#target">Target Belajar</a></li>
            <li><a href="#contact">Kontak</a></li>
        </ul>
    </nav>
</header>

<main>
    <section id="home">
        <h2>Beranda</h2>

        <p>
            Halo, saya <strong><?= htmlspecialchars($namaMahasiswa, ENT_QUOTES, "UTF-8") ?></strong>.
            Saya sedang mempelajari mata kuliah
            <strong><?= htmlspecialchars(NAMA_MATA_KULIAH, ENT_QUOTES, "UTF-8") ?></strong>
            pada tahun akademik <?= htmlspecialchars($tahunAkademik, ENT_QUOTES, "UTF-8") ?>.
        </p>

        <p>
            Halaman ini dikembangkan secara bertahap menggunakan HTML, CSS,
            JavaScript, dan PHP sebagai bagian dari praktikum
            Pemrograman Web Dasar.
        </p>

        <img
            src="img/foto-profil.jpg"
            alt="Foto profil mahasiswa Muhammad Rico"
            width="240"
            loading="lazy"
        >
    </section>

    <section id="about">
        <h2>Tentang Saya</h2>

        <article>
            <h3>Profil Singkat</h3>

            <p>Sisa semester hingga batas: <?= $sisaSemester ?></p>
            <p>Pemeriksaan rentang semester: <?= htmlspecialchars($statusSemester, ENT_QUOTES, "UTF-8") ?></p>
            <p>Semester: <?= $semester . " (" . htmlspecialchars($keteranganSemester, ENT_QUOTES, "UTF-8") . ")" ?></p>
            <p>Saya mahasiswa Program Studi Sistem Informasi.</p>
            <p>Program Studi: <?= htmlspecialchars($namaProdi . " (" . $programStudi . ")", ENT_QUOTES, "UTF-8") ?></p>
            <p>Status mahasiswa: <?= $statusAktif ? "Aktif" : "Tidak aktif" ?></p>
            <p>Fokus program studi: <?= htmlspecialchars($fokusProgramStudi, ENT_QUOTES, "UTF-8") ?></p>
            <p>IPK: <?= number_format($ipk, 2, ",", ".") ?></p>
            <p>Catatan tambahan: <?= $catatanTambahan === null ? "Belum ada" : htmlspecialchars($catatanTambahan, ENT_QUOTES, "UTF-8") ?></p>

            <h3 id="target">Target Belajar (Perulangan for)</h3>
            <ol>
                <?php
                // Perulangan for tanpa array, sesuai ruang lingkup modul P6.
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

            <h3>Semester (Perulangan while)</h3>
            <ol>
                <?php
                $nomorSemester = 1;
                while ($nomorSemester <= 3) {
                    echo "<li>Semester " . $nomorSemester . "</li>";
                    $nomorSemester++;
                }
                ?>
            </ol>
        </article>
    </section>

    <section id="contact">
        <h2>Kontak</h2>

        <?php if ($pesanKesalahan !== ""): ?>
            <p class="form-feedback-error" role="alert">
                <?= htmlspecialchars($pesanKesalahan, ENT_QUOTES, "UTF-8") ?>
            </p>
        <?php elseif ($formBerhasil): ?>
            <p class="form-feedback-success" role="status">
                Data formulir berhasil dikirim dan disimpan ke session.
            </p>
        <?php endif; ?>

        <p>
            Email:
            <a href="mailto:2622500061@mahasiswa.atmaluhur.ac.id">
                2622500061@mahasiswa.atmaluhur.ac.id
            </a>
        </p>

        <p>
            Kunjungi
            <a
                href="https://github.com/<?= htmlspecialchars(PROFIL_GITHUB, ENT_QUOTES, "UTF-8") ?>"
                target="_blank"
                rel="noopener noreferrer"
            >
                profil GitHub saya
            </a>.
        </p>

        <!-- Formulir P7 menggunakan metode POST. -->
        <form id="contactForm" action="index.php" method="post" novalidate>
            <div class="form-group">
                <label for="nama">Nama Lengkap</label>
                <input
                    class="input-form"
                    type="text"
                    id="nama"
                    name="nama"
                    placeholder="Masukkan nama lengkap"
                    minlength="3"
                    maxlength="50"
                    autocomplete="name"
                    value="<?= htmlspecialchars($nama, ENT_QUOTES, "UTF-8") ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input
                    class="input-form"
                    type="email"
                    id="email"
                    name="email"
                    placeholder="nama@email.com"
                    autocomplete="email"
                    value="<?= htmlspecialchars($email, ENT_QUOTES, "UTF-8") ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="semester">Semester</label>
                <input
                    class="input-form"
                    type="number"
                    id="semester"
                    name="semester"
                    min="1"
                    max="14"
                    value="<?= htmlspecialchars($semesterForm, ENT_QUOTES, "UTF-8") ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="tanggal">Tanggal Kunjungan</label>
                <input
                    class="input-form"
                    type="date"
                    id="tanggal"
                    name="tanggal"
                    value="<?= htmlspecialchars($tanggal, ENT_QUOTES, "UTF-8") ?>"
                    required
                >
            </div>

            <fieldset class="form-group choice-group">
                <legend>Jenis Pesan</legend>
                <div class="choice-option">
                    <input
                        type="radio"
                        id="pertanyaan"
                        name="jenis_pesan"
                        value="pertanyaan"
                        <?= $jenisPesan === "pertanyaan" ? "checked" : "" ?>
                        required
                    >
                    <label for="pertanyaan">Pertanyaan</label>
                </div>
                <div class="choice-option">
                    <input
                        type="radio"
                        id="saran"
                        name="jenis_pesan"
                        value="saran"
                        <?= $jenisPesan === "saran" ? "checked" : "" ?>
                    >
                    <label for="saran">Saran</label>
                </div>
            </fieldset>

            <fieldset class="form-group choice-group">
                <legend>Topik yang Diminati</legend>
                <div class="choice-option">
                    <input
                        type="checkbox"
                        id="minat-html"
                        name="minat[]"
                        value="HTML"
                        <?= in_array("HTML", $minat, true) ? "checked" : "" ?>
                    >
                    <label for="minat-html">HTML</label>
                </div>
                <div class="choice-option">
                    <input
                        type="checkbox"
                        id="minat-css"
                        name="minat[]"
                        value="CSS"
                        <?= in_array("CSS", $minat, true) ? "checked" : "" ?>
                    >
                    <label for="minat-css">CSS</label>
                </div>
            </fieldset>

            <div class="form-group">
                <label for="prodi">Program Studi</label>
                <select class="input-form" id="prodi" name="prodi" required>
                    <option value="">-- Pilih Program Studi --</option>
                    <option value="SI" <?= $prodi === "SI" ? "selected" : "" ?>>Sistem Informasi</option>
                    <option value="TI" <?= $prodi === "TI" ? "selected" : "" ?>>Teknik Informatika</option>
                </select>
            </div>

            <div class="form-group">
                <label for="pesan">Pesan</label>
                <textarea
                    class="input-form"
                    id="pesan"
                    name="pesan"
                    rows="4"
                    maxlength="300"
                    placeholder="Tulis pesan Anda"
                    required
                ><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></textarea>
            </div>

            <div class="form-actions">
                <button type="submit">Kirim</button>
                <button class="button-secondary" type="reset">Batal</button>
            </div>

            <p id="formFeedback" role="status" aria-live="polite"></p>
        </form>

        <?php if ($nama !== ""): ?>
            <h3>Data yang Diterima Peladen</h3>

            <p>Nama: <?= htmlspecialchars($nama, ENT_QUOTES, "UTF-8") ?></p>
            <p>Email: <?= htmlspecialchars($email, ENT_QUOTES, "UTF-8") ?></p>
            <p>Semester: <?= htmlspecialchars($semesterForm, ENT_QUOTES, "UTF-8") ?></p>
            <p>Tanggal kunjungan: <?= htmlspecialchars($tanggal, ENT_QUOTES, "UTF-8") ?></p>
            <p>Jenis pesan: <?= htmlspecialchars($jenisPesan, ENT_QUOTES, "UTF-8") ?></p>
            <p>Program studi: <?= htmlspecialchars($prodi, ENT_QUOTES, "UTF-8") ?></p>

            <p>Minat:</p>
            <?php if (count($minat) > 0): ?>
                <ul>
                    <?php foreach ($minat as $topik): ?>
                        <li><?= htmlspecialchars($topik, ENT_QUOTES, "UTF-8") ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p>Tidak ada minat yang dipilih.</p>
            <?php endif; ?>

            <p>Pesan:</p>
            <p><?= nl2br(htmlspecialchars($pesan, ENT_QUOTES, "UTF-8")) ?></p>
        <?php endif; ?>
    </section>
</main>

<footer>
    <p>
        &copy; <?= date("Y") ?>
        <?= htmlspecialchars($namaMahasiswa, ENT_QUOTES, "UTF-8") ?>
        [<?= htmlspecialchars($nim, ENT_QUOTES, "UTF-8") ?>]
    </p>
</footer>

<script src="script.js?v=2"></script>
</body>
</html>
