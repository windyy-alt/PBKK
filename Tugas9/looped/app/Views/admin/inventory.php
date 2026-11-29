<?php

/** @var string $title */
/** @var string $type */
/** @var array $rows */
/** @var array $categories */
/** @var array|null $edit */

$isProduct = $type === 'products';
?>

<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<h2 class="page-title mb-1"><?= esc($title) ?>.</h2>

<p class="text-muted mb-4">
    Manage your LOOPED <?= esc($type) ?>.
</p>

<div class="row g-4">

    <div class="col-xl-4">

        <div class="card">
            <div class="card-body p-4">

                <h4 class="mb-4">
                    <?= $edit ? 'Edit' : 'Add' ?>
                    <?= $isProduct ? 'Product' : 'Category' ?>
                </h4>

                <form method="post"
                    enctype="multipart/form-data"
                    action="<?= site_url('admin/' . $type . '/save') ?>">

                    <?= csrf_field() ?>

                    <input type="hidden" name="id"
                        value="<?= (int) ($edit['id'] ?? 0) ?>">

                    <div class="mb-3">
                        <label class="form-label fw-bold">Name</label>

                        <input type="text" name="name"
                            class="form-control"
                            value="<?= esc($edit['name'] ?? '') ?>"
                            required>
                    </div>

                    <?php if ($isProduct): ?>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Category</label>

                            <select name="category_id"
                                class="form-select" required>

                                <option value="">Select Category</option>

                                <?php foreach ($categories as $c): ?>

                                    <option value="<?= (int) $c['id'] ?>"
                                        <?= (int) ($edit['category_id'] ?? 0) === (int) $c['id'] ? 'selected' : '' ?>>

                                        <?= esc($c['name']) ?>

                                    </option>

                                <?php endforeach; ?>

                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Description</label>

                            <textarea name="description"
                                class="form-control"
                                rows="3"><?= esc($edit['description'] ?? '') ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Price (Rp)</label>

                            <input type="number" name="price"
                                class="form-control" min="0"
                                value="<?= esc((string) ($edit['price'] ?? '')) ?>"
                                required>
                        </div>

                        <div class="row g-3 mb-3">

                            <div class="col-6">
                                <label class="form-label fw-bold">Size</label>

                                <input type="text" name="size"
                                    class="form-control"
                                    placeholder="S, M, L..."
                                    value="<?= esc($edit['size'] ?? '') ?>"
                                    required>
                            </div>

                            <div class="col-6">
                                <label class="form-label fw-bold">Stock</label>

                                <input type="number" name="stock"
                                    class="form-control" min="0"
                                    value="<?= (int) ($edit['stock'] ?? 1) ?>"
                                    required>
                            </div>

                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Condition</label>

                            <select name="condition"
                                class="form-select" required>

                                <?php foreach (['Like New', 'Excellent', 'Good', 'Fair'] as $condition): ?>

                                    <option value="<?= esc($condition) ?>"
                                        <?= ($edit['condition'] ?? '') === $condition ? 'selected' : '' ?>>

                                        <?= esc($condition) ?>

                                    </option>

                                <?php endforeach; ?>

                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Product Photo</label>

                            <?php if (!empty($edit['photo'])): ?>

                                <img src="<?= base_url('uploads/products/' . rawurlencode(basename($edit['photo']))) ?>"
                                    class="rounded d-block mb-3"
                                    style="width: 100px; height: 120px; object-fit: cover;">

                            <?php endif; ?>

                            <input type="file" name="photo"
                                class="form-control"
                                accept=".jpg,.jpeg,.png,.webp">

                            <small class="text-muted">
                                JPG, PNG or WEBP. Max 2 MB.
                            </small>
                        </div>

                    <?php endif; ?>

                    <button class="btn btn-warning w-100">
                        <i class="bi bi-check-lg"></i> Save
                    </button>

                    <?php if ($edit): ?>

                        <a href="<?= site_url('admin/' . $type) ?>"
                            class="btn btn-outline-secondary w-100 mt-2">
                            Cancel Edit
                        </a>

                    <?php endif; ?>

                </form>

            </div>
        </div>

    </div>

    <div class="col-xl-8">

        <div class="card">
            <div class="card-body">

                <h4 class="mb-3">
                    All <?= esc($title) ?>
                </h4>

                <div class="table-responsive">

                    <table class="table table-hover">

                        <thead>
                            <tr>

                                <?php if ($isProduct): ?>
                                    <th>Photo</th>
                                <?php endif; ?>

                                <th>Name</th>

                                <?php if ($isProduct): ?>
                                    <th>Price</th>
                                    <th>Stock</th>
                                <?php endif; ?>

                                <th>Actions</th>

                            </tr>
                        </thead>

                        <tbody>

                            <?php if (empty($rows)): ?>

                                <tr>
                                    <td colspan="<?= $isProduct ? 5 : 2 ?>"
                                        class="text-center text-muted py-4">
                                        No data available.
                                    </td>
                                </tr>

                            <?php endif; ?>

                            <?php foreach ($rows as $row): ?>

                                <tr>

                                    <?php if ($isProduct): ?>

                                        <td>

                                            <?php if (!empty($row['photo'])): ?>

                                                <img src="<?= base_url('uploads/products/' . rawurlencode(basename($row['photo']))) ?>"
                                                    class="rounded"
                                                    style="width: 55px; height: 65px; object-fit: cover;">

                                            <?php else: ?>

                                                <div class="rounded d-flex align-items-center justify-content-center"
                                                    style="width: 55px; height: 65px; background: #86C5FF;">

                                                    <i class="bi bi-bag fs-4"></i>

                                                </div>

                                            <?php endif; ?>

                                        </td>

                                    <?php endif; ?>

                                    <td>

                                        <div class="fw-bold">
                                            <?= esc($row['name']) ?>
                                        </div>

                                        <?php if ($isProduct): ?>

                                            <small class="text-muted">
                                                <?= esc($row['category_name']) ?>
                                                · <?= esc($row['size']) ?>
                                            </small>

                                        <?php endif; ?>

                                    </td>

                                    <?php if ($isProduct): ?>

                                        <td>
                                            Rp<?= number_format((int) $row['price'], 0, ',', '.') ?>
                                        </td>

                                        <td>

                                            <?php if ((int) $row['stock'] > 0): ?>

                                                <span class="badge text-bg-success">
                                                    <?= (int) $row['stock'] ?> in stock
                                                </span>

                                            <?php else: ?>

                                                <span class="badge text-bg-secondary">
                                                    Sold Out
                                                </span>

                                            <?php endif; ?>

                                        </td>

                                    <?php endif; ?>

                                    <td>

                                        <div class="d-flex gap-2">

                                            <a href="<?= site_url('admin/' . $type) . '?edit=' . (int) $row['id'] ?>"
                                                class="btn btn-sm btn-primary">
                                                <i class="bi bi-pencil"></i>
                                            </a>

                                            <form method="post"
                                                action="<?= site_url('admin/' . $type . '/delete/' . $row['id']) ?>"
                                                onsubmit="return confirm('Delete this item?')">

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

    </div>

</div>

<?= $this->endSection() ?>