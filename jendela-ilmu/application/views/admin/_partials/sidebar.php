<aside class="sidebar" id="sidebar">
    <a href="<?= site_url('admin') ?>" class="brand brand-admin">
        <img src="<?= base_url('assets/img/mark.svg') ?>" alt="" width="34" height="34">
        <span><strong>Jendela</strong><small>Ilmu</small></span>
    </a>
    <nav class="side-nav">
        <a class="<?= ($active_menu ?? '') === 'dashboard' ? 'active' : '' ?>" href="<?= site_url('admin') ?>">
            <span class="nav-kicker">01</span><span>Ringkasan</span>
        </a>
        <a class="<?= ($active_menu ?? '') === 'books' ? 'active' : '' ?>" href="<?= site_url('admin/books') ?>">
            <span class="nav-kicker">02</span><span>Koleksi Buku</span>
        </a>
        <a href="<?= site_url('catalog') ?>" target="_blank">
            <span class="nav-kicker">03</span><span>Lihat Katalog</span>
        </a>
    </nav>
    <div class="sidebar-foot">
        <div class="admin-chip">
            <span class="avatar"><?= strtoupper(substr($admin_name ?: 'A', 0, 1)) ?></span>
            <span><strong><?= html_escape($admin_name ?: 'Administrator') ?></strong><small>Pengelola koleksi</small></span>
        </div>
        <a class="logout-link" href="<?= site_url('logout') ?>">Keluar</a>
    </div>
</aside>
