<?= $this->extend('layouts/store') ?>
<?= $this->section('content') ?>
<section class="hero">
    <div class="hero-copy"><span class="eyebrow">KOLEKSI PILIHAN · SHOPEASE</span><h1>Everything you need,<br><em>made easy.</em></h1><p>Temukan barang favorit untuk kuliah, bekerja, dan aktivitas sehari-hari dalam satu tempat.</p><a class="primary-button" href="<?= esc(url_to('catalog'), 'attr') ?>">Belanja sekarang ↗</a></div>
    <div class="hero-art" aria-hidden="true"><div class="hero-orbit"></div><div class="hero-tile tile-one"><svg viewBox="0 0 120 120"><use href="<?= esc(base_url('assets/products.svg').'#headphone', 'attr') ?>"/></svg></div><div class="hero-tile tile-two"><svg viewBox="0 0 120 120"><use href="<?= esc(base_url('assets/products.svg').'#bag', 'attr') ?>"/></svg></div><span class="hero-note">Everyday essentials ✳</span></div>
</section>
<div class="benefit-strip"><span>✳ Kategori beragam</span><span>✳ Katalog mudah dijelajahi</span><span>✳ Harga dalam Rupiah</span></div>
<section class="store-section"><div class="section-heading"><div><span class="eyebrow">01 / JELAJAHI</span><h2>Belanja per kategori</h2></div></div><div class="category-grid">
<?php foreach ($categories as $name => $icon): ?>
<a class="category-card" href="<?= esc(url_to('catalog').'?'.http_build_query(['category'=>$name]), 'attr') ?>"><svg viewBox="0 0 120 120" aria-hidden="true"><use href="<?= esc(base_url('assets/products.svg').'#'.$icon, 'attr') ?>"/></svg><strong><?= esc($name) ?></strong><span>↗</span></a>
<?php endforeach ?>
</div></section>
<?php foreach ([['02 / FAVORIT','Produk terlaris',$best],['03 / BARU','Produk terbaru',$latest]] as [$label,$heading,$items]): ?>
<section class="store-section"><div class="section-heading"><div><span class="eyebrow"><?= esc($label) ?></span><h2><?= esc($heading) ?></h2></div><a href="<?= esc(url_to('catalog'), 'attr') ?>">Lihat katalog ↗</a></div><div class="product-grid"><?php foreach ($items as $p): ?><?= view('components/product_card',['p'=>$p]) ?><?php endforeach ?></div></section>
<?php endforeach ?>
<p class="demo-note">Ilustrasi, harga, stok, dan data terlaris merupakan data contoh untuk praktikum.</p>
<?= $this->endSection() ?>
