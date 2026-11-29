<?= $this->extend('layouts/main') ?>

<?= $this->section('styles') ?>
<style>
    .explore-header {
        padding: 65px 0 35px;
    }

    .explore-header h1 {
        font-size: 38px;
        font-weight: 800;
        letter-spacing: -1.5px;
    }

    .explore-header p {
        color: var(--sapphire);
        font-size: 14px;
    }

    .report-card {
        background: white;
        border: 1px solid var(--stone);
        border-radius: 18px;
        padding: 16px;
        height: 100%;
        transition: transform 0.2s;
    }

    .report-card:hover {
        transform: translateY(-4px);
    }

    .report-image {
        background: #EBE7E1;
        height: 175px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 65px;
    }

    .report-card h5 {
        font-size: 16px;
        font-weight: 700;
        margin-top: 18px;
    }

    .report-card p {
        font-size: 12px;
        color: var(--sapphire);
    }

    .status {
        display: inline-block;
        padding: 7px 13px;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 700;
    }

    .lost {
        background: #FBE8DE;
        color: #9A553C;
    }

    .found {
        background: #E2F1EA;
        color: #287452;
    }

    .report-actions {
        margin-top: 20px;
        padding-top: 16px;
        border-top: 1px solid #EAE3DA;
    }

    .btn-edit-report {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;

        background: #112250;
        color: #FFFFFF;

        padding: 11px 18px;
        border: 1px solid #112250;
        border-radius: 11px;

        font-size: 12px;
        font-weight: 700;
        text-decoration: none;

        transition: all 0.2s ease;
    }

    .btn-edit-report:hover {
        background: #3C507D;
        border-color: #3C507D;
        color: #FFFFFF;
        transform: translateY(-2px);
        box-shadow: 0 5px 12px rgba(17, 34, 80, 0.15);
    }

    .btn-edit-report:focus-visible {
        outline: 3px solid #E0C58F;
        outline-offset: 3px;
    }


    /* DELETE BUTTON */
    .btn-delete-report {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;

        background: #FFFFFF;
        color: #A34C4C;

        padding: 11px 18px;
        border: 1px solid #E5BDBD;
        border-radius: 11px;

        font-family: inherit;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;

        transition: all 0.2s ease;
    }

    .btn-delete-report:hover {
        background: #A34C4C;
        border-color: #A34C4C;
        color: #FFFFFF;
        transform: translateY(-2px);
    }

    .btn-delete-report:focus-visible {
        outline: 3px solid #E0C58F;
        outline-offset: 3px;
    }


    .report-photo-area {
        width: 100%;
        height: 185px;
        overflow: hidden;
        border-radius: 14px;
        background: #EAE7E2;
        margin-bottom: 18px;
    }

    .report-photo {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
    }

    .report-card:hover .report-photo {
        transform: scale(1.04);
    }

    .report-photo-placeholder {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #EAE7E2;
        font-size: 48px;
    }


    /* REPORT DETAILS */
    .report-details {
        margin: 16px 0;
    }

    .report-date {
        display: flex;
        align-items: center;
        gap: 9px;
        color: #3C507D;
        font-size: 12px;
        margin-bottom: 15px;
    }

    .report-description-box {
        background: #F5F0E9;
        border-radius: 12px;
        padding: 14px;
    }

    .report-description-title {
        font-size: 12px;
        font-weight: 700;
        color: #112250;
        margin-bottom: 7px;
    }

    .report-description-text {
        font-size: 12px;
        line-height: 1.7;
        color: #3C507D;
        margin-bottom: 0;
        overflow-wrap: anywhere;
    }

    /* CLAIM ITEM BUTTON */
    .report-claim-actions {
        margin-top: 20px;
        padding-top: 16px;
        border-top: 1px solid #EAE3DA;
    }

    .btn-claim-report {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        background: #112250;
        color: #FFFFFF;
        padding: 12px 18px;
        border: 1px solid #112250;
        border-radius: 11px;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .btn-claim-report:hover {
        background: #3C507D;
        border-color: #3C507D;
        color: #FFFFFF;
        text-decoration: none;
        transform: translateY(-2px);
    }

    .btn-claim-report:focus-visible {
        outline: 3px solid #E0C58F;
        outline-offset: 3px;
    }


    /* CREATE REPORT BUTTON */
    .btn-create-report {
        display: inline-flex;
        align-items: center;
        gap: 12px;
        background: #112250;
        color: #FFFFFF;
        padding: 13px 22px;
        border-radius: 11px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .btn-create-report:hover {
        background: #3C507D;
        color: #FFFFFF;
        text-decoration: none;
        transform: translateY(-2px);
    }

    .btn-create-report:focus-visible {
        outline: 3px solid #E0C58F;
        outline-offset: 3px;
    }
</style>
<?= $this->endSection() ?>


<?= $this->section('content') ?>


<?php if (session()->getFlashdata('success')): ?>
    <div class="container mt-4">
        <div class="alert alert-success">
            <?= esc(session()->getFlashdata('success')) ?>
        </div>
    </div>
<?php endif; ?>


<div class="container">

    <!-- PAGE HEADER -->
    <section class="explore-header">
        <p class="fw-bold mb-2">DISCOVER / REPORTS</p>

        <h1>Explore Reports<span style="color:#E0C58F">.</span></h1>

        <p>
            Cari barang yang hilang atau ditemukan di sekitar kampus.
        </p>


        <?php if (
            session()->get('logged_in') === true
            && session()->get('user_role') === 'user'
        ): ?>
            <div class="mt-4 mb-4">
                <a href="<?= site_url('reports/create') ?>"
                    class="btn-create-report">
                    <span aria-hidden="true">＋</span>
                    Create New Report
                    <span aria-hidden="true">→</span>
                </a>
            </div>
        <?php endif; ?>

    </section>



    <?php if (session()->get('logged_in')): ?>
        <p class="fw-bold">
            Welcome back,
            <?= esc(session()->get('user_name')) ?>! 👋
        </p>
    <?php endif; ?>


    <!-- REPORTS -->
    <section class="pb-5">

        <?php if (empty($reports)): ?>

            <div class="report-card text-center py-5">
                <h5>Belum Ada Laporan</h5>
                <p>
                    Belum ada barang hilang atau ditemukan
                    yang dilaporkan di FindIt.
                </p>
            </div>

        <?php else: ?>

            <div class="row g-4">

                <?php foreach ($reports as $report): ?>

                    <div class="col-md-4">
                        <div class="report-card">
                            <?php
                            $photoName = basename((string) ($report['photo'] ?? ''));
                            $photoExists = $photoName !== ''
                                && is_file(FCPATH . 'uploads/reports/' . $photoName);
                            ?>

                            <div class="report-photo-area">

                                <?php if ($photoExists): ?>

                                    <img
                                        src="<?= esc(base_url('uploads/reports/' . rawurlencode($photoName))) ?>"
                                        alt="Foto <?= esc($report['title']) ?>"
                                        class="report-photo"
                                        loading="lazy">

                                <?php else: ?>

                                    <div class="report-photo-placeholder">
                                        <span aria-hidden="true">📦</span>
                                    </div>

                                <?php endif; ?>

                            </div>


                            <h5><?= esc($report['title']) ?></h5>

                            <p>
                                📍 <?= esc($report['location']) ?>
                            </p>

                            <p>
                                Kategori:
                                <?= esc($report['category']) ?>
                            </p>

                            <?php
                            $rawDate = $report['event_date'] ?? null;
                            $formattedDate = '-';

                            if ($rawDate instanceof \DateTimeInterface) {
                                $formattedDate = $rawDate->format('d/m/Y');
                            } elseif (!empty($rawDate)) {
                                $timestamp = strtotime((string) $rawDate);

                                if ($timestamp !== false) {
                                    $formattedDate = date('d/m/Y', $timestamp);
                                }
                            }
                            ?>

                            <div class="report-details">

                                <!-- DATE -->
                                <div class="report-date">
                                    <span aria-hidden="true">📅</span>
                                    <span><?= esc($formattedDate) ?></span>
                                </div>

                                <!-- DESCRIPTION -->
                                <div class="report-description-box">
                                    <p class="report-description-title">
                                        Description
                                    </p>

                                    <p class="report-description-text">
                                        <?= nl2br(esc($report['description'] ?? 'Belum ada deskripsi.')) ?>
                                    </p>
                                </div>

                            </div>

                            <span class="status <?= $report['type'] === 'lost' ? 'lost' : 'found' ?>">
                                <?= $report['type'] === 'lost' ? 'Lost' : 'Found' ?>
                            </span>

                            <!-- EDIT & DELETE: KHUSUS PEMILIK LAPORAN -->
                            <?php if (
                                session()->get('logged_in') === true
                                && session()->get('user_role') === 'user'
                                && (int) $report['user_id'] === (int) session()->get('user_id')
                            ): ?>

                                <div class="report-actions d-flex flex-wrap gap-2">

                                    <!-- EDIT -->
                                    <a href="<?= site_url('reports/' . $report['id'] . '/edit') ?>"
                                        class="btn-edit-report">
                                        <span aria-hidden="true">✎</span>
                                        Edit Report
                                        <span aria-hidden="true">→</span>
                                    </a>

                                    <!-- DELETE -->
                                    <form
                                        action="<?= site_url('reports/' . $report['id'] . '/delete') ?>"
                                        method="post"
                                        class="m-0"
                                        onsubmit="return confirm('Yakin ingin menghapus laporan ini secara permanen?');">
                                        <?= csrf_field() ?>

                                        <button type="submit" class="btn-delete-report">
                                            <span aria-hidden="true">✕</span>
                                            Delete
                                        </button>
                                    </form>

                                </div>

                            <?php endif; ?>


                            <!-- CLAIM: KHUSUS PENGGUNA LAIN -->
                            <?php if (
                                session()->get('logged_in') === true
                                && session()->get('user_role') === 'user'
                                && $report['type'] === 'found'
                                && $report['status'] === 'open'
                                && (int) $report['user_id'] !== (int) session()->get('user_id')
                            ): ?>

                                <div class="report-claim-actions">

                                    <a href="<?= site_url('reports/' . $report['id'] . '/claim') ?>"
                                        class="btn-claim-report">

                                        <span aria-hidden="true">✓</span>
                                        Claim This Item
                                        <span aria-hidden="true">→</span>

                                    </a>

                                </div>

                            <?php endif; ?>

                        </div>
                    </div>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

    </section>


</div>

<?= $this->endSection() ?>