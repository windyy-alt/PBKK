<?= $this->extend('layouts/store') ?>
<?= $this->section('content') ?>
<section class="page-intro"><span class="eyebrow">JELAJAHI KOLEKSI</span><h1>Katalog produk.</h1><p>Temukan kebutuhanmu dan pilih produk favorit.</p></section>
<form class="filters" action="<?= esc(url_to('catalog'), 'attr') ?>" method="get">
    <label>Cari<input name="q" value="<?= esc($q, 'attr') ?>" placeholder="Nama produk"></label>
    <label>Kategori<select name="category"><option value="">Semua kategori</option><?php foreach ($categories as $name=>$icon): ?><option value="<?= esc($name,'attr') ?>" <?= $category===$name?'selected':'' ?>><?= esc($name) ?></option><?php endforeach ?></select></label>
    <label>Urutkan<select name="sort"><option value="">Default</option><option value="asc" <?= $sort==='asc'?'selected':'' ?>>Harga termurah</option><option value="desc" <?= $sort==='desc'?'selected':'' ?>>Harga termahal</option></select></label>
    <button class="primary-button" type="submit">Terapkan</button><a href="<?= esc(url_to('catalog'),'attr') ?>">Reset</a>
</form>
<p class="demo-note"><?= count($products) ?> produk ditemukan · Data contoh</p>
<?php if (!$products): ?><div class="empty">Tidak ada produk yang cocok. Coba kata kunci lain.</div><?php endif ?>
<div class="product-grid"><?php foreach ($products as $p): ?><?= view('components/product_card',['p'=>$p]) ?><?php endforeach ?></div>
<?= $this->endSection() ?>
