
<?= $this->extend('layouts/admin') ?>

<?php
/** @var array<string, int> $stats */
/** @var array<int, array<string, mixed>> $recentReports */
?>

<?= $this->section('styles') ?>

<style>
    .dashboard-subtitle {
        color: #3C507D;
        font-size: 13px;
    }

    /* STATISTICS */
    .dashboard-stat {
        border: 1px solid #E8E1D8;
        border-left: 4px solid #3C507D;
        border-radius: 12px;
        background: #FFFFFF;
        padding: 22px;
        height: 100%;
        transition: all 0.2s ease;
    }

    .dashboard-stat:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(17, 34, 80, 0.07);
    }

    .dashboard-stat.gold {
        border-left-color: #E0C58F;
    }

    .dashboard-stat.navy {
        border-left-color: #112250;
    }

    .dashboard-stat.stone {
        border-left-color: #D9CBC2;
    }

    .dashboard-stat .stat-icon {
        font-size: 26px;
        color: #B1BACD;
    }

    .dashboard-stat .stat-number {
        font-size: 28px;
        font-weight: 800;
        color: #112250;
    }

    .stat-label {
        font-size: 12px;
        font-weight: 700;
        color: #3C507D;
    }

    /* LIVE DATA BADGE */
    .live-data-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #E2F1EA;
        color: #287452;
        font-size: 11px;
        font-weight: 700;
        padding: 9px 14px;
        border-radius: 20px;
    }

    .live-data-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #287452;
    }

    /* RECENT REPORTS */
    .recent-reports-card {
        border: 1px solid #E8E1D8;
        border-radius: 14px;
        overflow: hidden;
        background: #FFFFFF;
    }

    .recent-reports-card .card-header {
        background: #FFFFFF;
        border-bottom: 1px solid #E8E1D8;
        padding: 20px 24px;
    }

    .dashboard-card-title {
        font-weight: 700;
        font-size: 15px;
        color: #112250;
    }

    .report-table {
        margin-bottom: 0;
    }

    .report-table th {
        background: #F8F6F2;
        color: #3C507D;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        border-bottom: none;
        letter-spacing: 0.4px;
    }

    .report-table td {
        vertical-align: middle;
        font-size: 12px;
        color: #112250;
    }

    .report-table td,
    .report-table th {
        padding: 16px;
    }

    .report-table tbody tr {
        transition: background 0.2s ease;
    }

    .report-table tbody tr:hover {
        background: #FAF8F5;
    }

    .report-table tbody tr:last-child td {
        border-bottom: none;
    }

    .report-item-name {
        font-weight: 700;
        color: #112250;
    }

    .report-location {
        color: #3C507D;
    }

    /* BADGES */
    .badge-lost {
        display: inline-block;
        background: #FBE8DE;
        color: #9A553C;
        padding: 7px 12px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 700;
    }

    .badge-found {
        display: inline-block;
        background: #E2F1EA;
        color: #287452;
        padding: 7px 12px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 700;
    }

    .badge-pending {
        display: inline-block;
        background: #FFF0C7;
        color: #8C6A20;
        padding: 7px 12px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 700;
    }

    .badge-neutral {
        display: inline-block;
        background: #ECEEF3;
        color: #3C507D;
        padding: 7px 12px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 700;
    }

    /* EMPTY STATE */
    .empty-reports {
        text-align: center;
        padding: 55px 20px;
    }

    .empty-reports i {
        font-size: 35px;
        color: #B1BACD;
        margin-bottom: 15px;
    }

    .empty-reports h6 {
        color: #112250;
        font-weight: 700;
    }

    .empty-reports p {
        color: #3C507D;
        font-size: 12px;
    }

    /* FOOTNOTE */
    .dashboard-footnote {
        color: #8A94A8;
        font-size: 11px;
    }
</style>
<?= $this->endSection() ?>


<?= $this->section('content') ?>

<!-- HEADER -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">

    <div>
        <h1 class="page-heading mb-1">
            Dashboard Overview
        </h1>

        <p class="dashboard-subtitle mb-0">
            Monitor lost &amp; found activity across campus.
        </p>
    </div>

    <span class="live-data-badge mt-3 mt-sm-0">
        <span class="live-data-dot"></span>
        Live Database
    </span>

</div>


<!-- STATISTICS -->
<div class="row mb-4">

    <!-- TOTAL REPORTS -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="dashboard-stat">

            <div class="d-flex justify-content-between align-items-center">

                <div>
                    <div class="stat-label mb-2">
                        Total Reports
                    </div>

                    <div class="stat-number"> 
                        <?= number_format((int) ($stats['totalReports'] ?? 0)) ?>
                    </div>
                </div>

                <i class="fas fa-clipboard-list stat-icon"></i>

            </div>

        </div>
    </div>


    <!-- LOST ITEMS -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="dashboard-stat gold">

            <div class="d-flex justify-content-between align-items-center">

                <div>
                    <div class="stat-label mb-2">
                        Lost Items
                    </div>

                    <div class="stat-number">
                        <?= number_format((int) ($stats['lostItems'] ?? 0)) ?>
                    </div>
                </div>

                <i class="fas fa-search stat-icon"></i>

            </div>

        </div>
    </div>


    <!-- FOUND ITEMS -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="dashboard-stat navy">

            <div class="d-flex justify-content-between align-items-center">

                <div>
                    <div class="stat-label mb-2">
                        Found Items
                    </div>

                    <div class="stat-number">
                        <?= number_format((int) ($stats['foundItems'] ?? 0) ) ?>
                    </div>
                </div>

                <i class="fas fa-box-open stat-icon"></i>

            </div>

        </div>
    </div>


    <!-- PENDING CLAIMS -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="dashboard-stat stone">

            <div class="d-flex justify-content-between align-items-center">

                <div>
                    <div class="stat-label mb-2">
                        Pending Claims
                    </div>

                    <div class="stat-number">
                        <?= number_format((int) ($stats['pendingClaims'] ?? 0)  ) ?>
                    </div>
                </div>

                <i class="fas fa-clock stat-icon"></i>

            </div>

        </div>
    </div>

</div>


<!-- RECENT REPORTS -->
<div class="card recent-reports-card mb-4">

    <div class="card-header d-flex justify-content-between align-items-center">

        <h6 class="dashboard-card-title mb-0">
            Recent Reports
        </h6>

        <span class="text-muted small">
            Latest activity
        </span>

    </div>


    <div class="card-body p-0">

        <div class="table-responsive">

            <table class="table report-table mb-0">

                <thead>
                    <tr>
                        <th>Item Name</th>
                        <th>Location</th>
                        <th>Type</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (! empty($recentReports)): ?>

                        <?php foreach ($recentReports as $report): ?>

                            <?php
                                $type = strtolower(
                                    (string) ($report['type'] ?? '')
                                );

                                $status = strtolower(
                                    (string) ($report['status'] ?? '')
                                );
                            ?>

                            <tr>

                                <!-- ITEM NAME -->
                                <td>
                                    <span class="report-item-name">
                                        <?= esc($report['title']) ?>
                                    </span>
                                </td>


                                <!-- LOCATION -->
                                <td>
                                    <span class="report-location">
                                        <i class="fas fa-map-marker-alt mr-1"></i>
                                        <?= esc($report['location']) ?>
                                    </span>
                                </td>


                                <!-- TYPE -->
                                <td>

                                    <?php if ($type === 'lost'): ?>

                                        <span class="badge-lost">
                                            Lost
                                        </span>

                                    <?php elseif ($type === 'found'): ?>

                                        <span class="badge-found">
                                            Found
                                        </span>

                                    <?php else: ?>

                                        <span class="badge-neutral">
                                            <?= esc(ucfirst($type)) ?>
                                        </span>

                                    <?php endif; ?>

                                </td>


                                <!-- STATUS -->
                                <td>

                                    <?php if ($status === 'open'): ?>

                                        <span class="badge-pending">
                                            Open
                                        </span>

                                    <?php elseif ($status === 'resolved'): ?>

                                        <span class="badge-found">
                                            Resolved
                                        </span>

                                    <?php else: ?>

                                        <span class="badge-neutral">
                                            <?= esc(ucfirst($status)) ?>
                                        </span>

                                    <?php endif; ?>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <!-- EMPTY STATE -->
                        <tr>
                            <td colspan="4">

                                <div class="empty-reports">

                                    <i class="fas fa-inbox"></i>

                                    <h6>
                                        No Reports Yet
                                    </h6>

                                    <p class="mb-0">
                                        Belum ada laporan barang
                                        yang masuk ke sistem FindIt.
                                    </p>

                                </div>

                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>


<!-- FOOTNOTE -->
<p class="dashboard-footnote mt-3">
    <i class="fas fa-database mr-1"></i>
    Dashboard data is retrieved from FindItDB whenever this page is loaded.
</p>

<?= $this->endSection() ?>
