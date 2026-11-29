<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FindIt — Campus Lost & Found</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --sapphire: #3C507D;
            --royal: #112250;
            --gold: #E0C58F;
            --cream: #F5F0E9;
            --stone: #D9CBC2;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--cream);
            color: var(--royal);
        }

        .findit-navbar {
            background: var(--cream);
            border-bottom: 1px solid var(--stone);
            padding: 18px 0;
        }

        .brand {
            color: var(--royal);
            font-size: 27px;
            font-weight: 800;
            text-decoration: none;
            letter-spacing: -1.5px;
        }

        .brand span {
            color: var(--sapphire);
        }

        .nav-link {
            color: var(--royal);
            font-size: 13px;
            font-weight: 600;
        }

        .btn-findit {
            background: var(--royal);
            color: white;
            border-radius: 10px;
            padding: 11px 22px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
        }

        .btn-findit:hover {
            background: var(--sapphire);
            color: white;
        }

        .findit-footer {
            border-top: 1px solid var(--stone);
            padding: 30px 0;
            color: var(--sapphire);
            font-size: 12px;
        }
    </style>

    <?= $this->renderSection('styles') ?>
</head>

<body>

    <!-- SHARED NAVBAR -->
    <nav class="findit-navbar">
        <div class="container d-flex justify-content-between align-items-center">
            <a href="<?= site_url('/') ?>" class="brand">
                FindIt<span>.</span>
            </a>

            <div class="d-flex align-items-center gap-3">

                <a href="<?= site_url('explore') ?>" class="nav-link">
                    Explore
                </a>


                <?php if (
                    session()->get('logged_in') === true
                    && session()->get('user_role') === 'user'
                ): ?>
                    <a class="nav-link"
                        href="<?= site_url('reports/create') ?>">
                        + Create Report
                    </a>
                <?php endif; ?>

                <?php if (session()->get('logged_in') === true): ?>


                    <?php if (
                        session()->get('logged_in') === true
                        && session()->get('user_role') === 'user'
                    ): ?>
                        <a class="nav-link" href="<?= site_url('my-claims') ?>">
                            My Claims
                        </a>
                    <?php endif; ?>

                    <span class="nav-link">
                        Hi, <?= esc(session()->get('user_name')) ?>!
                    </span>

                    <form action="<?= site_url('logout') ?>"
                        method="post" class="m-0">

                        <?= csrf_field() ?>

                        <button type="submit"
                            class="btn-findit border-0">
                            Logout
                        </button>

                    </form>

                <?php else: ?>

                    <a href="<?= site_url('register') ?>" class="nav-link">
                        Register
                    </a>

                    <a href="<?= site_url('login') ?>" class="btn-findit">
                        Login
                    </a>

                <?php endif; ?>

            </div>

        </div>
    </nav>

    <!-- DYNAMIC PAGE CONTENT -->
    <main>
        <?= $this->renderSection('content') ?>
    </main>

    <!-- SHARED FOOTER -->
    <footer class="findit-footer">
        <div class="container d-flex justify-content-between flex-wrap gap-2">
            <strong>FindIt.</strong>
            <span>Every item deserves to be found.</span>
        </div>
    </footer>

    <?= $this->renderSection('scripts') ?>

</body>

</html>