<?php

/** @var array $orders */
?>

<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="container py-5">

    <span class="category-tag" style="background: #86C5FF;">
        YOUR FASHION JOURNEY
    </span>

    <h1 class="section-title mt-3">My orders.</h1>

    <p class="mb-4">Keep track of your favorite finds.</p>

    <?php if (empty($orders)): ?>

        <div class="product-card text-center p-5">

            <i class="bi bi-box-seam display-1"
                style="color: #2E5AA7;"></i>

            <h2 class="mt-3">No orders yet.</h2>

            <p>Your next favorite piece is waiting.</p>

            <div>
                <a href="<?= site_url('shop') ?>#catalog"
                    class="btn btn-looped">
                    START SHOPPING
                </a>
            </div>

        </div>

    <?php endif; ?>

    <?php foreach ($orders as $order): ?>

        <div class="product-card mb-4" style="height: auto;">

            <div class="p-3 d-flex justify-content-between align-items-center"
                style="background: #86C5FF;">

                <div>
                    <h5 class="mb-1">
                        Order #<?= str_pad((string) $order['id'], 5, '0', STR_PAD_LEFT) ?>
                    </h5>

                    <small>
                        <?= esc($order['created_at'] instanceof \DateTimeInterface
                            ? $order['created_at']->format('Y-m-d H:i')
                            : substr((string) $order['created_at'], 0, 16)) ?>
                    </small>
                </div>

                <span class="badge rounded-pill text-bg-primary p-2">
                    <?= esc($order['status']) ?>
                </span>

            </div>

            <div class="p-4">

                <?php foreach ($order['items'] as $item): ?>

                    <div class="d-flex justify-content-between align-items-center mb-3">

                        <div>
                            <h5 class="product-name mb-1">
                                <?= esc($item['product_name']) ?>
                            </h5>

                            <small class="text-muted">
                                Quantity: <?= (int) $item['quantity'] ?>
                            </small>
                        </div>

                        <strong>
                            Rp<?= number_format(
                                    (int) $item['price'] * (int) $item['quantity'],
                                    0,
                                    ',',
                                    '.'
                                ) ?>
                        </strong>

                    </div>

                <?php endforeach; ?>

                <hr>

                <div class="row g-3">

                    <div class="col-md-8">
                        <small class="text-muted">Shipping Address</small>

                        <div class="fw-bold">
                            <?= esc($order['recipient']) ?>
                        </div>

                        <div class="small">
                            <?= esc($order['address']) ?>
                        </div>
                    </div>

                    <div class="col-md-4 text-md-end">

                        <small class="text-muted">Order Total</small>

                        <h4 class="price">
                            Rp<?= number_format((int) $order['total'], 0, ',', '.') ?>
                        </h4>

                        <small>Cash on Delivery</small>

                    </div>

                </div>

            </div>

        </div>

    <?php endforeach; ?>

</div>

<?= $this->endSection() ?>