<?php

/** @var string $title */
/** @var string $type */
/** @var array $config */
/** @var array $rows */
/** @var array $dosen */
?>

<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h3 class="page-title mb-1"><?= esc($title) ?></h3>
        <p class="text-muted mb-0">
            Kelola data akademik SIAKAD.
        </p>
    </div>

    <button class="btn btn-success"
        data-bs-toggle="modal"
        data-bs-target="#formModal"
        onclick="openForm()">
        <i class="bi bi-plus-lg"></i> Tambah Data
    </button>

</div>

<div class="card">

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-hover">

                <thead>
                    <tr>
                        <th>No.</th>

                        <?php if ($config['role']): ?>
                            <th>Nama</th>
                            <th>Email</th>
                        <?php endif; ?>

                        <?php foreach ($config['fields'] as $label): ?>
                            <th><?= esc($label) ?></th>
                        <?php endforeach; ?>

                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (empty($rows)): ?>
                        <tr>
                            <td colspan="<?= count($config['fields']) + ($config['role'] ? 4 : 2) ?>"
                                class="text-center text-muted py-4">
                                Belum ada data.
                            </td>
                        </tr>
                    <?php endif; ?>

                    <?php foreach ($rows as $i => $row): ?>

                        <tr>
                            <td><?= $i + 1 ?></td>

                            <?php if ($config['role']): ?>
                                <td><?= esc($row['name']) ?></td>
                                <td><?= esc($row['email']) ?></td>
                            <?php endif; ?>

                            <?php foreach ($config['fields'] as $field => $label): ?>

                                <td>
                                    <?= esc((string) (
                                        $field === 'dosen_id'
                                        ? $row['dosen_name']
                                        : $row[$field]
                                    )) ?>
                                </td>

                            <?php endforeach; ?>

                            <td>

                                <div class="d-flex gap-2">

                                    <button class="btn btn-sm btn-outline-secondary"
                                        data-bs-toggle="modal"
                                        data-bs-target="#formModal"
                                        data-row="<?= esc(json_encode($row), 'attr') ?>"
                                        onclick="openForm(JSON.parse(this.dataset.row))">
                                        <i class="bi bi-pencil"></i>
                                    </button>

                                    <form action="<?= site_url('admin/' . $type . '/delete/' . $row['id']) ?>"
                                        method="post"
                                        onsubmit="return confirm('Hapus data ini?')">

                                        <?= csrf_field() ?>

                                        <button class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>

                                    </form>

                                </div>

                            </td>
                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<!-- Modal Tambah dan Edit -->

<div class="modal fade" id="formModal" tabindex="-1">

    <div class="modal-dialog">

        <div class="modal-content">

            <form action="<?= site_url('admin/' . $type . '/save') ?>"
                method="post"
                id="dataForm">

                <?= csrf_field() ?>

                <input type="hidden" name="id" id="id">

                <div class="modal-header">

                    <h5 class="modal-title" id="modalTitle">
                        Tambah Data
                    </h5>

                    <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">
                    </button>

                </div>

                <div class="modal-body">

                    <?php if ($config['role']): ?>

                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="name"
                                class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email"
                                class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password"
                                class="form-control" minlength="8">
                            <small class="text-muted">
                                Kosongkan saat edit jika tidak ingin mengganti password.
                            </small>
                        </div>

                    <?php endif; ?>

                    <?php foreach ($config['fields'] as $field => $label): ?>

                        <div class="mb-3">

                            <label class="form-label">
                                <?= esc($label) ?>
                            </label>

                            <?php if ($field === 'dosen_id'): ?>

                                <select name="dosen_id"
                                    class="form-select" required>

                                    <option value="">Pilih Dosen</option>

                                    <?php foreach ($dosen as $d): ?>

                                        <option value="<?= esc((string) $d['id']) ?>">
                                            <?= esc($d['name']) ?>
                                        </option>

                                    <?php endforeach; ?>

                                </select>

                            <?php else: ?>

                                <input
                                    type="<?= in_array($field, ['sks', 'semester', 'angkatan']) ? 'number' : 'text' ?>"
                                    name="<?= esc($field) ?>"
                                    class="form-control"
                                    required>

                            <?php endif; ?>

                        </div>

                    <?php endforeach; ?>

                </div>

                <div class="modal-footer">

                    <button type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">
                        Batal
                    </button>

                    <button type="submit" class="btn btn-success">
                        Simpan
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<script>
    function openForm(data = null) {
        const form = document.getElementById('dataForm');

        form.reset();

        document.getElementById('id').value = '';

        document.getElementById('modalTitle').textContent =
            data ? 'Edit Data' : 'Tambah Data';

        const password = form.elements.namedItem('password');

        if (password) {
            password.required = !data;
        }

        if (data) {
            Object.keys(data).forEach(key => {
                const field = form.elements.namedItem(key);

                if (field && key !== 'password') {
                    field.value = data[key] ?? '';
                }
            });
        }
    }
</script>

<?= $this->endSection() ?>