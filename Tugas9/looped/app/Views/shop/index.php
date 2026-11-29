<?php

/** @var array $products */
/** @var array $categories */
/** @var string $search */
/** @var int $category */
?>

<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<section class="hero">
    <div class="container">
        <div class="row align-items-center g-5">

            <div class="col-md-7">

                <span class="category-tag mb-3"
                    style="background: #86C5FF;">
                    PRELOVED. RELOVED.
                </span>

                <h1>Good Style<br>Goes Around.</h1>

                <p class="my-4">
                    Secondhand pieces. First-class style.<br>
                    Discover your next favorite fashion finds.
                </p>

                <a href="#catalog" class="btn btn-looped">
                    SHOP THE DROP
                    <i class="bi bi-arrow-up-right ms-2"></i>
                </a>

            </div>

            <div class="col-md-5">

                <div class="hero-art">
                    <div>
                        <i class="bi bi-arrow-repeat"></i>

                        <h2 class="display-5 mb-0">
                            WEAR.<br>REPEAT.
                        </h2>

                        <p class="fw-bold mt-3">
                            Fashion deserves a second life.
                        </p>
                    </div>
                </div>

            </div>

        </div>
    </div>
</section>

<div class="promo-strip">
    GOOD FINDS &nbsp; ★ &nbsp; BETTER FASHION
    &nbsp; ★ &nbsp; SECOND CHANCES
</div>

<section class="py-5" id="catalog">

    <div class="container">

        <h2 class="section-title">Fresh finds.</h2>

        <p>Discover unique pieces for your everyday style.</p>

        <form action="<?= site_url('shop') ?>#catalog"
            method="get"
            class="row g-2 mb-4">

            <div class="col-md-6">
                <input type="text"
                    name="search"
                    class="form-control"
                    placeholder="Find your next favorite..."
                    value="<?= esc($search) ?>">
            </div>

            <div class="col-md-4">

                <select name="category" class="form-select">

                    <option value="0">All Categories</option>

                    <?php foreach ($categories as $c): ?>

                        <option value="<?= (int) $c['id'] ?>"
                            <?= $category === (int) $c['id'] ? 'selected' : '' ?>>

                            <?= esc($c['name']) ?>

                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <div class="col-md-2">
                <button class="btn btn-blue w-100 py-2">
                    <i class="bi bi-search"></i> Search
                </button>
            </div>

        </form>

        <div class="d-flex justify-content-between mb-3">

            <small class="fw-bold">
                <?= count($products) ?> items found
            </small>

            <a href="<?= site_url('shop') ?>#catalog"
                class="small text-decoration-underline">
                Reset filter
            </a>

        </div>

        <div class="row g-4">

            <?php if (empty($products)): ?>

                <div class="col-12 text-center py-5">
                    <h4>No products found.</h4>
                    <p>Try another keyword or category.</p>
                </div>

            <?php endif; ?>

            <?php foreach ($products as $p): ?>

                <div class="col-6 col-md-4 col-lg-3">

                    <div class="product-card">

                        <a href="<?= site_url('product/' . $p['id']) ?>">

                            <?php if (!empty($p['photo'])): ?>

                                <img src="<?= base_url('uploads/products/' . rawurlencode(basename($p['photo']))) ?>"
                                    class="product-image"
                                    alt="<?= esc($p['name'], 'attr') ?>">

                            <?php else: ?>

                                <div class="placeholder-image">
                                    <i class="bi bi-bag-heart"></i>
                                    <span class="fw-bold mt-2">LOOPED.</span>
                                    <small><?= esc($p['category_name']) ?></small>
                                </div>

                            <?php endif; ?>

                        </a>

                        <div class="p-3">

                            <span class="category-tag">
                                <?= esc($p['category_name']) ?>
                            </span>

                            <h5 class="product-name mt-2">
                                <?= esc($p['name']) ?>
                            </h5>

                            <div class="small text-muted mb-2">
                                Size <?= esc($p['size']) ?> ·
                                <?= esc($p['condition']) ?>
                            </div>

                            <div class="price mb-3">
                                Rp<?= number_format((int) $p['price'], 0, ',', '.') ?>
                            </div>

                            <?php if ((int) $p['stock'] > 0): ?>

                                <a href="<?= site_url('product/' . $p['id']) ?>"
                                    class="btn btn-blue w-100">
                                    View Item
                                </a>

                            <?php else: ?>

                                <button class="btn btn-secondary w-100" disabled>
                                    Sold Out
                                </button>

                            <?php endif; ?>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    </div>

</section>

<?= $this->endSection() ?>