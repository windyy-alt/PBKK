<?= $this->extend('layouts/main') ?>

<?= $this->section('styles') ?>
<style>
    .login-container {
        max-width: 460px;
        margin: 75px auto 100px;
    }

    .login-card {
        background: #FFFFFF;
        border: 1px solid #D9CBC2;
        border-radius: 20px;
        padding: 38px;
    }

    .login-title {
        font-weight: 800;
        letter-spacing: -1.5px;
        color: #112250;
    }

    .login-subtitle {
        color: #3C507D;
        font-size: 13px;
        line-height: 1.8;
    }

    .login-label {
        font-weight: 700;
        color: #112250;
        font-size: 12px;
    }

    .login-input {
        border: 1px solid #D9CBC2;
        border-radius: 10px;
        padding: 13px;
        font-size: 13px;
    }

    .login-input:focus {
        border-color: #3C507D;
        box-shadow: 0 0 0 3px rgba(60,80,125,.12);
    }

    .login-button {
        background: #112250;
        color: #FFFFFF;
        border: none;
        border-radius: 10px;
        padding: 13px;
        font-weight: 700;
        font-size: 13px;
        width: 100%;
    }

    .login-button:disabled {
        opacity: .55;
        cursor: not-allowed;
    }

    .register-link {
        color: #3C507D;
        font-weight: 700;
        text-decoration: none;
    }

    .register-link:hover {
        color: #112250;
        text-decoration: underline;
    }

    @media (max-width: 576px) {
        .login-container {
            margin: 40px auto 65px;
        }

        .login-card {
            padding: 24px;
        }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="container">
    <div class="login-container">

        <div class="text-center mb-4">
            <p class="small fw-bold" style="color:#3C507D">
                WELCOME TO FINDIT
            </p>

            <h1 class="login-title">
                Welcome Back<span style="color:#E0C58F">.</span>
            </h1>

            <p class="login-subtitle mt-3">
                Sign in to continue finding and
                reconnecting lost items.
            </p>
        </div>

        <div class="login-card">

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger">
                    <?= esc(session()->getFlashdata('error')) ?>
                </div>
            <?php endif; ?>

            <form action="<?= site_url('login') ?>" method="post">

                <?= csrf_field() ?>

                <div class="mb-4">
                    <label class="login-label form-label">
                        Email Address
                    </label>

                    <input
                        type="email"
                        name="email"
                        class="form-control login-input"
                        placeholder="you@example.com"
                        autocomplete="email"
                        required
                    >
                </div>

                <div class="mb-4">
                    <label class="login-label form-label">
                        Password
                    </label>

                    <input
                        type="password"
                        name="password"
                        class="form-control login-input"
                        placeholder="Enter your password"
                        autocomplete="current-password"
                        required
                    >
                </div>

                <button type="submit"
                        class="login-button">
                    Sign In
                </button>

            </form>

            <hr class="my-4">

            <p class="text-center small mb-0">
                Don't have an account?
                <a href="<?= site_url('register') ?>"
                   class="register-link">
                    Create Account
                </a>
            </p>

        </div>

        <p class="text-center mt-4">
            <a href="<?= site_url('/') ?>"
               class="register-link small">
                ← Back to Home
            </a>
        </p>

    </div>
</div>

<?= $this->endSection() ?>
