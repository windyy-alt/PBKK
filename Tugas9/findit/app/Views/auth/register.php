
<?= $this->extend('layouts/main') ?>

<?= $this->section('styles') ?>
<style>
    .auth-container {
        max-width: 480px;
        margin: 65px auto 90px;
    }

    .auth-card {
        background: #FFFFFF;
        border: 1px solid #D9CBC2;
        border-radius: 20px;
        padding: 38px;
    }

    .auth-title {
        font-weight: 800;
        letter-spacing: -1.5px;
        color: #112250;
    }

    .auth-subtitle {
        color: #3C507D;
        font-size: 13px;
        line-height: 1.8;
    }

    .auth-label {
        font-size: 12px;
        font-weight: 700;
        color: #112250;
    }

    .auth-input {
        border: 1px solid #D9CBC2;
        border-radius: 10px;
        padding: 12px;
        font-size: 13px;
    }

    .auth-input:focus {
        border-color: #3C507D;
        box-shadow: 0 0 0 3px rgba(60,80,125,.12);
    }

    .auth-button {
        background: #112250;
        color: white;
        border: 0;
        border-radius: 10px;
        padding: 13px;
        font-size: 13px;
        font-weight: 700;
        width: 100%;
    }

    .auth-button:disabled {
        opacity: .55;
        cursor: not-allowed;
    }

    @media (max-width: 576px) {
        .auth-container {
            margin: 35px auto 60px;
        }

        .auth-card {
            padding: 24px;
        }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="container">
    <div class="auth-container">

        <div class="text-center mb-4">
            <p class="small fw-bold" style="color:#3C507D">
                JOIN THE FINDIT COMMUNITY
            </p>

            <h1 class="auth-title">
                Create Account<span style="color:#E0C58F">.</span>
            </h1>

            <p class="auth-subtitle mt-3">
                Bergabung dengan FindIt untuk membantu
                menemukan dan mengembalikan barang di kampus.
            </p>
        </div>

        <div class="auth-card">

            
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success">
                    <?= esc(session()->getFlashdata('success')) ?>
                </div>
            <?php endif; ?>

            <?php if (! empty($errors)): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach ($errors as $error): ?>
                            <li><?= esc($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>


            <form action="<?= site_url('register') ?>" method="post">

                <?= csrf_field() ?>

                <div class="mb-4">
                    <label class="auth-label form-label">
                        Full Name
                    </label>

                    <input type="text"
                           name="name"
                           class="form-control auth-input"
                           placeholder="Enter your full name"
                           maxlength="100"
                           autocomplete="name"
                           value="<?= esc($values['name'] ?? '') ?>"
                           required>
                </div>

                <div class="mb-4">
                    <label class="auth-label form-label">
                        Email Address
                    </label>

                    <input type="email"
                           name="email"
                           class="form-control auth-input"
                           placeholder="you@example.com"
                           autocomplete="email"
                           value="<?= esc($values['email'] ?? '') ?>"
                           required>
                </div>

                <div class="mb-4">
                    <label class="auth-label form-label">
                        Password
                    </label>

                    <input type="password"
                           name="password"
                           class="form-control auth-input"
                           placeholder="Create a password"
                           minlength="8"
                           autocomplete="new-password"
                           required>
                </div>

                <div class="mb-4">
                    <label class="auth-label form-label">
                        Confirm Password
                    </label>

                    <input type="password"
                           name="password_confirm"
                           class="form-control auth-input"
                           placeholder="Repeat your password"
                           minlength="8"
                           autocomplete="new-password"
                           required>
                </div>

                <button type="submit" class="auth-button">
                    Create Account
                </button>

                <p class="text-center text-muted small mt-3 mb-0">
                    Registration preview — not active yet.
                </p>

            </form>
        </div>

    </div>
</div>

<?= $this->endSection() ?>
