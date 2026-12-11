<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title) ?> | ShopEase</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= esc(base_url('assets/store.css'), 'attr') ?>">
</head>
<body>
<header class="site-header">
    <div class="shell nav-row">
        <a class="brand" href="<?= esc(url_to('home'), 'attr') ?>">shop<span>ease.</span></a>
        <nav aria-label="Navigasi utama">
            <a href="<?= esc(url_to('home'), 'attr') ?>">Beranda</a>
            <a href="<?= esc(url_to('catalog'), 'attr') ?>">Katalog</a>
            <a href="<?= esc(url_to('about'), 'attr') ?>">Tentang</a>
            <a href="<?= esc(url_to('contact'), 'attr') ?>">Kontak</a>
        </nav>
        <form class="nav-search" action="<?= esc(url_to('catalog'), 'attr') ?>" method="get">
            <input name="q" aria-label="Cari produk" placeholder="Cari produk..." value="<?= esc($q ?? '', 'attr') ?>">
            <button type="submit" aria-label="Cari">Cari</button>
        </form>
    </div>
</header>
<main class="shell main-content"><?= $this->renderSection('content') ?></main>
<footer class="site-footer"><div class="shell footer-row"><div><a class="brand" href="<?= esc(url_to('home'), 'attr') ?>">shop<span>ease.</span></a><p>Teman belanja kebutuhan harianmu.</p></div><div><a href="<?= esc(url_to('catalog'), 'attr') ?>">Katalog</a> · <a href="<?= esc(url_to('about'), 'attr') ?>">Tentang</a> · <a href="<?= esc(url_to('contact'), 'attr') ?>">Kontak</a><p>ShopEase · Demo PBKK</p></div></div></footer>
</body>
</html>
