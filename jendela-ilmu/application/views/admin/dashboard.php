<?php $this->load->view('_partials/head'); ?>
<div class="admin-shell">
    <?php $this->load->view('admin/_partials/sidebar'); ?>
    <main class="admin-main">
        <?php $this->load->view('admin/_partials/topbar'); ?>
        <?php $this->load->view('admin/_partials/flash'); ?>
        <section class="dashboard-intro">
            <div><p class="eyebrow">Selamat bekerja</p><h2>Koleksi yang baik dimulai dari metadata yang rapi.</h2><p>Gunakan ruang ini untuk menambah buku baru, memperbarui informasi, dan menjaga katalog tetap mudah ditemukan pembaca.</p></div>
            <a href="<?= site_url('admin/books/create') ?>" class="button button-primary">+ Tambah buku</a>
        </section>
        <section class="stat-grid">
            <article class="stat-card"><span class="stat-index">01</span><strong><?= number_format($book_count) ?></strong><p>Total koleksi</p><small>seluruh data buku</small></article>
            <article class="stat-card"><span class="stat-index">02</span><strong><?= number_format($available_count) ?></strong><p>Siap dibaca</p><small>status tersedia</small></article>
            <article class="stat-card"><span class="stat-index">03</span><strong><?= number_format($category_count) ?></strong><p>Kategori</p><small>ragam koleksi</small></article>
            <article class="stat-card"><span class="stat-index">04</span><strong><?= number_format($archive_count) ?></strong><p>Diarsipkan</p><small>tidak tampil di katalog</small></article>
        </section>
        <section class="dashboard-grid">
            <article class="panel panel-wide">
                <div class="panel-head"><div><p class="eyebrow">Aktivitas koleksi</p><h3>Buku terbaru</h3></div><a href="<?= site_url('admin/books') ?>">Kelola semua →</a></div>
                <div class="compact-list">
                    <?php foreach ($latest_books as $i => $book): ?>
                    <a href="<?= site_url('admin/books/edit/'.$book->id) ?>" class="compact-row">
                        <span class="mini-cover theme-<?= html_escape($book->cover_theme) ?>"><?= str_pad($i+1, 2, '0', STR_PAD_LEFT) ?></span>
                        <span class="compact-title"><strong><?= html_escape($book->title) ?></strong><small><?= html_escape($book->author) ?></small></span>
                        <span class="compact-cat"><?= html_escape($book->category) ?></span>
                        <span class="badge badge-<?= html_escape($book->status) ?>"><?= $book->status === 'available' ? 'Tersedia' : ($book->status === 'borrowed' ? 'Dipinjam' : 'Arsip') ?></span>
                    </a>
                    <?php endforeach; ?>
                </div>
            </article>
            <article class="panel">
                <div class="panel-head"><div><p class="eyebrow">Peta koleksi</p><h3>Kategori teratas</h3></div></div>
                <div class="category-list">
                    <?php foreach ($categories as $cat): ?>
                    <div><span><?= html_escape($cat->category) ?></span><strong><?= (int)$cat->total ?></strong></div>
                    <?php endforeach; ?>
                </div>
                <div class="panel-note">Tip: gunakan kategori yang konsisten agar hasil pencarian lebih relevan.</div>
            </article>
        </section>
    </main>
</div>
<?php $this->load->view('_partials/footer'); ?>
