<?php
include "auth.php";     // cek login
include "config.php";   // koneksi database

$page_title = "Input Data Ruang Kuliah";

// =========================
// MODE EDIT → AMBIL DATA RUANG
// =========================
$id_edit = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$nama_ruang = "";
$gedung = "";
$lantai = "";
$jenis_ruang = "";

if ($id_edit > 0) {
    $q = mysqli_query($koneksi, "SELECT * FROM ruang WHERE id_ruang = $id_edit");
    if ($row = mysqli_fetch_assoc($q)) {
        $nama_ruang = $row['nama_ruang'];
        $gedung     = $row['gedung'];
        $lantai     = $row['lantai'];
        $jenis_ruang = $row['jenis_ruang'];
    }
}

// =========================
// SIMPAN / UPDATE DATA RUANG
// =========================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_ruang = $_POST['id_ruang'] ?? "";
    $nama_f   = mysqli_real_escape_string($koneksi, $_POST['nama_ruang']);
    $gedung_f = mysqli_real_escape_string($koneksi, $_POST['gedung']);
    $lantai_f = (int)$_POST['lantai'];
    $jenis_f  = mysqli_real_escape_string($koneksi, $_POST['jenis_ruang']);

    if ($id_ruang) {
        // UPDATE
        $sql = "UPDATE ruang SET
                    nama_ruang='$nama_f',
                    gedung='$gedung_f',
                    lantai=$lantai_f,
                    jenis_ruang='$jenis_f'
                WHERE id_ruang=$id_ruang";
    } else {
        // INSERT
        $sql = "INSERT INTO ruang (nama_ruang, gedung, lantai, jenis_ruang)
                VALUES ('$nama_f', '$gedung_f', $lantai_f, '$jenis_f')";
    }

    mysqli_query($koneksi, $sql);
    header("Location: input_ruang.php");
    exit;
}

// =========================
// HAPUS DATA RUANG
// =========================
if (isset($_GET['hapus'])) {
    $hapus = (int)$_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM ruang WHERE id_ruang=$hapus");
    header("Location: input_ruang.php");
    exit;
}

// =========================
//TAMPILKAN DATA DALAM TABEL
// =========================
$data_ruang = mysqli_query($koneksi, "SELECT * FROM ruang ORDER BY gedung, nama_ruang");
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
    $section_title = "Form Input Data Ruangan";
    $icon = "🏫";
    include "components/section_title.php";
    ?>

    <div class="content-card">
        <form method="post" class="need-validation">
            <input type="hidden" name="id_ruang" value="<?= $id_edit ?: ""; ?>">

            <div class="form-row">
                <div>
                    <label class="form-label">Nama Ruang*</label>
                    <input type="text" class="form-input"
                           name="nama_ruang" value="<?= $nama_ruang; ?>" required>
                </div>
                <div>
                    <label class="form-label">Gedung*</label>
                    <input type="text" class="form-input"
                           name="gedung" value="<?= $gedung; ?>" required>
                </div>
            </div>

            <div class="form-row">
                <div>
                    <label class="form-label">Lantai*</label>
                    <input type="number" class="form-input" min="1" max="10"
                           name="lantai" value="<?= $lantai; ?>" required>
                </div>
                <div>
                    <label class="form-label">Jenis Ruang*</label>
                    <input type="text" class="form-input"
                           name="jenis_ruang" value="<?= $jenis_ruang; ?>" required>
                </div>
            </div>

            <button type="submit" class="btn btn-primary mt-3">
                <?= $id_edit ? "Update Data" : "Simpan Data"; ?>
            </button>
        </form>
    </div>

    <?php
    $section_title = "Data Ruangan";
    $icon = "📦";
    include "components/section_title.php";
    ?>

    <div class="content-card">
        <div class="table-wrapper">
            <table class="table-green">
                <thead>
                <tr>
                    <th>Nama Ruang</th>
                    <th>Gedung</th>
                    <th>Lantai</th>
                    <th>Jenis Ruang</th>
                    <th>Aksi</th>
                </tr>
                </thead>
                <tbody>
                <?php while ($r = mysqli_fetch_assoc($data_ruang)): ?>
                    <tr>
                        <td><?= htmlspecialchars($r['nama_ruang']); ?></td>
                        <td><?= htmlspecialchars($r['gedung']); ?></td>
                        <td><?= htmlspecialchars($r['lantai']); ?></td>
                        <td><?= htmlspecialchars($r['jenis_ruang']); ?></td>
                        <td>
                            <a href="input_ruang.php?id=<?= $r['id_ruang']; ?>"
                               class="btn btn-primary btn-small">
                                Edit
                            </a>

                            <a href="input_ruang.php?hapus=<?= $r['id_ruang']; ?>"
                               class="btn btn-danger btn-small js-confirm-delete"
                               data-item="<?= htmlspecialchars($r['nama_ruang']); ?>">
                                Hapus
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>

                <?php if (mysqli_num_rows($data_ruang) == 0): ?>
                    <tr>
                        <td colspan="5" align="center">Belum ada data ruangan.</td>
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
