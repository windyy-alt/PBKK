<?= $this->extend('layouts/admin') ?>

<?php
/** @var array<int, array<string, mixed>> $reports */
?>

<?= $this->section('styles') ?>
<style>
    .manage-subtitle {
        color: #3C507D;
        font-size: 13px;
    }

    .manage-card {
        background: #FFFFFF;
        border: 1px solid #E8E1D8;
        border-radius: 14px;
        overflow: hidden;
    }

    .manage-card-header {
        padding: 22px 24px;
        border-bottom: 1px solid #E8E1D8;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }

    .manage-card-title {
        color: #112250;
        font-size: 15px;
        font-weight: 700;
        margin: 0;
    }

    .manage-count {
        background: #F5F0E9;
        color: #3C507D;
        padding: 7px 13px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
    }

    .manage-table {
        margin-bottom: 0;
    }

    .manage-table th {
        background: #F8F6F2;
        color: #3C507D;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        padding: 16px;
        border-bottom: none;
        white-space: nowrap;
    }

    .manage-table td {
        padding: 16px;
        vertical-align: middle;
        color: #112250;
        font-size: 12px;
    }

    .manage-table tbody tr:hover {
        background: #FAF8F5;
    }

    .item-name {
        font-weight: 700;
        color: #112250;
        margin-bottom: 4px;
    }

    .item-category {
        font-size: 11px;
        color: #8490A4;
    }

    .reporter-name {
        font-weight: 600;
        color: #3C507D;
    }

    .badge-lost {
        display: inline-block;
        background: #FBE8DE;
        color: #9A553C;
        padding: 7px 12px;
        border-radius: 7px;
        font-size: 11px;
        font-weight: 700;
    }

    .badge-found {
        display: inline-block;
        background: #E2F1EA;
        color: #287452;
        padding: 7px 12px;
        border-radius: 7px;
        font-size: 11px;
        font-weight: 700;
    }

    .badge-open {
        display: inline-block;
        background: #FFF0C7;
        color: #8C6A20;
        padding: 7px 12px;
        border-radius: 7px;
        font-size: 11px;
        font-weight: 700;
    }

    .badge-resolved {
        display: inline-block;
        background: #E2F1EA;
        color: #287452;
        padding: 7px 12px;
        border-radius: 7px;
        font-size: 11px;
        font-weight: 700;
    }

    .empty-reports {
        padding: 65px 20px;
        text-align: center;
        color: #3C507D;
    }

    .empty-reports i {
        font-size: 34px;
        color: #B1BACD;
        margin-bottom: 15px;
    }

    .empty-reports h6 {
        color: #112250;
        font-weight: 700;
    }


    /* STATUS ACTION BUTTONS */
    .btn-status {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        border-radius: 8px;
        padding: 9px 13px;
        font-family: inherit;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
        white-space: nowrap;
        transition: all 0.2s ease;
    }

    .btn-resolve {
        background: #112250;
        border: 1px solid #112250;
        color: #FFFFFF;
    }

    .btn-resolve:hover {
        background: #3C507D;
        border-color: #3C507D;
        color: #FFFFFF;
    }

    .btn-reopen {
        background: #FFFFFF;
        border: 1px solid #D9CBC2;
        color: #3C507D;
    }

    .btn-reopen:hover {
        background: #F5F0E9;
        border-color: #3C507D;
    }

    .btn-status:focus-visible {
        outline: 3px solid #E0C58F;
        outline-offset: 3px;
    }

</style>
<?= $this->endSection() ?>


<?= $this->section('content') ?>

<!-- HEADER -->
<div class="mb-4">
    <h1 class="page-heading mb-1">
        Manage Reports
    </h1>

    <p class="manage-subtitle mb-0">
        View and monitor all lost &amp; found reports
        submitted by campus users.
    </p>
</div>


<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success">
        <?= esc(session()->getFlashdata('success')) ?>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger">
        <?= esc(session()->getFlashdata('error')) ?>
    </div>
<?php endif; ?>


<!-- REPORTS TABLE -->
<div class="manage-card mb-4">

    <div class="manage-card-header">

        <h6 class="manage-card-title">
            <i class="fas fa-clipboard-list mr-2"></i>
            All Reports
        </h6>

        <span class="manage-count">
            <?= number_format(count($reports)) ?> Reports
        </span>

    </div>


    <div class="table-responsive">
        <table class="table manage-table">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Item Information</th>
                    <th>Reported By</th>
                    <th>Location</th>
                    <th>Event Date</th>
                    <th>Type</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>

                <?php if (! empty($reports)): ?>

                    <?php foreach ($reports as $report): ?>

                        <?php
                            $type = strtolower(
                                (string) $report['type']
                            );

                            $status = strtolower(
                                (string) $report['status']
                            );

                            $eventDate = $report['event_date'];

                            if ($eventDate instanceof \DateTimeInterface) {
                                $formattedDate = $eventDate->format('d M Y');
                            } else {
                                $timestamp = strtotime((string) $eventDate);

                                $formattedDate = $timestamp !== false
                                    ? date('d M Y', $timestamp)
                                    : '-';
                            }
                        ?>

                        <tr>

                            <!-- ID -->
                            <td>
                                #<?= (int) $report['id'] ?>
                            </td>


                            <!-- ITEM -->
                            <td>
                                <div class="item-name">
                                    <?= esc($report['title']) ?>
                                </div>

                                <div class="item-category">
                                    <?= esc($report['category']) ?>
                                </div>
                            </td>


                            <!-- REPORTER -->
                            <td>
                                <span class="reporter-name">
                                    <?= esc($report['reporter'] ?? 'Unknown') ?>
                                </span>
                            </td>


                            <!-- LOCATION -->
                            <td>
                                <i class="fas fa-map-marker-alt mr-1"
                                   style="color:#AAB3C5;"></i>

                                <?= esc($report['location']) ?>
                            </td>


                            <!-- EVENT DATE -->
                            <td>
                                <?= esc($formattedDate) ?>
                            </td>


                            <!-- TYPE -->
                            <td>
                                <?php if ($type === 'lost'): ?>

                                    <span class="badge-lost">
                                        Lost
                                    </span>

                                <?php else: ?>

                                    <span class="badge-found">
                                        Found
                                    </span>

                                <?php endif; ?>
                            </td>


                            <!-- STATUS -->
                            <td>
                                <?php if ($status === 'open'): ?>

                                    <span class="badge-open">
                                        Open
                                    </span>

                                <?php elseif ($status === 'resolved'): ?>

                                    <span class="badge-resolved">
                                        Resolved
                                    </span>

                                <?php else: ?>

                                    <?= esc(ucfirst($status)) ?>

                                <?php endif; ?>
                            </td>

                            <!-- ACTION -->
                            <td>
                                <form
                                    action="<?= site_url('admin/reports/' . $report['id'] . '/status') ?>"
                                    method="post"
                                    class="m-0"
                                    onsubmit="return confirm('Yakin ingin mengubah status laporan ini?');"
                                >
                                    <?= csrf_field() ?>

                                    <?php if ($status === 'open'): ?>

                                        <input
                                            type="hidden"
                                            name="status"
                                            value="resolved"
                                        >

                                        <button
                                            type="submit"
                                            class="btn-status btn-resolve"
                                        >
                                            <i class="fas fa-check-circle mr-1"></i>
                                            Mark Resolved
                                        </button>

                                    <?php else: ?>

                                        <input
                                            type="hidden"
                                            name="status"
                                            value="open"
                                        >

                                        <button
                                            type="submit"
                                            class="btn-status btn-reopen"
                                        >
                                            <i class="fas fa-redo-alt mr-1"></i>
                                            Reopen
                                        </button>

                                    <?php endif; ?>

                                </form>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="8">

                            <div class="empty-reports">

                                <i class="fas fa-inbox"></i>

                                <h6>No Reports Yet</h6>

                                <p class="mb-0">
                                    Belum ada laporan yang masuk.
                                </p>

                            </div>

                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>
    </div>

</div>

<?= $this->endSection() ?>
