<?php
include "auth.php";     // cek login
include "config.php";   // koneksi database

$page_title = "Input Data Dosen";

// =========================
// MODE EDIT → AMBIL DATA DOSEN
// =========================
$id_edit = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$nip = "";
$nama = "";
$email = "";
$no_telp = "";

if ($id_edit > 0) {
    $q = mysqli_query($koneksi, "SELECT * FROM dosen WHERE id_dosen = $id_edit");
    if ($row = mysqli_fetch_assoc($q)) {
        $nip     = $row['nip'];
        $nama    = $row['nama'];
        $email   = $row['email'];
        $no_telp = $row['no_telp'];
    }
}

// =========================
// SIMPAN / UPDATE DATA DOSEN
// =========================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_dosen = $_POST['id_dosen'] ?? "";
    $nip_f    = mysqli_real_escape_string($koneksi, $_POST['nip']);
    $nama_f   = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $email_f  = mysqli_real_escape_string($koneksi, $_POST['email']);
    $telp_f   = mysqli_real_escape_string($koneksi, $_POST['no_telp']);

    if ($id_dosen) {
        // UPDATE
        $sql = "UPDATE dosen SET
                    nip='$nip_f',
                    nama='$nama_f',
                    email='$email_f',
                    no_telp='$telp_f'
                WHERE id_dosen=$id_dosen";
    } else {
        // INSERT
        $sql = "INSERT INTO dosen (nip, nama, email, no_telp)
                VALUES ('$nip_f', '$nama_f', '$email_f', '$telp_f')";
    }

    mysqli_query($koneksi, $sql);
    header("Location: input_dosen.php");
    exit;
}

// =========================
// HAPUS DATA DOSEN
// =========================
if (isset($_GET['hapus'])) {
    $hapus = (int)$_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM dosen WHERE id_dosen=$hapus");
    header("Location: input_dosen.php");
    exit;
}

// =========================
// TAMPILKAN DATA DALAM TABEL
// =========================
$data_dosen = mysqli_query($koneksi, "SELECT * FROM dosen ORDER BY nama");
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
    $section_title = "Form Input Data Dosen";
    $icon = "👨‍🏫";
    include "components/section_title.php";
    ?>

    <div class="content-card">
        <form method="post" class="need-validation">
            <input type="hidden" name="id_dosen" value="<?= $id_edit ?: ""; ?>">

            <div class="form-row">
                <div>
                    <label class="form-label">NIP*</label>
                    <input type="text" class="form-input"
                           name="nip" value="<?= $nip; ?>" required>
                </div>
                <div>
                    <label class="form-label">Nama Dosen*</label>
                    <input type="text" class="form-input"
                           name="nama" value="<?= $nama; ?>" required>
                </div>
            </div>

            <div class="form-row">
                <div>
                    <label class="form-label">Email</label>
                    <input type="email" class="form-input"
                           name="email" value="<?= $email; ?>">
                </div>
                <div>
                    <label class="form-label">No. Telp / WA</label>
                    <input type="text" class="form-input"
                           name="no_telp" value="<?= $no_telp; ?>">
                </div>
            </div>

            <button type="submit" class="btn btn-primary mt-3">
                <?= $id_edit ? "Update Data" : "Simpan Data"; ?>
            </button>
        </form>
    </div>

    <?php
    $section_title = "Data Dosen";
    $icon = "📋";
    include "components/section_title.php";
    ?>

    <div class="content-card">
        <div class="table-wrapper">
            <table class="table-green">
                <thead>
                <tr>
                    <th>NIP</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>No. Telp</th>
                    <th>Aksi</th>
                </tr>
                </thead>
                <tbody>
                <?php while ($d = mysqli_fetch_assoc($data_dosen)): ?>
                    <tr>
                        <td><?= htmlspecialchars($d['nip']); ?></td>
                        <td><?= htmlspecialchars($d['nama']); ?></td>
                        <td><?= htmlspecialchars($d['email']); ?></td>
                        <td><?= htmlspecialchars($d['no_telp']); ?></td>
                        <td>
                            <a href="input_dosen.php?id=<?= $d['id_dosen']; ?>"
                               class="btn btn-primary btn-small">
                                Edit
                            </a>

                            <a href="input_dosen.php?hapus=<?= $d['id_dosen']; ?>"
                               class="btn btn-danger btn-small js-confirm-delete"
                               data-item="<?= htmlspecialchars($d['nama']); ?>">
                                Hapus
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>

                <?php if (mysqli_num_rows($data_dosen) == 0): ?>
                    <tr>
                        <td colspan="5" align="center">Belum ada data dosen.</td>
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
