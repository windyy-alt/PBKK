<?php

/** @var array $orders */
/** @var array $transitions */
?>

<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<h2 class="page-title mb-1">Orders.</h2>

<p class="text-muted mb-4">
    Manage and track customer orders.
</p>

<div class="card">

    <div class="card-body">

        <h4 class="mb-4">All Orders</h4>

        <div class="table-responsive">

            <table class="table table-hover">

                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Items</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (empty($orders)): ?>

                        <tr>
                            <td colspan="6"
                                class="text-center text-muted py-5">
                                No orders yet.
                            </td>
                        </tr>

                    <?php endif; ?>

                    <?php foreach ($orders as $order): ?>

                        <tr>

                            <td class="fw-bold">
                                #<?= str_pad((string) $order['id'], 5, '0', STR_PAD_LEFT) ?>
                            </td>

                            <td>
                                <strong>
                                    <?= esc($order['customer_name']) ?>
                                </strong>

                                <div class="small mt-1">
                                    Recipient: <?= esc($order['recipient']) ?>
                                </div>

                                <div class="small">
                                    <?= esc($order['phone']) ?>
                                </div>

                                <small class="text-muted">
                                    <?= esc($order['address']) ?>
                                </small>
                            </td>

                            <td>
                                <?php foreach ($order['items'] as $item): ?>

                                    <div class="small mb-1">
                                        <?= esc($item['product_name']) ?>
                                        × <?= (int) $item['quantity'] ?>
                                    </div>

                                <?php endforeach; ?>
                            </td>

                            <td class="fw-bold">
                                Rp<?= number_format((int) $order['total'], 0, ',', '.') ?>
                            </td>

                            <td>

                                <?php
                                $colors = [
                                    'Pending' => 'warning',
                                    'Processing' => 'info',
                                    'Shipped' => 'primary',
                                    'Completed' => 'success',
                                    'Cancelled' => 'danger'
                                ];
                                ?>

                                <span class="badge text-bg-<?= esc($colors[$order['status']] ?? 'secondary') ?>">
                                    <?= esc($order['status']) ?>
                                </span>

                            </td>

                            <td>

                                <?php if (!empty($transitions[$order['status']])): ?>

                                    <form method="post"
                                        action="<?= site_url('admin/orders/update/' . $order['id']) ?>"
                                        onsubmit="return confirm('Update order status?')">

                                        <?= csrf_field() ?>

                                        <select name="status"
                                            class="form-select form-select-sm mb-2"
                                            required>

                                            <option value="">Update Status</option>

                                            <?php foreach ($transitions[$order['status']] as $status): ?>

                                                <option value="<?= esc($status) ?>">
                                                    <?= esc($status) ?>
                                                </option>

                                            <?php endforeach; ?>

                                        </select>

                                        <button class="btn btn-sm btn-primary w-100">
                                            Update
                                        </button>

                                    </form>

                                <?php else: ?>

                                    <small class="text-muted">
                                        No further action
                                    </small>

                                <?php endif; ?>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<?= $this->endSection() ?>