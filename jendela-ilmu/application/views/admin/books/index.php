<?php $this->load->view('_partials/head'); ?>
<div class="admin-shell">
    <?php $this->load->view('admin/_partials/sidebar'); ?>
    <main class="admin-main">
        <?php $this->load->view('admin/_partials/topbar'); ?>
        <?php $this->load->view('admin/_partials/flash'); ?>
        <section class="toolbar-card">
            <form class="admin-search" method="get" action="<?= site_url('admin/books') ?>">
                <span>⌕</span><input name="q" value="<?= html_escape($keyword) ?>" placeholder="Cari judul, penulis, ISBN, kategori...">
                <?php if ($keyword): ?><a href="<?= site_url('admin/books') ?>">Reset</a><?php endif; ?>
                <button type="submit" class="button button-ink">Cari</button>
            </form>
            <a href="<?= site_url('admin/books/create') ?>" class="button button-primary">+ Tambah buku</a>
        </section>
        <div class="result-line"><span><?= number_format($total) ?> buku<?= $keyword ? ' cocok dengan “'.html_escape($keyword).'”' : ' dalam koleksi' ?></span><span>6 data per halaman</span></div>
        <?php if ($books): ?>
        <section class="book-table-wrap">
            <table class="book-table">
                <thead><tr><th>Buku</th><th>Kategori</th><th>Tahun</th><th>Status</th><th>Format</th><th class="right">Aksi</th></tr></thead>
                <tbody>
                <?php foreach ($books as $book): ?>
                    <tr>
                        <td><div class="table-book"><span class="table-cover theme-<?= html_escape($book->cover_theme) ?>"></span><div><strong><?= html_escape($book->title) ?></strong><small><?= html_escape($book->author) ?><?= $book->isbn ? ' · '.html_escape($book->isbn) : '' ?></small></div></div></td>
                        <td><span class="category-pill"><?= html_escape($book->category) ?></span></td>
                        <td><?= (int)$book->published_year ?></td>
                        <td><span class="badge badge-<?= html_escape($book->status) ?>"><?= $book->status === 'available' ? 'Tersedia' : ($book->status === 'borrowed' ? 'Dipinjam' : 'Arsip') ?></span></td>
                        <td><?= html_escape($book->format) ?></td>
                        <td class="right"><div class="table-actions"><a href="<?= site_url('admin/books/edit/'.$book->id) ?>">Edit</a><?= form_open('admin/books/delete/'.$book->id, array('class'=>'inline-form','data-delete-form'=>'','data-book-title'=>html_escape($book->title))) ?><button type="submit" class="danger-link">Hapus</button><?= form_close() ?></div></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </section>
        <?= $pagination ?>
        <?php else: ?><div class="empty-state admin-empty"><strong>Tidak ada data yang ditemukan.</strong><p>Coba kata kunci lain atau tambahkan koleksi baru.</p><a class="button button-primary" href="<?= site_url('admin/books/create') ?>">Tambah buku</a></div><?php endif; ?>
    </main>
</div>
<div class="modal-backdrop" data-delete-modal hidden><div class="confirm-modal" role="dialog" aria-modal="true"><span class="modal-mark">!</span><p class="eyebrow">Konfirmasi penghapusan</p><h3>Hapus buku ini?</h3><p data-delete-copy>Data yang dihapus tidak dapat dipulihkan.</p><div class="modal-actions"><button type="button" class="button button-ghost" data-delete-cancel>Batal</button><button type="button" class="button button-danger" data-delete-confirm>Ya, hapus</button></div></div></div>
<?php $this->load->view('_partials/footer'); ?>
