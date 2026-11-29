<?php

/** @var string $title */
/** @var bool $transkrip */
/** @var array $mahasiswa */
/** @var array $rows */
/** @var int $totalSks */
/** @var int $sksDinilai */
/** @var float|null $ip */
/** @var string $tahun */
/** @var string $periode */
?>

<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h3 class="page-title mb-2"><?= esc($title) ?></h3>

        <p class="text-muted mb-0">
            <?= $transkrip
                ? 'Riwayat hasil studi akademik Anda.'
                : 'Hasil studi pada semester aktif.' ?>
        </p>
    </div>

    <button class="btn btn-primary d-print-none"
        onclick="window.print()">
        <i class="bi bi-printer"></i> Cetak
    </button>

</div>

<div class="card mb-4">
    <div class="card-body p-4">

        <h5 class="fw-bold mb-3">Identitas Mahasiswa</h5>

        <div class="row g-3">

            <div class="col-md-6">
                <small class="text-muted">Nama Mahasiswa</small>
                <div class="fw-bold">
                    <?= esc(session()->get('name')) ?>
                </div>
            </div>

            <div class="col-md-6">
                <small class="text-muted">NRP</small>
                <div class="fw-bold">
                    <?= esc($mahasiswa['nrp']) ?>
                </div>
            </div>

            <div class="col-md-6">
                <small class="text-muted">Program Studi</small>
                <div class="fw-bold">
                    <?= esc($mahasiswa['prodi']) ?>
                </div>
            </div>

            <div class="col-md-6">
                <small class="text-muted">Angkatan</small>
                <div class="fw-bold">
                    <?= (int) $mahasiswa['angkatan'] ?>
                </div>
            </div>

        </div>

    </div>
</div>

<div class="row g-3 mb-4">

    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body">
                <small class="text-muted">Total SKS</small>
                <h3 class="fw-bold mt-2">
                    <?= (int) $totalSks ?>
                </h3>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body">
                <small class="text-muted">SKS Sudah Dinilai</small>
                <h3 class="fw-bold mt-2">
                    <?= (int) $sksDinilai ?>
                </h3>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card h-100 text-white"
            style="background: #730A16;">

            <div class="card-body">
                <small>
                    <?= $transkrip
                        ? 'Indeks Prestasi Kumulatif'
                        : 'Indeks Prestasi Semester' ?>
                </small>

                <h3 class="fw-bold mt-2">
                    <?= $ip === null ? '-' : number_format($ip, 2) ?>
                    <small class="fs-6">/ 4.00</small>
                </h3>
            </div>

        </div>
    </div>

</div>

<div class="card">

    <div class="card-body">

        <h5 class="fw-bold mb-2">Daftar Nilai Mata Kuliah</h5>

        <p class="text-muted small">
            <?= $transkrip
                ? 'Seluruh periode akademik'
                : esc($tahun . ' — ' . $periode) ?>
        </p>

        <div class="table-responsive">

            <table class="table table-hover">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode</th>
                        <th>Mata Kuliah</th>
                        <th>SKS</th>

                        <?php if ($transkrip): ?>
                            <th>Periode</th>
                        <?php endif; ?>

                        <th>Nilai Angka</th>
                        <th>Nilai Huruf</th>
                        <th>Bobot</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (empty($rows)): ?>
                        <tr>
                            <td colspan="<?= $transkrip ? 8 : 7 ?>"
                                class="text-center text-muted py-4">
                                Belum ada data hasil studi.
                            </td>
                        </tr>
                    <?php endif; ?>

                    <?php foreach ($rows as $i => $row): ?>

                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><?= esc($row['kode']) ?></td>
                            <td><?= esc($row['nama']) ?></td>
                            <td><?= (int) $row['sks'] ?></td>

                            <?php if ($transkrip): ?>
                                <td>
                                    <?= esc($row['tahun_akademik']) ?>
                                    <?= esc($row['periode']) ?>
                                </td>
                            <?php endif; ?>

                            <td>
                                <?= $row['nilai'] === null
                                    ? 'Belum dinilai'
                                    : number_format((float) $row['nilai'], 2) ?>
                            </td>

                            <td>
                                <span class="fw-bold"
                                    style="color: #730A16;">
                                    <?= esc($row['huruf']) ?>
                                </span>
                            </td>

                            <td>
                                <?= $row['bobot'] === null
                                    ? '-'
                                    : number_format($row['bobot'], 2) ?>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<style>
    @media print {

        .sidebar,
        .topbar {
            display: none !important;
        }

        .main-content {
            margin-left: 0 !important;
        }

        body {
            background: white;
        }

        .card {
            break-inside: avoid;
        }
    }
</style>

<?= $this->endSection() ?>