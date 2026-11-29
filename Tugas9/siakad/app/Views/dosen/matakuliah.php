<?php

/** @var array $matakuliah */
?>

<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<h3 class="page-title mb-2">Mata Kuliah Diampu</h3>

<p class="text-muted mb-4">
    Daftar mata kuliah yang Anda ampu.
</p>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">

            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode</th>
                        <th>Mata Kuliah</th>
                        <th>SKS</th>
                        <th>Semester</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (empty($matakuliah)): ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                Belum ada mata kuliah diampu.
                            </td>
                        </tr>
                    <?php endif; ?>

                    <?php foreach ($matakuliah as $i => $m): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><?= esc($m['kode']) ?></td>
                            <td><?= esc($m['nama']) ?></td>
                            <td><?= (int) $m['sks'] ?></td>
                            <td><?= (int) $m['semester'] ?></td>
                            <td>
                                <a href="<?= site_url('dosen/nilai') . '?matkul=' . (int) $m['id'] ?>"
                                    class="btn btn-sm btn-primary">
                                    <i class="bi bi-pencil-square"></i>
                                    Kelola Nilai
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                </tbody>
            </table>

        </div>
    </div>
</div>

<?= $this->endSection() ?>