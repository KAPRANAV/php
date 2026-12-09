<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Northstar PeopleOS') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
</head>
<body>
<div class="auth-split">
    <aside class="auth-aside">
        <div class="auth-aside-brand">
            <span class="brand-mark">NP</span>
            <span>Northstar PeopleOS</span>
        </div>

        <div class="auth-aside-body">
            <h1 class="auth-aside-title">People operations, organized without the clutter.</h1>
            <p class="auth-aside-copy">
                Manage employee records, department budgets, and organizational headcount from a single, fast directory built on CodeIgniter and MySQL.
            </p>
        </div>

        <div class="auth-aside-meta">
            <span>Internal HR &amp; Operations Portal</span>
            <span>v1.0</span>
        </div>
    </aside>

    <main class="auth-main">
        <div class="auth-card">
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success">
                    <span><?= esc(session()->getFlashdata('success')) ?></span>
                    <button type="button" class="alert-close" aria-label="Close">&times;</button>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-error">
                    <span><?= esc(session()->getFlashdata('error')) ?></span>
                    <button type="button" class="alert-close" aria-label="Close">&times;</button>
                </div>
            <?php endif; ?>

            <?= $this->renderSection('content') ?>
        </div>
    </main>
</div>

<script src="<?= base_url('assets/js/app.js') ?>"></script>
</body>
</html>
