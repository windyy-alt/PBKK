<?php

/** @var string $title */
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= esc($title ?? 'Dashboard') ?> | SIAKAD</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #730A16;
            --dark: #6A040F;
            --cream: #D5C4A6;
            --green: #5C6532;
            --rose: #C75256;
            --background: #F7F5F0;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--background);
            font-size: 14px;
            color: #333;
        }

        .sidebar {
            width: 245px;
            height: 100vh;
            position: fixed;
            background: var(--primary);
            color: white;
            display: flex;
            flex-direction: column;
            padding: 25px 16px;
            overflow-y: auto;
        }

        .brand {
            font-size: 28px;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .brand-subtitle {
            font-size: 10px;
            color: var(--cream);
        }

        .menu-label {
            color: var(--cream);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1px;
            margin: 24px 12px 12px;
        }

        .sidebar .nav-link {
            color: rgba(255, 255, 255, .8);
            padding: 12px 14px;
            border-radius: 7px;
            margin-bottom: 5px;
            font-size: 13px;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: rgba(255, 255, 255, .13);
            color: white;
        }

        .sidebar i {
            margin-right: 10px;
        }

        .main-content {
            margin-left: 245px;
            min-height: 100vh;
        }

        .topbar {
            background: white;
            padding: 18px 28px;
            border-bottom: 1px solid #E8E2D9;
        }

        .content {
            padding: 28px;
        }

        .card {
            border: 1px solid #E8E2D9;
            border-radius: 10px;
        }

        .page-title {
            color: var(--dark);
            font-weight: 800;
        }

        .btn-primary {
            background: var(--primary);
            border-color: var(--primary);
        }

        .btn-primary:hover {
            background: var(--dark);
            border-color: var(--dark);
        }

        .btn-success {
            background: var(--green);
            border-color: var(--green);
        }

        .table thead th {
            background: #F0E9DD;
            color: var(--dark);
            font-size: 12px;
        }

        .table td {
            vertical-align: middle;
        }

        .avatar {
            background: var(--cream);
            color: var(--dark);
            width: 38px;
            height: 38px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            font-weight: 700;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>

<body>

    <?php $role = session()->get('role'); ?>

    <aside class="sidebar">

        <div class="px-3 mb-3">
            <div class="brand">SIAKAD.</div>
            <div class="brand-subtitle">
                SISTEM INFORMASI AKADEMIK
            </div>
        </div>

        <hr>

        <div class="menu-label">MENU UTAMA</div>

        <a href="<?= site_url('dashboard') ?>"
            class="nav-link <?= $title === 'Dashboard' ? 'active' : '' ?>">
            <i class="bi bi-grid"></i> Dashboard
        </a>

        <?php if ($role === 'admin'): ?>

            <div class="menu-label">DATA AKADEMIK</div>

            <a href="<?= site_url('admin/mahasiswa') ?>" class="nav-link">
                <i class="bi bi-people"></i> Data Mahasiswa
            </a>

            <a href="<?= site_url('admin/dosen') ?>" class="nav-link">
                <i class="bi bi-person-badge"></i> Data Dosen
            </a>

            <a href="<?= site_url('admin/matakuliah') ?>" class="nav-link">
                <i class="bi bi-book"></i> Mata Kuliah
            </a>

        <?php elseif ($role === 'dosen'): ?>

            <div class="menu-label">PERKULIAHAN</div>

            <a href="<?= site_url('dosen/matakuliah') ?>" class="nav-link">
                <i class="bi bi-book"></i> Mata Kuliah Diampu
            </a>

            <a href="<?= site_url('dosen/nilai') ?>" class="nav-link">
                <i class="bi bi-pencil-square"></i> Input Nilai
            </a>

        <?php elseif ($role === 'mahasiswa'): ?>

            <div class="menu-label">AKADEMIK</div>

            <a href="<?= site_url('mahasiswa/krs') ?>" class="nav-link">
                <i class="bi bi-journal-plus"></i> Pengisian KRS
            </a>

            <a href="<?= site_url('mahasiswa/khs') ?>" class="nav-link">
                <i class="bi bi-file-earmark-text"></i> KHS
            </a>

            <a href="<?= site_url('mahasiswa/transkrip') ?>" class="nav-link">
                <i class="bi bi-mortarboard"></i> Transkrip Nilai
            </a>

        <?php endif; ?>

        <div class="mt-auto pt-4">

            <hr>

            <form action="<?= site_url('logout') ?>" method="post">
                <?= csrf_field() ?>

                <button class="nav-link border-0 bg-transparent w-100 text-start">
                    <i class="bi bi-box-arrow-left"></i> Logout
                </button>
            </form>

        </div>

    </aside>

    <main class="main-content">

        <header class="topbar d-flex justify-content-between align-items-center">

            <span class="text-muted">Portal Akademik</span>

            <div class="d-flex align-items-center gap-3">

                <div class="text-end">
                    <div class="fw-bold">
                        <?= esc(session()->get('name')) ?>
                    </div>

                    <small class="text-muted">
                        <?= esc(ucfirst($role)) ?>
                    </small>
                </div>

                <div class="avatar">
                    <?= esc(strtoupper(substr(session()->get('name'), 0, 1))) ?>
                </div>

            </div>

        </header>

        <section class="content">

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

        </section>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>