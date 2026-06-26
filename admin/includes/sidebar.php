<aside class="admin-sidebar">
    <div class="sidebar-header">
        ADMIN
    </div>
    <nav class="sidebar-nav">
        <ul>
            <li class="<?php echo ($halaman_aktif == 'dashboard') ? 'active' : ''; ?>">
                <a href="dashboard.php">Dashboard</a>
            </li>
            <li class="<?php echo ($halaman_aktif == 'pesanan') ? 'active' : ''; ?>">
                <a href="pesanan.php">Pesanan</a>
            </li>
            <li class="<?php echo ($halaman_aktif == 'petugas') ? 'active' : ''; ?>">
                <a href="petugas.php">Petugas</a>
            </li>
            <li class="<?php echo ($halaman_aktif == 'laporan') ? 'active' : ''; ?>">
                <a href="laporan.php">Laporan</a>
            </li>
            <li class="<?php echo ($halaman_aktif == 'blog') ? 'active' : ''; ?>">
                <a href="blog_kelola.php">Kelola Blog</a>
            </li>
            <li class="<?php echo ($halaman_aktif == 'users') ? 'active' : ''; ?>">
                <a href="users.php">Data Pengguna</a>
            </li>
            <li class="<?php echo ($halaman_aktif == 'pesan') ? 'active' : ''; ?>">
                <a href="pesan.php">Pesan Masuk</a>
            </li>
            <li class="<?php echo ($halaman_aktif == 'faq') ? 'active' : ''; ?>">
                <a href="faq.php">Kelola FAQ</a>
            </li>
            <li class="<?php echo ($halaman_aktif == 'layanan') ? 'active' : ''; ?>">
                 <a href="layanan.php">Kelola Layanan</a>
            </li>
        </ul>
    </nav>
    <div class="sidebar-footer">
        <a href="logout.php" class="btn-logout">LOG OUT</a>
    </div>
</aside>