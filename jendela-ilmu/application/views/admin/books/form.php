<?php $this->load->view('_partials/head'); ?>
<div class="admin-shell">
    <?php $this->load->view('admin/_partials/sidebar'); ?>
    <main class="admin-main">
        <?php $this->load->view('admin/_partials/topbar'); ?>
        <div class="form-topline"><a href="<?= site_url('admin/books') ?>">← Kembali ke koleksi</a><span><?= $book ? 'ID Buku #'.(int)$book->id : 'Entri koleksi baru' ?></span></div>
        <?php if (validation_errors()): ?><div class="alert alert-danger validation-summary"><strong>Periksa kembali data yang diisi.</strong><span>Beberapa kolom belum memenuhi ketentuan.</span></div><?php endif; ?>
        <?= form_open($form_action, array('class'=>'book-form')) ?>
        <section class="form-layout">
            <div class="form-main">
                <article class="form-card">
                    <div class="card-title"><span>01</span><div><h2>Identitas buku</h2><p>Informasi utama yang akan tampil di katalog.</p></div></div>
                    <div class="form-grid">
                        <label class="field span-2"><span>Judul buku <b>*</b></span><input name="title" value="<?= set_value('title', $book->title ?? '') ?>" placeholder="Contoh: Arsitektur Data Modern"><?= form_error('title') ?></label>
                        <label class="field"><span>Penulis <b>*</b></span><input name="author" value="<?= set_value('author', $book->author ?? '') ?>" placeholder="Nama penulis"><?= form_error('author') ?></label>
                        <label class="field"><span>ISBN</span><input name="isbn" value="<?= set_value('isbn', $book->isbn ?? '') ?>" placeholder="978-xxx-xxxx-xx-x"><?= form_error('isbn') ?></label>
                        <label class="field"><span>Kategori <b>*</b></span><input name="category" value="<?= set_value('category', $book->category ?? '') ?>" list="category-options" placeholder="Teknologi, Sastra, Bisnis..."><datalist id="category-options"><option>Teknologi</option><option>Sastra</option><option>Bisnis</option><option>Sejarah</option><option>Sains</option><option>Desain</option><option>Pengembangan Diri</option></datalist><?= form_error('category') ?></label>
                        <label class="field"><span>Penerbit</span><input name="publisher" value="<?= set_value('publisher', $book->publisher ?? '') ?>" placeholder="Nama penerbit"><?= form_error('publisher') ?></label>
                    </div>
                </article>
                <article class="form-card">
                    <div class="card-title"><span>02</span><div><h2>Detail publikasi</h2><p>Metadata tambahan untuk membantu pencarian.</p></div></div>
                    <div class="form-grid three">
                        <label class="field"><span>Tahun terbit <b>*</b></span><input type="number" name="published_year" min="1000" max="<?= date('Y') ?>" value="<?= set_value('published_year', $book->published_year ?? date('Y')) ?>"><?= form_error('published_year') ?></label>
                        <label class="field"><span>Format <b>*</b></span><select name="format"><option value="PDF" <?= set_select('format','PDF', ($book->format ?? 'PDF')==='PDF') ?>>PDF</option><option value="EPUB" <?= set_select('format','EPUB', ($book->format ?? '')==='EPUB') ?>>EPUB</option><option value="MOBI" <?= set_select('format','MOBI', ($book->format ?? '')==='MOBI') ?>>MOBI</option></select><?= form_error('format') ?></label>
                        <label class="field"><span>Jumlah halaman <b>*</b></span><input type="number" min="1" name="pages" value="<?= set_value('pages', $book->pages ?? 120) ?>"><?= form_error('pages') ?></label>
                        <label class="field span-3"><span>Sinopsis</span><textarea name="synopsis" rows="6" maxlength="1200" placeholder="Tulis ringkasan singkat isi buku..."><?= set_value('synopsis', $book->synopsis ?? '') ?></textarea><?= form_error('synopsis') ?></label>
                    </div>
                </article>
            </div>
            <aside class="form-side">
                <article class="form-card sticky-card">
                    <div class="card-title compact"><span>03</span><div><h2>Penayangan</h2><p>Atur status dan tampilan sampul.</p></div></div>
                    <label class="field"><span>Status <b>*</b></span><select name="status"><option value="available" <?= set_select('status','available', ($book->status ?? 'available')==='available') ?>>Tersedia</option><option value="borrowed" <?= set_select('status','borrowed', ($book->status ?? '')==='borrowed') ?>>Dipinjam</option><option value="archived" <?= set_select('status','archived', ($book->status ?? '')==='archived') ?>>Arsip</option></select><?= form_error('status') ?></label>
                    <label class="field"><span>Tema sampul <b>*</b></span><select name="cover_theme" data-cover-select><option value="forest" <?= set_select('cover_theme','forest', ($book->cover_theme ?? 'forest')==='forest') ?>>Forest</option><option value="rust" <?= set_select('cover_theme','rust', ($book->cover_theme ?? '')==='rust') ?>>Terracotta</option><option value="navy" <?= set_select('cover_theme','navy', ($book->cover_theme ?? '')==='navy') ?>>Navy</option><option value="plum" <?= set_select('cover_theme','plum', ($book->cover_theme ?? '')==='plum') ?>>Plum</option><option value="slate" <?= set_select('cover_theme','slate', ($book->cover_theme ?? '')==='slate') ?>>Slate</option><option value="sand" <?= set_select('cover_theme','sand', ($book->cover_theme ?? '')==='sand') ?>>Sand</option></select><?= form_error('cover_theme') ?></label>
                    <div class="cover-preview theme-<?= html_escape(set_value('cover_theme', $book->cover_theme ?? 'forest')) ?>" data-cover-preview><span>JENDELA / ILMU</span><strong data-preview-title><?= html_escape(set_value('title', $book->title ?? 'Judul Buku')) ?></strong><small data-preview-author><?= html_escape(set_value('author', $book->author ?? 'Nama Penulis')) ?></small></div>
                    <div class="form-actions"><button type="submit" class="button button-primary button-wide"><?= $book ? 'Simpan perubahan' : 'Tambahkan buku' ?></button><a class="button button-ghost button-wide" href="<?= site_url('admin/books') ?>">Batal</a></div>
                </article>
            </aside>
        </section>
        <?= form_close() ?>
    </main>
</div>
<?php $this->load->view('_partials/footer'); ?>
