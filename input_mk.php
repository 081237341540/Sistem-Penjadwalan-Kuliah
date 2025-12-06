<?php
include "auth.php";     // cek login
include "config.php";   // koneksi database

$page_title = "Input Data Mata Kuliah";

// =========================
// MODE EDIT → AMBIL DATA MK
// =========================
$id_edit = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$kode_mk = "";
$nama_mk = "";
$semester = "";
$sks = "";
$jenis = "";

if ($id_edit > 0) {
    $q = mysqli_query($koneksi, "SELECT * FROM mata_kuliah WHERE id_mk = $id_edit");
    if ($row = mysqli_fetch_assoc($q)) {
        $kode_mk = $row['kode_mk'];
        $nama_mk = $row['nama_mk'];
        $semester = $row['semester'];
        $sks = $row['sks'];
        $jenis = $row['jenis'];
    }
}

// =========================
// SIMPAN / UPDATE DATA MK
// =========================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_mk = $_POST['id_mk'] ?? "";
    $kode = mysqli_real_escape_string($koneksi, $_POST['kode_mk']);
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_mk']);
    $sem = (int)$_POST['semester'];
    $sks_val = (int)$_POST['sks'];
    $jenis_v = mysqli_real_escape_string($koneksi, $_POST['jenis']);

    if ($id_mk) {
        // UPDATE
        $sql = "UPDATE mata_kuliah SET 
            kode_mk='$kode',
            nama_mk='$nama',
            semester=$sem,
            sks=$sks_val,
            jenis='$jenis_v'
        WHERE id_mk=$id_mk";
    } else {
        // INSERT
        $sql = "INSERT INTO mata_kuliah (kode_mk, nama_mk, semester, sks, jenis)
                VALUES ('$kode', '$nama', $sem, $sks_val, '$jenis_v')";
    }

    mysqli_query($koneksi, $sql);
    header("Location: input_mk.php");
    exit;
}

// =========================
// HAPUS DATA MK
// =========================
if (isset($_GET['hapus'])) {
    $hapus = (int)$_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM mata_kuliah WHERE id_mk=$hapus");
    header("Location: input_mk.php");
    exit;
}

// =========================
// TAMPILKAN DATA DALAM TABEL
// =========================
$data_mk = mysqli_query($koneksi, "SELECT * FROM mata_kuliah ORDER BY semester, kode_mk");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= $page_title; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="app-wrapper">

    <?php include "components/header.php"; ?>
    <?php include "components/breadcrumb.php"; ?>

    <?php
    $section_title = "Form Input Mata Kuliah";
    $icon = "📘";
    include "components/section_title.php";
    ?>

    <div class="content-card">

        <form method="post" class="need-validation">
            <input type="hidden" name="id_mk" value="<?= $id_edit ?: ""; ?>">

            <div class="form-row">
                <div>
                    <label class="form-label">Kode Mata Kuliah*</label>
                    <input type="text" class="form-input"
                           name="kode_mk" value="<?= $kode_mk; ?>" required>
                </div>
                <div>
                    <label class="form-label">Nama Mata Kuliah*</label>
                    <input type="text" class="form-input"
                           name="nama_mk" value="<?= $nama_mk; ?>" required>
                </div>
            </div>

            <div class="form-row">
                <div>
                    <label class="form-label">Semester*</label>
                    <input type="number" class="form-input" min="1" max="8"
                           name="semester" value="<?= $semester; ?>" required>
                </div>
                <div>
                    <label class="form-label">SKS*</label>
                    <input type="number" class="form-input" min="1" max="6"
                           name="sks" value="<?= $sks; ?>" required>
                </div>
            </div>

            <div class="form-row">
                <div>
                    <label class="form-label">Jenis Mata Kuliah*</label>
                    <select name="jenis" class="form-input" required>
                        <option value="">-- Pilih --</option>
                        <option value="wajib" <?= $jenis === "wajib" ? "selected" : ""; ?>>Wajib</option>
                        <option value="pilihan" <?= $jenis === "pilihan" ? "selected" : ""; ?>>Pilihan</option>
                    </select>
                </div>
            </div>

            <button type="submit" class="btn btn-primary mt-3">
                <?= $id_edit ? "Update Data" : "Simpan Data"; ?>
            </button>
        </form>

    </div>

    <?php
    $section_title = "Data Mata Kuliah";
    $icon = "📚";
    include "components/section_title.php";
    ?>

    <div class="content-card">
        <div class="table-wrapper">
            <table class="table-green">
                <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Mata Kuliah</th>
                    <th>Semester</th>
                    <th>SKS</th>
                    <th>Jenis</th>
                    <th>Aksi</th>
                </tr>
                </thead>

                <tbody>
                <?php while ($mk = mysqli_fetch_assoc($data_mk)): ?>
                    <tr>
                        <td><?= $mk['kode_mk']; ?></td>
                        <td><?= $mk['nama_mk']; ?></td>
                        <td><?= $mk['semester']; ?></td>
                        <td><?= $mk['sks']; ?></td>
                        <td><?= ucfirst($mk['jenis']); ?></td>
                        <td>
                            <a href="input_mk.php?id=<?= $mk['id_mk']; ?>"
                               class="btn btn-primary btn-small">
                                Edit
                            </a>

                            <a href="input_mk.php?hapus=<?= $mk['id_mk']; ?>"
                               class="btn btn-danger btn-small js-confirm-delete"
                               data-item="<?= $mk['nama_mk']; ?>">
                                Hapus
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>

                <?php if (mysqli_num_rows($data_mk) == 0): ?>
                    <tr>
                        <td colspan="6" align="center">Belum ada data.</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<script src="assets/js/app.js"></script>
</body>
</html>
