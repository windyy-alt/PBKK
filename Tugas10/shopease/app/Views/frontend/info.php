<?= $this->extend('layouts/store') ?>
<?= $this->section('content') ?>
<section class="page-intro info-page"><span class="eyebrow"><?= esc($title) ?></span><h1><?= esc($heading) ?></h1><p><?= esc($description) ?></p><a class="primary-button" href="<?= esc(url_to('catalog'),'attr') ?>">Jelajahi katalog ↗</a></section>
<?= $this->endSection() ?>
