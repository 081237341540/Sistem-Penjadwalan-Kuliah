<header class="app-header">
    <div class="app-header-left">
        <div class="logo-small">
            <img src="assets/img/logo.png" alt="Logo">
        </div>
        <div class="app-title">Sistem Penjadwalan Kuliah</div>
    </div>
    <div class="user-box">
        <div class="user-avatar">
            <?= htmlspecialchars($inisial ?? 'U'); ?>
        </div>
        <div class="user-info">
            <div class="user-name">
                <?= htmlspecialchars($nama_user ?? 'User'); ?>
            </div>
            <div class="user-role">
                <?= htmlspecialchars($_SESSION['role'] ?? 'Sekretaris Jurusan'); ?>
            </div>
        </div>
        <a href="logout.php" class="btn btn-danger btn-small" id="btn-logout">
            Keluar
        </a>
    </div>
</header>
