<?php

/** @var int $totalProducts */
/** @var int $totalOrders */
/** @var int $totalCustomers */
/** @var int $pendingOrders */
?>

<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<h2 class="page-title mb-1">Dashboard.</h2>

<p class="text-muted mb-4">
    Welcome to your LOOPED management studio.
</p>

<div class="card mb-4" style="background: #86C5FF;">

    <div class="card-body p-4">

        <small class="fw-bold">GOOD STYLE GOES AROUND.</small>

        <h2 class="mt-2">Hey, Admin!</h2>

        <p class="mb-0">
            Manage your products, customers, and orders in one place.
        </p>

    </div>

</div>

<div class="row g-3">

    <?php
    $cards = [
        ['Products', $totalProducts, 'bag', '#F8E6A0'],
        ['Orders', $totalOrders, 'box-seam', '#86C5FF'],
        ['Customers', $totalCustomers, 'people', '#FFA62B'],
        ['Pending Orders', $pendingOrders, 'clock', '#FFFFFF']
    ];
    ?>

    <?php foreach ($cards as $c): ?>

        <div class="col-md-6 col-xl-3">

            <div class="card h-100"
                style="background: <?= esc($c[3]) ?>;">

                <div class="card-body p-4">

                    <i class="bi bi-<?= esc($c[2]) ?> fs-3"></i>

                    <p class="mt-3 mb-1 fw-bold">
                        <?= esc($c[0]) ?>
                    </p>

                    <h1 class="mb-0">
                        <?= (int) $c[1] ?>
                    </h1>

                </div>

            </div>

        </div>

    <?php endforeach; ?>

</div>

<?= $this->endSection() ?>