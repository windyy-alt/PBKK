<?php

/** @var array $product */
?>

<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="container py-5">

    <a href="<?= site_url('shop') ?>#catalog"
        class="fw-bold mb-4 d-inline-block">

        <i class="bi bi-arrow-left"></i> Back to Shop

    </a>

    <div class="row g-5 align-items-center">

        <div class="col-md-5">

            <div class="product-card">

                <?php if (!empty($product['photo'])): ?>

                    <img src="<?= base_url('uploads/products/' . rawurlencode(basename($product['photo']))) ?>"
                        class="product-image"
                        alt="<?= esc($product['name'], 'attr') ?>">

                <?php else: ?>

                    <div class="placeholder-image">
                        <i class="bi bi-bag-heart"></i>
                        <h3>LOOPED.</h3>
                    </div>

                <?php endif; ?>

            </div>

        </div>

        <div class="col-md-7">

            <span class="category-tag"
                style="background: #86C5FF;">
                <?= esc($product['category_name']) ?>
            </span>

            <h1 class="section-title mt-3">
                <?= esc($product['name']) ?>
            </h1>

            <h2 class="price fs-3 my-3">
                Rp<?= number_format((int) $product['price'], 0, ',', '.') ?>
            </h2>

            <p><?= esc($product['description'] ?? '') ?></p>

            <hr>

            <p><strong>Size:</strong> <?= esc($product['size']) ?></p>

            <p><strong>Condition:</strong> <?= esc($product['condition']) ?></p>

            <p><strong>Available stock:</strong> <?= (int) $product['stock'] ?></p>

            <?php if ((int) $product['stock'] > 0): ?>

                <form action="<?= site_url('cart/add/' . $product['id']) ?>"
                    method="post">

                    <?= csrf_field() ?>

                    <button class="btn btn-looped">
                        <i class="bi bi-bag-plus"></i> Add to Cart
                    </button>

                </form>

            <?php else: ?>

                <button class="btn btn-secondary" disabled>
                    Sold Out
                </button>

            <?php endif; ?>

        </div>

    </div>

</div>

<?= $this->endSection() ?>