
<?= $this->extend('layouts/admin') ?>

<?php
/** @var array<int, array<string, mixed>> $claims */
?>

<?= $this->section('styles') ?>
<style>
    .claims-subtitle {
        color: #3C507D;
        font-size: 13px;
    }

    .claims-card {
        background: #FFFFFF;
        border: 1px solid #E8E1D8;
        border-radius: 14px;
        overflow: hidden;
    }

    .claims-card-header {
        padding: 22px 24px;
        border-bottom: 1px solid #E8E1D8;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .claims-card-title {
        color: #112250;
        font-size: 15px;
        font-weight: 700;
        margin: 0;
    }

    .claims-count {
        background: #F5F0E9;
        color: #3C507D;
        padding: 7px 14px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
    }

    .claims-table {
        margin-bottom: 0;
    }

    .claims-table th {
        background: #F8F6F2;
        color: #3C507D;
        font-size: 11px;
        text-transform: uppercase;
        padding: 16px;
        border-bottom: none;
        white-space: nowrap;
    }

    .claims-table td {
        color: #112250;
        font-size: 12px;
        padding: 16px;
        vertical-align: middle;
    }

    .claims-table tbody tr:hover {
        background: #FAF8F5;
    }

    .claim-item-title {
        color: #112250;
        font-weight: 700;
    }

    .claim-secondary {
        color: #8490A4;
        font-size: 11px;
        margin-top: 5px;
    }

    .claim-message {
        max-width: 340px;
        min-width: 200px;
        color: #3C507D;
        line-height: 1.7;
        overflow-wrap: anywhere;
        white-space: normal;
    }

    .claim-badge {
        display: inline-block;
        padding: 7px 12px;
        border-radius: 7px;
        font-size: 11px;
        font-weight: 700;
    }

    .claim-badge.pending {
        background: #FFF0C7;
        color: #8C6A20;
    }

    .claim-badge.approved {
        background: #E2F1EA;
        color: #287452;
    }

    .claim-badge.rejected {
        background: #FBE8DE;
        color: #A34C4C;
    }

    .review-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .review-actions form {
        margin: 0;
    }

    .btn-review {
        border-radius: 8px;
        padding: 9px 13px;
        font-family: inherit;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
        white-space: nowrap;
        transition: 0.2s ease;
    }

    .btn-approve {
        background: #112250;
        border: 1px solid #112250;
        color: #FFFFFF;
    }

    .btn-approve:hover {
        background: #3C507D;
        color: #FFFFFF;
    }

    .btn-reject {
        background: #FFFFFF;
        border: 1px solid #E5BDBD;
        color: #A34C4C;
    }

    .btn-reject:hover {
        background: #A34C4C;
        color: #FFFFFF;
    }

    .btn-review:focus-visible {
        outline: 3px solid #E0C58F;
        outline-offset: 3px;
    }

    .claims-empty {
        padding: 65px 20px;
        text-align: center;
        color: #3C507D;
    }

    .claims-empty i {
        font-size: 34px;
        color: #B1BACD;
        margin-bottom: 15px;
    }
</style>
<?= $this->endSection() ?>


<?= $this->section('content') ?>

<!-- HEADER -->
<div class="mb-4">
    <h1 class="page-heading mb-1">
        Manage Claims
    </h1>

    <p class="claims-subtitle mb-0">
        Review and verify item ownership requests
        submitted by campus users.
    </p>
</div>


<!-- NOTIFICATIONS -->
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


<!-- CLAIMS TABLE -->
<div class="claims-card mb-4">

    <div class="claims-card-header">

        <h6 class="claims-card-title">
            <i class="fas fa-check-circle mr-2"></i>
            All Claims
        </h6>

        <span class="claims-count">
            <?= number_format(count($claims)) ?> Claims
        </span>

    </div>

    <div class="table-responsive">
        <table class="table claims-table">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Item</th>
                    <th>Claimed By</th>
                    <th>Ownership Details</th>
                    <th>Submitted</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>

                <?php if (! empty($claims)): ?>

                    <?php foreach ($claims as $claim): ?>

                        <?php
                            $claimStatus = strtolower(
                                (string) $claim['status']
                            );

                            $reportStatus = strtolower(
                                (string) $claim['report_status']
                            );

                            $createdAt = $claim['created_at'];

                            if ($createdAt instanceof \DateTimeInterface) {
                                $submittedDate = $createdAt->format(
                                    'd M Y H:i'
                                );
                            } else {
                                $timestamp = strtotime(
                                    (string) $createdAt
                                );

                                $submittedDate = $timestamp !== false
                                    ? date('d M Y H:i', $timestamp)
                                    : '-';
                            }
                        ?>

                        <tr>

                            <!-- CLAIM ID -->
                            <td>
                                #<?= (int) $claim['id'] ?>
                            </td>


                            <!-- ITEM -->
                            <td>
                                <div class="claim-item-title">
                                    <?= esc($claim['item_title']) ?>
                                </div>

                                <div class="claim-secondary">
                                    Report #<?= (int) $claim['report_id'] ?>
                                </div>
                            </td>


                            <!-- CLAIMANT -->
                            <td>
                                <div class="claim-item-title">
                                    <?= esc($claim['claimant_name']) ?>
                                </div>

                                <div class="claim-secondary">
                                    <?= esc($claim['claimant_email']) ?>
                                </div>
                            </td>


                            <!-- OWNERSHIP DETAILS -->
                            <td>
                                <div class="claim-message">
                                    <?= nl2br(esc($claim['message'])) ?>
                                </div>
                            </td>


                            <!-- SUBMITTED DATE -->
                            <td>
                                <?= esc($submittedDate) ?>
                            </td>


                            <!-- CLAIM STATUS -->
                            <td>
                                <?php if ($claimStatus === 'pending'): ?>

                                    <span class="claim-badge pending">
                                        Pending
                                    </span>

                                <?php elseif ($claimStatus === 'approved'): ?>

                                    <span class="claim-badge approved">
                                        Approved
                                    </span>

                                <?php else: ?>

                                    <span class="claim-badge rejected">
                                        Rejected
                                    </span>

                                <?php endif; ?>
                            </td>


                            <!-- ACTION -->
                            <td>

                                <?php if ($claimStatus === 'pending'): ?>

                                    <div class="review-actions">

                                        <!-- APPROVE -->
                                        <?php if ($reportStatus === 'open'): ?>

                                            <form
                                                action="<?= site_url('admin/claims/' . $claim['id'] . '/review') ?>"
                                                method="post"
                                                onsubmit="return confirm('Setujui klaim ini? Laporan akan menjadi Resolved dan klaim Pending lainnya ditolak.');"
                                            >
                                                <?= csrf_field() ?>

                                                <button
                                                    type="submit"
                                                    name="decision"
                                                    value="approved"
                                                    class="btn-review btn-approve"
                                                >
                                                    <i class="fas fa-check mr-1"></i>
                                                    Approve
                                                </button>
                                            </form>

                                        <?php endif; ?>


                                        <!-- REJECT -->
                                        <form
                                            action="<?= site_url('admin/claims/' . $claim['id'] . '/review') ?>"
                                            method="post"
                                            onsubmit="return confirm('Yakin ingin menolak klaim ini?');"
                                        >
                                            <?= csrf_field() ?>

                                            <button
                                                type="submit"
                                                name="decision"
                                                value="rejected"
                                                class="btn-review btn-reject"
                                            >
                                                <i class="fas fa-times mr-1"></i>
                                                Reject
                                            </button>
                                        </form>

                                    </div>

                                    <?php if ($reportStatus !== 'open'): ?>
                                        <div class="claim-secondary">
                                            Approval unavailable:
                                            report is Resolved.
                                        </div>
                                    <?php endif; ?>

                                <?php else: ?>

                                    <span class="text-muted small">
                                        Reviewed
                                    </span>

                                <?php endif; ?>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="7">

                            <div class="claims-empty">

                                <i class="fas fa-inbox"></i>

                                <h6 class="font-weight-bold"
                                    style="color:#112250;">
                                    No Claims Yet
                                </h6>

                                <p class="mb-0">
                                    Belum ada pengajuan klaim barang.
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
