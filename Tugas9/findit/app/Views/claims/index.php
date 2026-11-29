<?= $this->extend('layouts/main') ?>

<?php
/** @var array<int, array<string, mixed>> $claims */
?>

<?= $this->section('content') ?>

<div class="container py-5">

    <h1 class="fw-bold mb-2" style="color:#112250;">
        My Claims<span style="color:#E0C58F;">.</span>
    </h1>

    <p class="mb-4" style="color:#3C507D;">
        Track your submitted item claims.
    </p>

    <?php if (empty($claims)): ?>

        <div class="bg-white rounded-4 p-5 text-center border">
            <h5 style="color:#112250;">No Claims Yet</h5>
            <p class="text-muted">
                Kamu belum mengajukan klaim barang.
            </p>

            <a href="<?= site_url('explore') ?>"
               class="btn btn-primary">
                Explore Items
            </a>
        </div>

    <?php else: ?>

        <div class="row g-3">

            <?php foreach ($claims as $claim): ?>

                <?php
                    $status = strtolower((string) $claim['status']);

                    $badgeColor = match ($status) {
                        'approved' => '#287452',
                        'rejected' => '#A34C4C',
                        default => '#8C6A20'
                    };

                    $badgeBg = match ($status) {
                        'approved' => '#E2F1EA',
                        'rejected' => '#FBE8DE',
                        default => '#FFF0C7'
                    };
                ?>

                <div class="col-md-6">

                    <div class="bg-white border rounded-4 p-4 h-100">

                        <div class="d-flex justify-content-between
                                    align-items-start gap-2 mb-3">

                            <h5 class="fw-bold mb-0"
                                style="color:#112250;">
                                <?= esc($claim['item_title']) ?>
                            </h5>

                            <span class="badge"
                                  style="background:<?= $badgeBg ?>;
                                         color:<?= $badgeColor ?>;
                                         padding:9px 12px;">
                                <?= esc(ucfirst($status)) ?>
                            </span>
                        </div>

                        <p class="small" style="color:#3C507D;">
                            📍 <?= esc($claim['location']) ?>
                        </p>

                        <hr>

                        <p class="small fw-bold mb-2"
                           style="color:#112250;">
                            Your Claim Details
                        </p>

                        <p class="small mb-0"
                           style="color:#3C507D;line-height:1.7;">
                            <?= nl2br(esc($claim['message'])) ?>
                        </p>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

</div>

<?= $this->endSection() ?>
