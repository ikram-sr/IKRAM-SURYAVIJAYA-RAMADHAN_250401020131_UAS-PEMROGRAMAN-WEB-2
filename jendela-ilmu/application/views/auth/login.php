<?php $this->load->view('_partials/head'); ?>
<div class="login-shell">
    <section class="login-story">
        <a class="brand brand-light" href="<?= site_url() ?>">
            <img src="<?= base_url('assets/img/mark-light.svg') ?>" alt="" width="42" height="42">
            <span><strong>Jendela</strong><small>Ilmu</small></span>
        </a>
        <div class="story-copy">
            <p class="eyebrow light">Perpustakaan Buku Digital</p>
            <h1>Merawat koleksi,<br>memudahkan pencarian.</h1>
            <p>Ruang kerja sederhana untuk mengelola katalog digital: tambah buku, perbarui metadata, cari koleksi, dan pantau ketersediaan.</p>
        </div>
        <p class="story-note">Proyek Pemrograman Web · CodeIgniter 3 + MySQL</p>
    </section>
    <section class="login-panel">
        <div class="login-card">
            <div class="login-heading">
                <p class="eyebrow">Akses Pengelola</p>
                <h2>Masuk ke ruang admin</h2>
                <p>Gunakan akun administrator untuk mengelola koleksi.</p>
            </div>
            <?php if (!empty($login_error)): ?><div class="alert alert-danger"><?= html_escape($login_error) ?></div><?php endif; ?>
            <?php if ($this->session->flashdata('warning')): ?><div class="alert alert-warning"><?= html_escape($this->session->flashdata('warning')) ?></div><?php endif; ?>
            <?= form_open(current_url() . ($this->input->get('next') ? '?next=' . rawurlencode($this->input->get('next', TRUE)) : ''), array('class'=>'stack-form')) ?>
                <label class="field">
                    <span>Username</span>
                    <input type="text" name="username" value="<?= set_value('username') ?>" autocomplete="username" placeholder="mis. admin" autofocus>
                    <?= form_error('username') ?>
                </label>
                <label class="field">
                    <span>Password</span>
                    <div class="password-wrap">
                        <input id="password" type="password" name="password" autocomplete="current-password" placeholder="••••••••">
                        <button type="button" class="peek" data-password-toggle>lihat</button>
                    </div>
                    <?= form_error('password') ?>
                </label>
                <button class="button button-primary button-wide" type="submit">Masuk</button>
            <?= form_close() ?>
            <div class="demo-credential">
                <span>Akun demo</span><code>admin / admin123</code>
            </div>
            <a class="back-link" href="<?= site_url() ?>">← Kembali ke katalog</a>
        </div>
    </section>
</div>
<?php $this->load->view('_partials/footer'); ?>
