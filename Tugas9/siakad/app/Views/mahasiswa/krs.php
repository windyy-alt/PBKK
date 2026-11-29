<?php

/** @var array $matakuliah */
/** @var array $krs */
/** @var array $selected */
/** @var int $totalSks */
/** @var string $tahun */
/** @var string $periode */
?>

<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<h3 class="page-title mb-2">Pengisian KRS</h3>

<p class="text-muted mb-4">
    Pilih mata kuliah yang ingin Anda ambil.
</p>

<div class="row g-3 mb-4">

    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <small class="text-muted">Tahun Akademik</small>
                <h5 class="fw-bold mt-2">
                    <?= esc($tahun) ?>
                </h5>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <small class="text-muted">Semester Akademik</small>
                <h5 class="fw-bold mt-2">
                    <?= esc($periode) ?>
                </h5>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <small class="text-muted">Total SKS Diambil</small>
                <h5 class="fw-bold mt-2" style="color: #730A16;">
                    <?= (int) $totalSks ?> SKS
                </h5>
            </div>
        </div>
    </div>

</div>

<div class="card mb-4">

    <div class="card-body">

        <h5 class="fw-bold mb-3">Mata Kuliah Tersedia</h5>

        <div class="table-responsive">

            <table class="table table-hover">

                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Mata Kuliah</th>
                        <th>SKS</th>
                        <th>Semester</th>
                        <th>Dosen Pengampu</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (empty($matakuliah)): ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted">
                                Belum ada mata kuliah tersedia.
                            </td>
                        </tr>
                    <?php endif; ?>

                    <?php foreach ($matakuliah as $m): ?>

                        <tr>
                            <td><?= esc($m['kode']) ?></td>
                            <td><?= esc($m['nama']) ?></td>
                            <td><?= (int) $m['sks'] ?></td>
                            <td><?= (int) $m['semester'] ?></td>
                            <td><?= esc($m['dosen_name']) ?></td>

                            <td>

                                <?php if (in_array((int) $m['id'], $selected, true)): ?>

                                    <span class="badge text-bg-secondary">
                                        Sudah Diambil
                                    </span>

                                <?php else: ?>

                                    <form method="post"
                                        action="<?= site_url('mahasiswa/krs/ambil') ?>">

                                        <?= csrf_field() ?>

                                        <input type="hidden"
                                            name="mata_kuliah_id"
                                            value="<?= (int) $m['id'] ?>">

                                        <button class="btn btn-sm btn-success">
                                            <i class="bi bi-plus-lg"></i> Ambil
                                        </button>

                                    </form>

                                <?php endif; ?>

                            </td>
                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<div class="card">

    <div class="card-body">

        <h5 class="fw-bold mb-3">KRS Saya</h5>

        <div class="table-responsive">

            <table class="table table-hover">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode</th>
                        <th>Mata Kuliah</th>
                        <th>SKS</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (empty($krs)): ?>

                        <tr>
                            <td colspan="5"
                                class="text-center text-muted py-4">
                                Anda belum mengambil mata kuliah.
                            </td>
                        </tr>

                    <?php endif; ?>

                    <?php foreach ($krs as $i => $k): ?>

                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><?= esc($k['kode']) ?></td>
                            <td><?= esc($k['nama']) ?></td>
                            <td><?= (int) $k['sks'] ?></td>

                            <td>

                                <?php if ($k['nilai'] === null): ?>

                                    <form method="post"
                                        action="<?= site_url('mahasiswa/krs/batal/' . $k['id']) ?>"
                                        onsubmit="return confirm('Batalkan mata kuliah ini?')">

                                        <?= csrf_field() ?>

                                        <button class="btn btn-sm btn-outline-danger">
                                            Batalkan
                                        </button>

                                    </form>

                                <?php else: ?>

                                    <span class="text-muted">
                                        Sudah dinilai
                                    </span>

                                <?php endif; ?>

                            </td>
                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

        <hr>

        <div class="text-end fw-bold">
            Total SKS: <?= (int) $totalSks ?>
        </div>

    </div>

</div>

<?= $this->endSection() ?>