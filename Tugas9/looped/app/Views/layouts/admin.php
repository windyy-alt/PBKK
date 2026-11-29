<?php

/** @var string $title */
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= esc($title ?? 'Dashboard') ?> | LOOPED Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            background: #FFF9E6;
            color: #18243B;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 14px;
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

        .sidebar {
            position: fixed;
            width: 240px;
            height: 100vh;
            background: #2E5AA7;
            padding: 24px 18px;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
        }

        .brand {
            color: #F8E6A0;
            font-size: 40px;
            letter-spacing: -3px;
        }

        .sidebar .nav-link {
            color: white;
            padding: 13px;
            border-radius: 6px;
            margin-bottom: 5px;
        }

        .sidebar .nav-link:hover {
            background: #86C5FF;
            color: #18243B;
        }

        .sidebar .nav-link i {
            margin-right: 10px;
        }

        .main-content {
            margin-left: 240px;
        }

        .topbar {
            background: #F8E6A0;
            padding: 20px 28px;
            border-bottom: 2px solid #2E5AA7;
        }

        .content {
            padding: 28px;
        }

        .page-title {
            color: #2E5AA7;
            font-weight: 700;
        }

        .card {
            border: 1px solid #2E5AA7;
            border-radius: 10px;
        }

        .btn-primary {
            background: #2E5AA7;
            border-color: #2E5AA7;
        }

        .btn-warning {
            background: #FFA62B;
            border-color: #18243B;
            font-weight: 600;
        }

        .table thead th {
            background: #86C5FF;
            color: #18243B;
        }

        .table td {
            vertical-align: middle;
        }

        @media (max-width: 768px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>

<body>

    <aside class="sidebar">

        <div class="px-3">
            <div class="brand">looped.</div>
            <small class="text-white">STORE MANAGEMENT</small>
        </div>

        <hr class="text-white">

        <small class="text-white px-3 mb-3">MENU</small>

        <a href="<?= site_url('admin') ?>" class="nav-link">
            <i class="bi bi-grid"></i> Dashboard
        </a>

        <a href="<?= site_url('admin/products') ?>" class="nav-link">
            <i class="bi bi-bag"></i> Products
        </a>

        <a href="<?= site_url('admin/categories') ?>" class="nav-link">
            <i class="bi bi-tags"></i> Categories
        </a>

        <a href="<?= site_url('admin/orders') ?>" class="nav-link">
            <i class="bi bi-box-seam"></i> Orders
        </a>

        <div class="mt-auto pt-4">

            <hr class="text-white">

            <a href="<?= site_url('/') ?>" class="nav-link">
                <i class="bi bi-shop"></i> View Store
            </a>

            <form method="post" action="<?= site_url('logout') ?>">

                <?= csrf_field() ?>

                <button class="btn btn-warning w-100">
                    <i class="bi bi-box-arrow-left"></i> Logout
                </button>

            </form>

        </div>

    </aside>

    <main class="main-content">

        <header class="topbar d-flex justify-content-between">

            <span class="fw-bold">LOOPED / Admin Studio</span>

            <span><?= esc(session()->get('name')) ?></span>

        </header>

        <div class="content">

            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success">
                    <?= esc(session()->getFlashdata('success')) ?>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger">
                    <?= esc(session()->getFlashdata('error')) ?>
                </div>
            <?php endif; ?>

            <?= $this->renderSection('content') ?>

        </div>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>