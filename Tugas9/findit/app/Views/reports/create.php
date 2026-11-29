<?= $this->extend('layouts/main') ?>

<?= $this->section('styles') ?>
<style>
    .form-header {
        padding: 55px 0 25px;
    }

    .form-header h1 {
        font-weight: 800;
        letter-spacing: -1.5px;
        color: #112250;
    }

    .report-form {
        background: #FFFFFF;
        border: 1px solid #D9CBC2;
        border-radius: 18px;
        padding: 35px;
        margin-bottom: 70px;
    }

    .form-label {
        font-weight: 700;
        color: #112250;
        font-size: 13px;
    }

    .form-control,
    .form-select {
        border: 1px solid #D9CBC2;
        border-radius: 10px;
        padding: 12px;
        font-size: 13px;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #3C507D;
        box-shadow: 0 0 0 3px rgba(60,80,125,.12);
    }

    .btn-save {
        background: #112250;
        color: white;
        padding: 12px 28px;
        border: none;
        border-radius: 10px;
        font-weight: 700;
    }

    .btn-save:disabled {
        opacity: .5;
        cursor: not-allowed;
    }

    @media(max-width: 576px) {
        .report-form {
            padding: 22px;
        }
    }


    .photo-upload-box {
        background: #F5F0E9;
        border: 2px dashed #D9CBC2;
        border-radius: 16px;
        padding: 30px;
        text-align: center;
        transition: border-color 0.2s ease;
    }

    .photo-upload-box:hover {
        border-color: #3C507D;
    }

    .photo-upload-box .form-control {
        background: #FFFFFF;
        max-width: 420px;
        margin: 0 auto;
    }

</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="container" style="max-width:850px;">

    <div class="form-header">
        <p class="small fw-bold" style="color:#3C507D">
            FINDIT / NEW REPORT
        </p>

        <h1>Report an Item<span style="color:#E0C58F">.</span></h1>

        <p style="color:#3C507D">
            Ceritakan barang yang hilang atau ditemukan
            agar dapat membantu komunitas kampus.
        </p>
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


    
    <form action="<?= site_url('reports/store') ?>"
        method="post"
        enctype="multipart/form-data"
        class="report-form">


        <?= csrf_field() ?>

        <div class="mb-4">
            <label class="form-label">Report Type</label>
            <select name="type" class="form-select" required>
                <option value="">Select report type</option>
                <option value="lost">Lost Item</option>
                <option value="found">Found Item</option>
            </select>
        </div>

        <div class="mb-4">
            <label class="form-label">Item Name</label>
            <input type="text" name="title" class="form-control"
                   placeholder="e.g. Black Wallet" maxlength="150" required>
        </div>

        <div class="mb-4">
            <label class="form-label">Category</label>
            <select name="category" class="form-select" required>
                <option value="">Select category</option>
                <option value="Elektronik">Elektronik</option>
                <option value="Aksesoris">Aksesoris</option>
                <option value="Dokumen">Dokumen</option>
                <option value="Kunci">Kunci</option>
                <option value="Tas">Tas</option>
                <option value="Lainnya">Lainnya</option>
            </select>
        </div>

        <div class="mb-4">
            <label class="form-label">Location</label>
            <input type="text" name="location" class="form-control"
                   placeholder="e.g. Campus Library" maxlength="200" required>
        </div>

        <div class="mb-4">
            <label class="form-label">Date of Incident</label>
            <input type="date" name="event_date"
                   class="form-control" required>
        </div>

        <div class="mb-4">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control"
                      rows="5"
                      placeholder="Describe the item, its characteristics, and other details..."
                      required></textarea>
        </div>


        <!-- PHOTO UPLOAD -->
        <div class="mb-4">
            <label for="photo" class="form-label">
                Item Photo
            </label>

            <div class="photo-upload-box">
                <div class="mb-3" style="font-size:30px;">
                    📷
                </div>

                <p class="fw-bold mb-1" style="color:#112250;">
                    Upload Item Photo
                </p>

                <p class="small mb-3" style="color:#3C507D;">
                    Tambahkan foto untuk membantu
                    pengguna mengenali barang.
                </p>

                <input
                    type="file"
                    id="photo"
                    name="photo"
                    class="form-control"
                    accept=".jpg,.jpeg,.png,.webp"
                >

                <p class="small mt-3 mb-0" style="color:#3C507D;">
                    JPG, PNG, atau WEBP • Maksimal 2 MB
                </p>
            </div>
        </div>


        <div class="d-flex justify-content-between align-items-center gap-3">
            <a href="<?= site_url('explore') ?>"
               class="text-decoration-none"
               style="color:#3C507D">
                Back to Explore
            </a>

            <button type="submit" class="btn-save">
                Submit Report
            </button>
        </div>

    </form>

</div>

<?= $this->endSection() ?>
