<?php $this->load->view('_partials/head'); ?>
<header class="public-header"><div class="public-nav container"><a class="brand" href="<?= site_url() ?>"><img src="<?= base_url('assets/img/mark.svg') ?>" alt="" width="38" height="38"><span><strong>Jendela</strong><small>Ilmu</small></span></a><nav><a href="<?= site_url() ?>">← Kembali ke katalog</a><a class="button button-small button-ink" href="<?= site_url('login') ?>">Ruang Admin</a></nav></div></header>
<main class="container detail-page">
    <div class="detail-cover book-cover theme-<?= html_escape($book->cover_theme) ?>"><span class="book-spine"></span><span class="cover-kicker"><?= html_escape($book->category) ?></span><strong><?= html_escape($book->title) ?></strong><small><?= html_escape($book->author) ?></small></div>
    <article class="detail-copy">
        <p class="eyebrow">Detail Buku</p>
        <h1><?= html_escape($book->title) ?></h1>
        <p class="detail-author">oleh <?= html_escape($book->author) ?></p>
        <div class="detail-tags"><span><?= html_escape($book->category) ?></span><span><?= html_escape($book->format) ?></span><span><?= (int)$book->published_year ?></span></div>
        <p class="detail-synopsis"><?= nl2br(html_escape($book->synopsis ?: 'Sinopsis belum tersedia untuk koleksi ini.')) ?></p>
        <dl class="book-facts"><div><dt>Penerbit</dt><dd><?= html_escape($book->publisher ?: '-') ?></dd></div><div><dt>ISBN</dt><dd><?= html_escape($book->isbn ?: '-') ?></dd></div><div><dt>Halaman</dt><dd><?= (int)$book->pages ?></dd></div><div><dt>Status</dt><dd><?= $book->status === 'available' ? 'Tersedia' : ($book->status === 'borrowed' ? 'Dipinjam' : 'Arsip') ?></dd></div></dl>
    </article>
</main>
<?php $this->load->view('_partials/footer'); ?>
