<?= $this->extend('layouts/main') ?>
<?php
/** @var int $totalMahasiswa */
/** @var int $totalDosen */
/** @var int $totalMatkul */
?>

<?= $this->section('content') ?>

<h3 class="page-title mb-2">Dashboard</h3>

<p class="text-muted mb-4">
    Selamat datang, <?= esc(session()->get('name')) ?>!
</p>

<div class="card mb-4 text-white" style="background: #730A16;">
    <div class="card-body p-4">

        <small style="color: #D5C4A6;">
            PORTAL AKADEMIK
        </small>

        <h4 class="fw-bold mt-2">
            Sistem Informasi Akademik
        </h4>

        <p class="mb-0">
            Kelola aktivitas akademik dengan mudah dalam satu sistem.
        </p>

    </div>
</div>

<?php if (session()->get('role') === 'admin'): ?>

    <div class="row g-3">

        <?php
        $cards = [
            ['Mahasiswa', $totalMahasiswa, '#730A16', 'people'],
            ['Dosen', $totalDosen, '#5C6532', 'person-badge'],
            ['Mata Kuliah', $totalMatkul, '#C75256', 'book']
        ];
        ?>

        <?php foreach ($cards as $card): ?>

            <div class="col-md-4">

                <div class="card h-100"
                    style="border-left: 4px solid <?= esc($card[2]) ?>;">

                    <div class="card-body p-4">

                        <div class="d-flex justify-content-between align-items-center">

                            <div>
                                <div class="text-muted mb-2">
                                    Total <?= esc($card[0]) ?>
                                </div>

                                <h2 class="fw-bold mb-0"
                                    style="color: <?= esc($card[2]) ?>;">
                                    <?= number_format((int) $card[1]) ?>
                                </h2>
                            </div>

                            <i class="bi bi-<?= esc($card[3]) ?> fs-2"
                                style="color: <?= esc($card[2]) ?>;">
                            </i>

                        </div>

                    </div>

                </div>

            </div>

        <?php endforeach; ?>

    </div>

<?php elseif (session()->get('role') === 'dosen'): ?>

    <div class="card">
        <div class="card-body p-4">
            <h5 class="fw-bold">Portal Dosen</h5>
            <p class="text-muted mb-0">
                Lihat mata kuliah yang diampu dan kelola nilai mahasiswa.
            </p>
        </div>
    </div>

<?php else: ?>

    <div class="card">
        <div class="card-body p-4">
            <h5 class="fw-bold">Portal Mahasiswa</h5>
            <p class="text-muted mb-0">
                Isi KRS, lihat hasil studi, dan akses transkrip nilai.
            </p>
        </div>
    </div>

<?php endif; ?>

<?= $this->endSection() ?>