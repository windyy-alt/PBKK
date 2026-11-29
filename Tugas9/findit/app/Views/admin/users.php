
<?= $this->extend('layouts/admin') ?>

<?php
/** @var array<int, array<string, mixed>> $users */
?>

<?= $this->section('styles') ?>
<style>
    .users-subtitle {
        color: #3C507D;
        font-size: 13px;
    }

    .users-card {
        background: #FFFFFF;
        border: 1px solid #E8E1D8;
        border-radius: 14px;
        overflow: hidden;
    }

    .users-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 22px 24px;
        border-bottom: 1px solid #E8E1D8;
    }

    .users-card-title {
        color: #112250;
        font-size: 15px;
        font-weight: 700;
        margin: 0;
    }

    .users-count {
        background: #F5F0E9;
        color: #3C507D;
        border-radius: 20px;
        padding: 7px 14px;
        font-size: 11px;
        font-weight: 700;
    }

    .users-table {
        margin-bottom: 0;
    }

    .users-table th {
        background: #F8F6F2;
        color: #3C507D;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        padding: 16px;
        border-bottom: none;
        white-space: nowrap;
    }

    .users-table td {
        padding: 16px;
        vertical-align: middle;
        font-size: 12px;
        color: #112250;
    }

    .users-table tbody tr:hover {
        background: #FAF8F5;
    }

    .user-info {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .user-avatar {
        width: 38px;
        height: 38px;
        min-width: 38px;
        background: #EAF0F8;
        color: #112250;
        border-radius: 11px;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 14px;
        font-weight: 800;
    }

    .user-name {
        font-weight: 700;
        color: #112250;
    }

    .user-email {
        color: #3C507D;
        overflow-wrap: anywhere;
    }

    .badge-admin {
        display: inline-block;
        padding: 7px 13px;
        border-radius: 7px;
        background: #E8EAF5;
        color: #112250;
        font-size: 11px;
        font-weight: 700;
    }

    .badge-user {
        display: inline-block;
        padding: 7px 13px;
        border-radius: 7px;
        background: #E2F1EA;
        color: #287452;
        font-size: 11px;
        font-weight: 700;
    }

    .reports-count {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: #3C507D;
        font-weight: 700;
    }

    .joined-date {
        color: #3C507D;
    }

    .users-empty {
        padding: 55px 20px;
        text-align: center;
        color: #3C507D;
    }
</style>
<?= $this->endSection() ?>


<?= $this->section('content') ?>

<!-- HEADER -->
<div class="mb-4">
    <h1 class="page-heading mb-1">
        Manage Users
    </h1>

    <p class="users-subtitle mb-0">
        View registered users and their activity on FindIt.
    </p>
</div>


<!-- USERS TABLE -->
<div class="users-card mb-4">

    <div class="users-card-header">
        <h6 class="users-card-title">
            <i class="fas fa-users mr-2"></i>
            Registered Users
        </h6>

        <span class="users-count">
            <?= number_format(count($users)) ?> Users
        </span>
    </div>

    <div class="table-responsive">
        <table class="table users-table">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Reports</th>
                    <th>Joined Date</th>
                </tr>
            </thead>

            <tbody>

                <?php if (! empty($users)): ?>

                    <?php foreach ($users as $user): ?>

                        <?php
                            $name = (string) ($user['name'] ?? '');
                            $role = strtolower(
                                (string) ($user['role'] ?? 'user')
                            );

                            $joined = $user['created_at'] ?? null;

                            if ($joined instanceof \DateTimeInterface) {
                                $joinedDate = $joined->format('d M Y');
                            } else {
                                $timestamp = $joined
                                    ? strtotime((string) $joined)
                                    : false;

                                $joinedDate = $timestamp !== false
                                    ? date('d M Y', $timestamp)
                                    : '-';
                            }

                            $initial = mb_strtoupper(
                                mb_substr($name, 0, 1)
                            );
                        ?>

                        <tr>

                            <!-- ID -->
                            <td>
                                #<?= (int) $user['id'] ?>
                            </td>

                            <!-- NAME -->
                            <td>
                                <div class="user-info">

                                    <div class="user-avatar">
                                        <?= esc($initial) ?>
                                    </div>

                                    <span class="user-name">
                                        <?= esc($name) ?>
                                    </span>

                                </div>
                            </td>

                            <!-- EMAIL -->
                            <td>
                                <span class="user-email">
                                    <?= esc($user['email']) ?>
                                </span>
                            </td>

                            <!-- ROLE -->
                            <td>
                                <?php if ($role === 'admin'): ?>

                                    <span class="badge-admin">
                                        <i class="fas fa-shield-alt mr-1"></i>
                                        Admin
                                    </span>

                                <?php else: ?>

                                    <span class="badge-user">
                                        <i class="fas fa-user mr-1"></i>
                                        User
                                    </span>

                                <?php endif; ?>
                            </td>

                            <!-- TOTAL REPORTS -->
                            <td>
                                <span class="reports-count">
                                    <i class="fas fa-clipboard-list"></i>
                                    <?= (int) ($user['report_count'] ?? 0) ?>
                                </span>
                            </td>

                            <!-- JOINED DATE -->
                            <td>
                                <span class="joined-date">
                                    <?= esc($joinedDate) ?>
                                </span>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="6">
                            <div class="users-empty">
                                <i class="fas fa-users fa-2x mb-3"></i>
                                <h6>No Users Found</h6>
                                <p class="mb-0">
                                    Belum ada pengguna terdaftar.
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
