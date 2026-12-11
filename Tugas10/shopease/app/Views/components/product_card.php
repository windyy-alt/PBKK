<article class="product-card">
    <a class="product-art" style="--art:<?= esc($p['color'], 'attr') ?>" href="<?= esc(url_to('product.detail', $p['slug']), 'attr') ?>" aria-label="<?= esc($p['name'], 'attr') ?>">
        <svg viewBox="0 0 120 120" aria-hidden="true"><use href="<?= esc(base_url('assets/products.svg').'#'.$p['icon'], 'attr') ?>"/></svg>
    </a>
    <div class="product-copy"><span class="eyebrow small-label"><?= esc($p['category']) ?></span><h3><a href="<?= esc(url_to('product.detail', $p['slug']), 'attr') ?>"><?= esc($p['name']) ?></a></h3><div class="price-row"><strong>Rp<?= number_format($p['price'], 0, ',', '.') ?></strong><a class="circle-link" href="<?= esc(url_to('product.detail', $p['slug']), 'attr') ?>" aria-label="Detail <?= esc($p['name'], 'attr') ?>">↗</a></div></div>
</article>
