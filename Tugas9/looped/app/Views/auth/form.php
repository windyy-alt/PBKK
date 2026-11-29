<?php

/** @var bool $register */
?>

<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="container py-5">

    <div class="mx-auto" style="max-width: 460px;">

        <div class="text-center mb-4">

            <span class="category-tag"
                style="background: #86C5FF;">
                JOIN THE LOOP
            </span>

            <h1 class="section-title mt-3">
                <?= $register ? 'Join the club.' : 'Welcome back.' ?>
            </h1>

            <p>
                <?= $register
                    ? 'Good style starts here.'
                    : 'Ready for your next favorite find?' ?>
            </p>

        </div>

        <div class="product-card p-4 p-md-5">

            <form method="post"
                action="<?= site_url($register ? 'register' : 'login') ?>">

                <?= csrf_field() ?>

                <?php if ($register): ?>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Full Name</label>
                        <input type="text" name="name"
                            class="form-control" required>
                    </div>

                <?php endif; ?>

                <div class="mb-3">
                    <label class="form-label fw-bold">Email</label>
                    <input type="email" name="email"
                        class="form-control"
                        placeholder="you@example.com" required>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold">Password</label>
                    <input type="password" name="password"
                        class="form-control"
                        minlength="8" required>
                </div>

                <button class="btn btn-looped w-100">
                    <?= $register ? 'CREATE ACCOUNT' : 'SIGN IN' ?>
                    <i class="bi bi-arrow-up-right"></i>
                </button>

            </form>

            <div class="text-center mt-4 small">

                <?php if ($register): ?>

                    Already have an account?
                    <a href="<?= site_url('login') ?>" class="fw-bold">
                        Sign in
                    </a>

                <?php else: ?>

                    New to LOOPED?
                    <a href="<?= site_url('register') ?>" class="fw-bold">
                        Create an account
                    </a>

                <?php endif; ?>

            </div>

        </div>

    </div>

</div>

<?= $this->endSection() ?>