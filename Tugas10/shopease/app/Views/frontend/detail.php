<?= $this->extend('layouts/store') ?>
<?= $this->section('content') ?>
<a class="back-link" href="<?= esc(url_to('catalog'),'attr') ?>">← Kembali ke katalog</a>
<div class="detail-grid"><div class="product-art detail-art" style="--art:<?= esc($product['color'],'attr') ?>"><svg viewBox="0 0 120 120" role="img" aria-label="Ilustrasi <?= esc($product['name'],'attr') ?>"><use href="<?= esc(base_url('assets/products.svg').'#'.$product['icon'],'attr') ?>"/></svg></div><section class="detail-copy"><span class="eyebrow"><?= esc($product['category']) ?></span><h1><?= esc($product['name']) ?></h1><h2>Rp<?= number_format($product['price'],0,',','.') ?></h2><p><?= esc($product['description']) ?></p><p>Stok contoh: <?= esc($product['stock']) ?> unit</p><p class="demo-note">Pembelian dan keranjang belum tersedia pada versi landing page ini.</p><a class="primary-button" href="<?= esc(url_to('catalog'),'attr') ?>">Jelajahi produk lain ↗</a></section></div>
<?= $this->endSection() ?>
