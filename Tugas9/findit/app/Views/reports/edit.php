
<?= $this->extend('layouts/main') ?>

<?php
/** @var array<string, mixed> $report */
?>


<?= $this->section('styles') ?>
<style>
    .edit-photo-box {
        padding: 24px;
        background: #F5F0E9;
        border: 2px dashed #D9CBC2;
        border-radius: 16px;
        text-align: center;
    }

    .edit-current-photo {
        display: block;
        width: 100%;
        max-width: 300px;
        height: 200px;
        margin: 0 auto;
        border-radius: 12px;
        object-fit: cover;
    }

    .edit-photo-placeholder {
        padding: 35px;
        color: #3C507D;
        font-size: 36px;
    }

    .edit-photo-box .form-control {
        max-width: 420px;
        margin: 0 auto;
    }
</style>
<?= $this->endSection() ?>


<?= $this->section('content') ?>


<div class="container py-5" style="max-width:850px;">

    <div class="mb-4">
        <p class="small fw-bold" style="color:#3C507D">
            FINDIT / MANAGE REPORT
        </p>

        <h1 class="fw-bold" style="color:#112250">
            Edit Report<span style="color:#E0C58F">.</span>
        </h1>

        <p style="color:#3C507D">
            Perbarui informasi laporan barang milikmu.
        </p>
    </div>

    <div class="bg-white p-4 rounded-4 border mb-5">

        
        <form action="<?= site_url('reports/' . $report['id'] . '/update') ?>"
            method="post"
            enctype="multipart/form-data">

            <?= csrf_field() ?>

            <div class="mb-3">
                <label class="form-label fw-bold">Report Type</label>
                <select name="type" class="form-select" required>
                    <option value="lost"
                        <?= $report['type'] === 'lost' ? 'selected' : '' ?>>
                        Lost Item
                    </option>
                    <option value="found"
                        <?= $report['type'] === 'found' ? 'selected' : '' ?>>
                        Found Item
                    </option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Item Name</label>
                <input type="text"
                       name="title"
                       class="form-control"
                       maxlength="150"
                       value="<?= esc($report['title']) ?>"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Category</label>
                <select name="category" class="form-select" required>
                    <?php foreach ([
                        'Elektronik', 'Aksesoris', 'Dokumen',
                        'Kunci', 'Tas', 'Lainnya'
                    ] as $category): ?>
                        <option value="<?= esc($category) ?>"
                            <?= $report['category'] === $category ? 'selected' : '' ?>>
                            <?= esc($category) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Location</label>
                <input type="text"
                       name="location"
                       class="form-control"
                       maxlength="200"
                       value="<?= esc($report['location']) ?>"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Date of Incident</label>
                <input type="date"
                       name="event_date"
                       class="form-control"
                       value="<?= esc(
                           $report['event_date'] instanceof \DateTimeInterface
                           ? $report['event_date']->format('Y-m-d')
                           : substr((string) $report['event_date'], 0, 10)
                       ) ?>"
                       required>
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold">Description</label>
                <textarea name="description"
                          class="form-control"
                          rows="5"
                          required><?= esc($report['description']) ?></textarea>
            </div>

            <!-- CURRENT PHOTO & REPLACEMENT -->
            <div class="mb-4">
                <label class="form-label fw-bold">Item Photo</label>

                <?php
                    $currentPhoto = basename((string) ($report['photo'] ?? ''));
                    $hasPhoto = $currentPhoto !== ''
                        && is_file(FCPATH . 'uploads/reports/' . $currentPhoto);
                ?>

                <div class="edit-photo-box">

                    <?php if ($hasPhoto): ?>
                        <img
                            src="<?= esc(base_url('uploads/reports/' . rawurlencode($currentPhoto))) ?>"
                            alt="Current item photo"
                            class="edit-current-photo"
                        >

                        <p class="small mt-2 mb-3" style="color:#3C507D;">
                            Current Photo
                        </p>
                    <?php else: ?>
                        <div class="edit-photo-placeholder">
                            📷
                            <p class="small mb-0">No photo uploaded yet</p>
                        </div>
                    <?php endif; ?>

                    <label for="photo" class="form-label fw-bold mt-2">
                        Change Photo
                    </label>

                    <input
                        type="file"
                        name="photo"
                        id="photo"
                        class="form-control"
                        accept=".jpg,.jpeg,.png,.webp"
                    >

                    <p class="small mt-2 mb-0" style="color:#3C507D;">
                        JPG, PNG, WEBP • Max 2 MB
                        <br>
                        Leave empty to keep the current photo.
                    </p>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center">
                <a href="<?= site_url('explore') ?>"
                   style="color:#3C507D">
                    Back to Explore
                </a>
     
                <button type="submit"
                        class="btn text-white"
                        style="background:#112250;
                            border-radius:10px;
                            padding:12px 24px;
                            font-weight:700;">
                    Save Changes
                </button>

            </div>

            <?php if (session()->getFlashdata('errors')): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach (session()->getFlashdata('errors') as $error): ?>
                            <li><?= esc($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

        </form>

    </div>
</div>

<?= $this->endSection() ?>
