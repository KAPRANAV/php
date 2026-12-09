<?= $this->extend('layouts/auth') ?>

<?= $this->section('content') ?>
<?php $errors = session()->getFlashdata('errors') ?? []; ?>

<h2 class="auth-title">Sign in to workspace</h2>
<p class="auth-subtitle">Enter your work credentials to continue.</p>

<form action="<?= site_url('login') ?>" method="post" novalidate>
    <?= csrf_field() ?>

    <div class="form-group" style="margin-bottom: 16px;">
        <label class="form-label" for="email">Work Email <span class="req">*</span></label>
        <input
            type="email"
            id="email"
            name="email"
            class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
            value="<?= esc(old('email')) ?>"
            placeholder="name@northstar.io"
            required
            autofocus
        >
        <?php if (isset($errors['email'])): ?>
            <span class="field-error"><?= esc($errors['email']) ?></span>
        <?php endif; ?>
    </div>

    <div class="form-group" style="margin-bottom: 20px;">
        <label class="form-label" for="password">Password <span class="req">*</span></label>
        <input
            type="password"
            id="password"
            name="password"
            class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>"
            placeholder="••••••••"
            required
        >
        <?php if (isset($errors['password'])): ?>
            <span class="field-error"><?= esc($errors['password']) ?></span>
        <?php endif; ?>
    </div>

    <button type="submit" class="btn btn-primary" style="width: 100%; height: 40px;">
        Sign in
    </button>
</form>

<p style="margin: 18px 0 0; text-align: center; font-size: 13px; color: var(--ink-muted);">
    Need an HR account?
    <a href="<?= site_url('register') ?>" style="color: var(--accent); font-weight: 600;">Create account</a>
</p>

<div class="demo-box">
    <div class="demo-box-header">
        <span>Demo Credentials</span>
        <button
            type="button"
            class="btn btn-secondary btn-sm"
            onclick="document.getElementById('email').value='admin@northstar.io';document.getElementById('password').value='admin123';"
        >
            Fill Admin
        </button>
    </div>
    <div>Admin: <span class="mono">admin@northstar.io</span> / <span class="mono">admin123</span></div>
    <div>HR Manager: <span class="mono">hr@northstar.io</span> / <span class="mono">hr123456</span></div>
</div>
<?= $this->endSection() ?>
