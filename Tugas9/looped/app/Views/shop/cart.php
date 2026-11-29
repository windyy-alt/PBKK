<?php

/** @var array $items */
/** @var int $total */
/** @var bool $available */
?>

<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="container py-5">

    <span class="category-tag" style="background: #86C5FF;">
        GOOD FINDS, GREAT CHOICES
    </span>

    <h1 class="section-title mt-3">Your bag.</h1>

    <p class="mb-4">One step closer to your next favorite fit.</p>

    <?php if (empty($items)): ?>

        <div class="product-card text-center p-5">

            <i class="bi bi-bag-heart display-1"
                style="color: #2E5AA7;"></i>

            <h2 class="mt-3">Your bag is empty.</h2>

            <p>Let's find something you'll love.</p>

            <div>
                <a href="<?= site_url('shop') ?>#catalog"
                    class="btn btn-looped">
                    EXPLORE THE SHOP
                </a>
            </div>

        </div>

    <?php else: ?>

        <div class="row g-4">

            <div class="col-lg-8">

                <?php foreach ($items as $item): ?>

                    <div class="product-card p-3 mb-3"
                        style="height: auto;">

                        <div class="d-flex gap-3 align-items-center">

                            <?php if (!empty($item['photo'])): ?>

                                <img src="<?= base_url('uploads/products/' . rawurlencode(basename($item['photo']))) ?>"
                                    alt="<?= esc($item['name'], 'attr') ?>"
                                    style="width: 90px; height: 110px; object-fit: cover; border-radius: 6px;">

                            <?php else: ?>

                                <div class="d-flex align-items-center justify-content-center rounded"
                                    style="width: 90px; height: 110px; background: #86C5FF; color: #2E5AA7;">

                                    <i class="bi bi-bag-heart fs-1"></i>

                                </div>

                            <?php endif; ?>

                            <div class="flex-grow-1">

                                <h5 class="product-name mb-1">
                                    <?= esc($item['name']) ?>
                                </h5>

                                <div class="small text-muted mb-2">
                                    Size <?= esc($item['size']) ?> ·
                                    <?= esc($item['condition']) ?>
                                </div>

                                <div class="small">
                                    Quantity: <?= (int) $item['quantity'] ?>
                                </div>

                                <div class="price mt-2">
                                    Rp<?= number_format($item['subtotal'], 0, ',', '.') ?>
                                </div>

                                <?php if ((int) $item['stock'] < $item['quantity']): ?>

                                    <small class="text-danger">
                                        No longer available. Please remove.
                                    </small>

                                <?php endif; ?>

                            </div>

                            <form method="post"
                                action="<?= site_url('cart/remove/' . $item['id']) ?>">

                                <?= csrf_field() ?>

                                <button class="btn btn-outline-danger btn-sm">
                                    <i class="bi bi-trash"></i>
                                </button>

                            </form>

                        </div>

                    </div>

                <?php endforeach; ?>

                <a href="<?= site_url('shop') ?>#catalog"
                    class="fw-bold">

                    <i class="bi bi-arrow-left"></i> Continue Shopping

                </a>

            </div>

            <div class="col-lg-4">

                <div class="product-card p-4"
                    style="height: auto; background: #86C5FF;">

                    <h3>Order summary.</h3>

                    <hr>

                    <div class="d-flex justify-content-between">
                        <span>Subtotal</span>

                        <strong>
                            Rp<?= number_format($total, 0, ',', '.') ?>
                        </strong>
                    </div>

                    <div class="d-flex justify-content-between mt-2">
                        <span>Shipping</span>
                        <strong>Free</strong>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between align-items-center mb-4">

                        <h5 class="mb-0">Total</h5>

                        <h4 class="mb-0">
                            Rp<?= number_format($total, 0, ',', '.') ?>
                        </h4>

                    </div>

                    <?php if (!$available): ?>

                        <div class="alert alert-warning">
                            Remove unavailable items before checkout.
                        </div>

                    <?php elseif (!session()->get('logged_in')): ?>

                        <a href="<?= site_url('login') ?>"
                            class="btn btn-looped w-100">

                            SIGN IN TO CHECKOUT

                        </a>

                    <?php elseif (session()->get('role') === 'customer'): ?>

                        <form method="post"
                            action="<?= site_url('checkout') ?>">

                            <?= csrf_field() ?>

                            <h5 class="mb-3">Shipping details.</h5>

                            <div class="mb-3">
                                <label class="form-label fw-bold">
                                    Recipient Name
                                </label>

                                <input type="text"
                                    name="recipient"
                                    class="form-control"
                                    value="<?= esc(session()->get('name')) ?>"
                                    required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">
                                    Phone Number
                                </label>

                                <input type="tel"
                                    name="phone"
                                    class="form-control"
                                    required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">
                                    Shipping Address
                                </label>

                                <textarea name="address"
                                    class="form-control"
                                    rows="3"
                                    required></textarea>
                            </div>

                            <div class="bg-white rounded p-3 mb-3">

                                <small class="fw-bold">Payment Method</small>

                                <div>Cash on Delivery</div>

                            </div>

                            <button class="btn btn-looped w-100"
                                onclick="return confirm('Place this order?')">

                                PLACE ORDER
                                <i class="bi bi-arrow-up-right"></i>

                            </button>

                        </form>

                    <?php else: ?>

                        <p>Checkout is only available for customers.</p>

                    <?php endif; ?>

                </div>

            </div>

        </div>

    <?php endif; ?>

</div>

<?= $this->endSection() ?>