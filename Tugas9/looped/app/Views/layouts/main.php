<?php

/** @var string $title */
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= esc($title ?? 'Home') ?> | LOOPED</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --blue: #2E5AA7;
            --sky: #86C5FF;
            --orange: #FFA62B;
            --cream: #F8E6A0;
            --dark: #18243B;
        }

        body {
            background: var(--cream);
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--dark);
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        .brand {
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 700;
        }

        a {
            text-decoration: none;
        }

        .navbar {
            background: var(--blue);
            padding: 18px 0;
        }

        .brand {
            font-size: 36px;
            letter-spacing: -2px;
            color: var(--cream);
        }

        .brand:hover {
            color: var(--orange);
        }

        .navbar .nav-link {
            color: white;
            font-weight: 600;
            font-size: 14px;
        }

        .navbar .nav-link:hover {
            color: var(--orange);
        }

        .hero {
            padding: 65px 0;
        }

        .hero h1 {
            font-size: clamp(48px, 7vw, 90px);
            line-height: .98;
            letter-spacing: -4px;
            color: var(--blue);
        }

        .hero-art {
            background: var(--sky);
            border: 2px solid var(--blue);
            min-height: 340px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            overflow: hidden;
            color: var(--blue);
            border-radius: 120px 120px 12px 12px;
        }

        .hero-art i {
            font-size: 110px;
        }

        .btn-looped {
            background: var(--orange);
            border: 2px solid var(--dark);
            color: var(--dark);
            font-weight: 700;
            border-radius: 5px;
            padding: 12px 22px;
        }

        .btn-looped:hover {
            background: var(--blue);
            color: white;
            border-color: var(--blue);
        }

        .btn-blue {
            background: var(--blue);
            color: white;
            font-weight: 600;
        }

        .btn-blue:hover {
            background: var(--dark);
            color: white;
        }

        .promo-strip {
            background: var(--orange);
            border-top: 2px solid var(--dark);
            border-bottom: 2px solid var(--dark);
            padding: 14px;
            font-size: 13px;
            text-align: center;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .section-title {
            color: var(--blue);
            font-size: 42px;
            letter-spacing: -2px;
        }

        .product-card {
            background: white;
            border: 2px solid var(--blue);
            border-radius: 10px;
            overflow: hidden;
            height: 100%;
            transition: transform .2s;
        }

        .product-card:hover {
            transform: translateY(-4px);
        }

        .product-image {
            width: 100%;
            aspect-ratio: 4 / 5;
            object-fit: cover;
            display: block;
        }

        .placeholder-image {
            aspect-ratio: 4 / 5;
            background: var(--sky);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: var(--blue);
        }

        .placeholder-image i {
            font-size: 55px;
        }

        .product-name {
            color: var(--blue);
            font-weight: 700;
        }

        .price {
            color: var(--blue);
            font-weight: 800;
            font-size: 19px;
        }

        .category-tag {
            display: inline-block;
            background: var(--cream);
            color: var(--dark);
            font-size: 10px;
            font-weight: 700;
            padding: 5px 10px;
            border-radius: 20px;
        }

        .form-control,
        .form-select {
            border: 1px solid var(--blue);
            padding: 11px;
            font-size: 14px;
        }

        footer {
            background: var(--blue);
            color: var(--cream);
            padding: 35px 0;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">

            <a href="<?= site_url('/') ?>" class="brand">looped.</a>

            <button class="navbar-toggler"
                data-bs-toggle="collapse"
                data-bs-target="#navbarMenu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarMenu">

                <div class="navbar-nav ms-auto align-items-lg-center gap-3">

                    <a href="<?= site_url('/') ?>" class="nav-link">Home</a>

                    <a href="<?= site_url('shop') ?>#catalog" class="nav-link">Shop</a>

                    <a href="<?= site_url('cart') ?>" class="nav-link">
                        <i class="bi bi-bag"></i> Cart
                    </a>

                    <?php if (session()->get('logged_in')): ?>

                        <?php if (session()->get('role') === 'admin'): ?>

                            <a href="<?= site_url('admin') ?>" class="nav-link">
                                Dashboard
                            </a>

                        <?php else: ?>

                            <a href="<?= site_url('orders') ?>" class="nav-link">
                                My Orders
                            </a>

                        <?php endif; ?>

                        <span class="text-white small">
                            Hi, <?= esc(session()->get('name')) ?>
                        </span>

                        <form action="<?= site_url('logout') ?>" method="post">
                            <?= csrf_field() ?>

                            <button class="btn btn-looped btn-sm">
                                Logout
                            </button>
                        </form>

                    <?php else: ?>

                        <a href="<?= site_url('login') ?>" class="nav-link">
                            <i class="bi bi-person"></i> Login
                        </a>

                    <?php endif; ?>

                </div>

            </div>

        </div>
    </nav>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="container mt-3">
            <div class="alert alert-success">
                <?= esc(session()->getFlashdata('success')) ?>
            </div>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="container mt-3">
            <div class="alert alert-danger">
                <?= esc(session()->getFlashdata('error')) ?>
            </div>
        </div>
    <?php endif; ?>

    <main style="min-height: 70vh;">

        <?= $this->renderSection('content') ?>

    </main>

    <footer>
        <div class="container d-flex flex-wrap justify-content-between align-items-center">

            <div>
                <div class="brand">looped.</div>
                <small>Good Style Goes Around.</small>
            </div>

            <small>&copy; <?= date('Y') ?> LOOPED. All rights reserved.</small>

        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>