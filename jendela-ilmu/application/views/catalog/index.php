<?php $this->load->view('_partials/head'); ?>
<header class="public-header">
    <div class="public-nav container">
        <a class="brand" href="<?= site_url() ?>">
            <img src="<?= base_url('assets/img/mark.svg') ?>" alt="" width="38" height="38">
            <span><strong>Jendela</strong><small>Ilmu</small></span>
        </a>
        <nav><a href="#koleksi">Koleksi</a><a href="#kategori">Kategori</a><a class="button button-small button-ink" href="<?= site_url('login') ?>">Ruang Admin</a></nav>
    </div>
</header>
<main>
    <section class="catalog-hero container">
        <div class="hero-copy">
            <p class="eyebrow">Koleksi yang dekat dengan pembaca</p>
            <h1>Temukan buku yang<br>ingin kamu baca hari ini.</h1>
            <p class="hero-lead">Katalog digital yang rapi, ringan, dan mudah ditelusuri berdasarkan judul, penulis, ISBN, kategori, atau penerbit.</p>
        </div>
        <div class="hero-note">
            <span class="note-number"><?= number_format($total) ?></span>
            <p>buku ditemukan<?= $keyword ? ' untuk pencarian “'.html_escape($keyword).'”' : ' dalam katalog aktif' ?>.</p>
        </div>
        <form class="search-bar" action="<?= site_url() ?>" method="get">
            <span class="search-icon">⌕</span>
            <input name="q" value="<?= html_escape($keyword) ?>" placeholder="Cari judul, penulis, ISBN, atau kategori..." aria-label="Cari buku">
            <?php if ($keyword): ?><a class="clear-search" href="<?= site_url() ?>">Bersihkan</a><?php endif; ?>
            <button type="submit">Cari buku</button>
        </form>
    </section>

    <section class="container category-strip" id="kategori">
        <span class="strip-label">Kategori populer</span>
        <?php foreach ($categories as $cat): ?>
            <a href="<?= site_url('?q=' . rawurlencode($cat->category)) ?>"><?= html_escape($cat->category) ?><em><?= (int)$cat->total ?></em></a>
        <?php endforeach; ?>
    </section>

    <section class="container catalog-section" id="koleksi">
        <div class="section-heading">
            <div><p class="eyebrow">Katalog</p><h2><?= $keyword ? 'Hasil pencarian' : 'Pilihan dari rak digital' ?></h2></div>
            <p><?= number_format($total) ?> koleksi</p>
        </div>
        <?php if ($books): ?>
        <div class="book-grid">
            <?php foreach ($books as $book): ?>
            <article class="book-card">
                <a class="book-cover theme-<?= html_escape($book->cover_theme) ?>" href="<?= site_url('book/'.$book->id) ?>">
                    <span class="book-spine"></span>
                    <span class="cover-kicker"><?= html_escape($book->category) ?></span>
                    <strong><?= html_escape($book->title) ?></strong>
                    <small><?= html_escape($book->author) ?></small>
                </a>
                <div class="book-meta">
                    <div><span class="status-dot <?= html_escape($book->status) ?>"></span><?= $book->status === 'available' ? 'Tersedia' : ($book->status === 'borrowed' ? 'Dipinjam' : 'Arsip') ?></div>
                    <span><?= html_escape($book->format) ?></span>
                </div>
                <h3><a href="<?= site_url('book/'.$book->id) ?>"><?= html_escape($book->title) ?></a></h3>
                <p><?= html_escape($book->author) ?> · <?= (int)$book->published_year ?></p>
            </article>
            <?php endforeach; ?>
        </div>
        <?= $pagination ?>
        <?php else: ?>
        <div class="empty-state"><strong>Tidak ada buku yang cocok.</strong><p>Coba gunakan kata kunci yang lebih singkat atau cari berdasarkan kategori.</p><a href="<?= site_url() ?>" class="button button-ink">Lihat semua koleksi</a></div>
        <?php endif; ?>
    </section>
</main>
<footer class="public-footer"><div class="container"><span>© <?= date('Y') ?> Jendela Ilmu</span><span>Dibangun dengan CodeIgniter & MySQL</span></div></footer>
<?php $this->load->view('_partials/footer'); ?>
