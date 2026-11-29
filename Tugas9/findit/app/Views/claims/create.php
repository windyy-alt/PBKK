
<?= $this->extend('layouts/main') ?>

<?php
/** @var array<string, mixed> $report */
?>

<?= $this->section('styles') ?>
<style>
    .claim-page {
        max-width: 760px;
        margin: 0 auto;
        padding: 65px 20px;
    }

    .claim-eyebrow {
        color: #3C507D;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 1.3px;
    }

    .claim-title {
        color: #112250;
        font-size: 32px;
        font-weight: 800;
    }

    .claim-title span {
        color: #E0C58F;
    }

    .claim-subtitle {
        color: #3C507D;
        font-size: 13px;
        line-height: 1.8;
    }

    .claim-card {
        background: #FFFFFF;
        border: 1px solid #E8E1D8;
        border-radius: 18px;
        padding: 30px;
        margin-top: 28px;
    }

    .claim-item {
        background: #F5F0E9;
        border-radius: 13px;
        padding: 18px;
        margin-bottom: 26px;
    }

    .claim-item h5 {
        color: #112250;
        font-weight: 800;
        margin-bottom: 7px;
    }

    .claim-item p {
        color: #3C507D;
        font-size: 12px;
        margin-bottom: 0;
    }

    .claim-label {
        color: #112250;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .claim-textarea {
        border: 1px solid #D9CBC2;
        border-radius: 11px;
        padding: 15px;
        min-height: 165px;
        font-size: 13px;
        resize: vertical;
    }

    .claim-textarea:focus {
        border-color: #3C507D;
        box-shadow: 0 0 0 3px rgba(60, 80, 125, 0.1);
    }

    .claim-note {
        color: #8490A4;
        font-size: 11px;
        line-height: 1.7;
    }

    .btn-submit-claim {
        background: #112250;
        color: #FFFFFF;
        border: none;
        border-radius: 10px;
        padding: 13px 22px;
        font-weight: 700;
        font-size: 12px;
        transition: 0.2s ease;
    }

    .btn-submit-claim:hover {
        background: #3C507D;
        color: #FFFFFF;
    }

    .claim-back {
        color: #3C507D;
        font-weight: 600;
        font-size: 12px;
        text-decoration: none;
    }

    .claim-back:hover {
        color: #112250;
    }
</style>
<?= $this->endSection() ?>


<?= $this->section('content') ?>

<div class="claim-page">

    <!-- HEADER -->
    <div>
        <p class="claim-eyebrow mb-2">
            FINDIT / ITEM CLAIM
        </p>

        <h1 class="claim-title">
            Claim an Item<span>.</span>
        </h1>

        <p class="claim-subtitle">
            Think this item belongs to you?
            Submit a claim with details that help
            verify your ownership.
        </p>
    </div>


    <!-- CLAIM FORM -->
    <div class="claim-card">

        <!-- ITEM INFORMATION -->
        <div class="claim-item">

            <h5>
                <?= esc($report['title']) ?>
            </h5>

            <p>
                <i class="fas fa-map-marker-alt mr-1"></i>
                <?= esc($report['location']) ?>
            </p>

        </div>


        <!-- VALIDATION ERRORS -->
        <?php if (session()->getFlashdata('errors')): ?>

            <div class="alert alert-danger">

                <?php foreach (
                    session()->getFlashdata('errors') as $error
                ): ?>

                    <div><?= esc($error) ?></div>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>


        <!-- FORM -->
        <form
            action="<?= site_url('reports/' . $report['id'] . '/claim') ?>"
            method="post"
        >

            <?= csrf_field() ?>

            <div class="mb-4">

                <label for="message" class="claim-label">
                    Ownership Details
                </label>

                <textarea
                    name="message"
                    id="message"
                    class="form-control claim-textarea"
                    placeholder="Describe the item's unique characteristics, where you last had it, or other details that can help verify your ownership."
                    minlength="15"
                    maxlength="1000"
                    required
                ></textarea>

                <p class="claim-note mt-2 mb-0">
                    Provide specific information to help
                    the Admin review your claim.
                    Minimum 15 characters, maximum 1000 characters.
                    Do not include passwords or sensitive personal data.
                </p>

            </div>


            <div class="d-flex justify-content-between align-items-center flex-wrap"
                 style="gap:12px;">

                <a href="<?= site_url('explore') ?>"
                   class="claim-back">
                    ← Back to Explore
                </a>

                <button
                    type="submit"
                    class="btn-submit-claim"
                >
                    <i class="fas fa-paper-plane mr-2"></i>
                    Submit Claim
                </button>

            </div>

        </form>

    </div>

</div>

<?= $this->endSection() ?>
