<?php

/** @var array $rows */
?>

<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<h3 class="page-title mb-2">Input Nilai Mahasiswa</h3>

<p class="text-muted mb-4">
    Kelola nilai mahasiswa pada semester aktif.
</p>

<div class="card mb-4">
    <div class="card-body d-flex justify-content-between align-items-center">

        <div>
            <small class="text-muted">Periode Akademik</small>
            <h5 class="fw-bold mb-0 mt-1">2026/2027 — Ganjil</h5>
        </div>

        <span class="badge text-bg-success">Semester Aktif</span>

    </div>
</div>

<div class="card">
    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0">Daftar Peserta Kuliah</h5>

            <a href="<?= site_url('dosen/nilai') ?>"
                class="btn btn-sm btn-outline-secondary">
                Semua Mata Kuliah
            </a>
        </div>

        <div class="table-responsive">

            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>NRP</th>
                        <th>Nama Mahasiswa</th>
                        <th>Mata Kuliah</th>
                        <th>Nilai (0–100)</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (empty($rows)): ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                Belum ada mahasiswa yang mengambil mata kuliah.
                            </td>
                        </tr>
                    <?php endif; ?>

                    <?php foreach ($rows as $i => $row): ?>

                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><?= esc($row['nrp']) ?></td>
                            <td><?= esc($row['name']) ?></td>
                            <td><?= esc($row['matkul']) ?></td>

                            <td>
                                <form action="<?= site_url('dosen/nilai/simpan/' . $row['id']) ?>"
                                    method="post"
                                    class="d-flex gap-2">

                                    <?= csrf_field() ?>

                                    <input type="number"
                                        name="nilai"
                                        min="0"
                                        max="100"
                                        step="0.01"
                                        value="<?= esc((string) ($row['nilai'] ?? '')) ?>"
                                        class="form-control form-control-sm"
                                        style="width: 90px;"
                                        required>

                                    <button class="btn btn-sm btn-success">
                                        Simpan
                                    </button>

                                </form>
                            </td>

                            <td>
                                <?php if ($row['nilai'] !== null): ?>
                                    <span class="badge text-bg-success">
                                        Sudah Dinilai
                                    </span>
                                <?php else: ?>
                                    <span class="badge text-bg-warning">
                                        Belum Dinilai
                                    </span>
                                <?php endif; ?>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                </tbody>
            </table>

        </div>
    </div>
</div>

<?= $this->endSection() ?>