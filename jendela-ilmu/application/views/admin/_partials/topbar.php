<header class="topbar">
    <button class="menu-toggle" type="button" data-menu-toggle aria-label="Buka menu">☰</button>
    <div>
        <p class="eyebrow">Ruang Pengelola</p>
        <h1><?= html_escape($page_title ?? 'Admin') ?></h1>
    </div>
    <div class="topbar-actions">
        <span class="date-label"><?= date('d M Y') ?></span>
        <a class="button button-ghost" href="<?= site_url('catalog') ?>" target="_blank">Katalog Publik ↗</a>
    </div>
</header>
