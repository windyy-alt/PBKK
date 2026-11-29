<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | SIAKAD</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            background: #F5F0E9;
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }

        .login-container {
            width: 100%;
            max-width: 420px;
        }

        .login-card {
            background: white;
            padding: 36px;
            border-radius: 16px;
            border: 1px solid #D5C4A6;
            box-shadow: 0 10px 40px rgba(106, 4, 15, 0.07);
        }

        .brand {
            color: #730A16;
            font-size: 36px;
            font-weight: 800;
            letter-spacing: -1.5px;
        }

        .subtitle {
            color: #777;
            font-size: 13px;
        }

        .form-label {
            font-size: 13px;
            font-weight: 600;
        }

        .form-control {
            padding: 12px;
            border-radius: 8px;
            font-size: 14px;
        }

        .form-control:focus {
            border-color: #730A16;
            box-shadow: 0 0 0 3px rgba(115, 10, 22, 0.08);
        }

        .btn-login {
            background: #730A16;
            color: white;
            padding: 12px;
            font-weight: 600;
            border-radius: 8px;
        }

        .btn-login:hover {
            background: #6A040F;
            color: white;
        }

        .footer-text {
            font-size: 12px;
            color: #888;
        }
    </style>
</head>

<body>

    <div class="login-container">

        <div class="text-center mb-4">
            <div class="brand">SIAKAD.</div>
            <div class="subtitle">Sistem Informasi Akademik</div>
        </div>

        <div class="login-card">

            <h4 class="fw-bold mb-2">Selamat datang!</h4>

            <p class="text-muted small mb-4">
                Masuk untuk mengakses portal akademik Anda.
            </p>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger small">
                    <?= esc(session()->getFlashdata('error')) ?>
                </div>
            <?php endif; ?>

            <form action="<?= site_url('login') ?>" method="post">

                <?= csrf_field() ?>

                <div class="mb-3">
                    <label class="form-label">Email</label>

                    <input type="email"
                        name="email"
                        class="form-control"
                        placeholder="Masukkan email"
                        required>
                </div>

                <div class="mb-4">
                    <label class="form-label">Password</label>

                    <input type="password"
                        name="password"
                        class="form-control"
                        placeholder="Masukkan password"
                        required>
                </div>

                <button type="submit" class="btn btn-login w-100">
                    Masuk
                </button>

            </form>

        </div>

        <div class="text-center mt-4 footer-text">
            &copy; <?= date('Y') ?> SIAKAD — Academic Information System
        </div>

    </div>

</body>

</html>