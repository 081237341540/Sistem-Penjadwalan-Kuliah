<?php
include "auth.php";     // cek login + ambil $nama_user, $inisial
include "config.php";   // koneksi database

$page_title = "Dashboard";

// =============================
// HITUNG STATISTIK DASHBOARD
// =============================

// Jumlah mata kuliah
$q_mk = mysqli_query($koneksi, "SELECT COUNT(*) AS jml FROM mata_kuliah");
$row_mk = mysqli_fetch_assoc($q_mk);
$jumlah_mk = (int)$row_mk['jml'];

// Jumlah dosen
$q_dosen = mysqli_query($koneksi, "SELECT COUNT(*) AS jml FROM dosen");
$row_dosen = mysqli_fetch_assoc($q_dosen);
$jumlah_dosen = (int)$row_dosen['jml'];

// Jumlah ruang
$q_ruang = mysqli_query($koneksi, "SELECT COUNT(*) AS jml FROM ruang");
$row_ruang = mysqli_fetch_assoc($q_ruang);
$jumlah_ruang = (int)$row_ruang['jml'];

// Jumlah jadwal tersusun
$q_jadwal = mysqli_query($koneksi, "SELECT COUNT(*) AS jml FROM jadwal");
$row_jadwal = mysqli_fetch_assoc($q_jadwal);
$jumlah_jadwal = (int)$row_jadwal['jml'];

// Hitung progres penyusunan jadwal (sederhana):
// kalau jumlah MK = 0 → progres 0
// kalau ada MK → persen = (jumlah_jadwal / jumlah_mk) * 100, max 100
if ($jumlah_mk > 0) {
    $persen_jadwal = min(100, round(($jumlah_jadwal / $jumlah_mk) * 100));
} else {
    $persen_jadwal = 0;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Sistem Penjadwalan Kuliah</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="app-wrapper">
    <?php include "components/header.php"; ?>

    <div class="breadcrumb-bar">
        Dashboard
    </div>

    <!-- KARTU STATISTIK ATAS -->
    <div class="content-card">
        <div class="grid-cards">
            <div class="card-stat">
                <h3>Mata Kuliah</h3>
                <div class="number"><?= $jumlah_mk; ?></div>
                <p>Total mata kuliah terdaftar</p>
            </div>
            <div class="card-stat">
                <h3>Dosen</h3>
                <div class="number"><?= $jumlah_dosen; ?></div>
                <p>Dosen aktif terinput</p>
            </div>
            <div class="card-stat">
                <h3>Ruang Kuliah</h3>
                <div class="number"><?= $jumlah_ruang; ?></div>
                <p>Ruang kuliah terdaftar</p>
            </div>
            <div class="card-stat">
                <h3>Jadwal</h3>
                <div class="number"><?= $persen_jadwal; ?>%</div>
                <p>Progres penyusunan (<?= $jumlah_jadwal; ?> jadwal)</p>
            </div>
        </div>

        <!-- KARTU AKSES MENU -->
        <div class="grid-cards">
            <div class="card-stat">
                <h3>Input Data Mata Kuliah</h3>
                <p>Kelola data mata kuliah.</p>
                <a href="input_mk.php" class="btn btn-primary btn-small mt-2">Mulai</a>
            </div>

            <div class="card-stat">
                <h3>Input Data Dosen</h3>
                <p>Kelola data dosen.</p>
                <a href="input_dosen.php" class="btn btn-primary btn-small mt-2">Mulai</a>
            </div>

            <div class="card-stat">
                <h3>Input Data Ruangan</h3>
                <p>Kelola data ruang kuliah.</p>
                <a href="input_ruang.php" class="btn btn-primary btn-small mt-2">Mulai</a>
            </div>

            <div class="card-stat">
                <h3>Penyusunan Jadwal</h3>
                <p>Atur jadwal mata kuliah.</p>
                <a href="penyusunan_jadwal.php" class="btn btn-primary btn-small mt-2">Mulai</a>
            </div>

            <div class="card-stat">
                <h3>Finalisasi Jadwal</h3>
                <p>Lihat jadwal kuliah yang sudah disusun.</p>
                <a href="finalisasi_jadwal.php" class="btn btn-primary btn-small mt-2">Mulai</a>
            </div>
        </div>
    </div>

    <?php
    $section_title = "Progres Penyusunan Jadwal";
    $icon = "📊";
    include "components/section_title.php";
    ?>

    <!-- SECTION PROGRES -->
    <div class="content-card">
        <div class="progress-row">
            <div class="progress-label">
                Input Data Mata Kuliah<br>
                <small><?= $jumlah_mk; ?> data mata kuliah telah diinput</small>
            </div>
            <div class="progress-bar">
                <div class="progress-fill" style="width: <?= $jumlah_mk > 0 ? 100 : 0; ?>%;"></div>
            </div>
        </div>

        <div class="progress-row">
            <div class="progress-label">
                Input Data Dosen<br>
                <small><?= $jumlah_dosen; ?> data dosen telah diinput</small>
            </div>
            <div class="progress-bar">
                <div class="progress-fill" style="width: <?= $jumlah_dosen > 0 ? 100 : 0; ?>%;"></div>
            </div>
        </div>

        <div class="progress-row">
            <div class="progress-label">
                Penyusunan Jadwal<br>
                <small>Jadwal tersusun <?= $persen_jadwal; ?>% (<?= $jumlah_jadwal; ?> jadwal)</small>
            </div>
            <div class="progress-bar">
                <div class="progress-fill" style="width: <?= $persen_jadwal; ?>%;"></div>
            </div>
        </div>
    </div>

</div>

<script src="assets/js/app.js"></script>
</body>
</html>
