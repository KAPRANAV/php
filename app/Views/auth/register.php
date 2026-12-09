<?= $this->extend('layouts/auth') ?>

<?= $this->section('content') ?>
<?php $errors = session()->getFlashdata('errors') ?? []; ?>

<h2 class="auth-title">Create HR account</h2>
<p class="auth-subtitle">Set up access to manage employees and departments.</p>

<form action="<?= site_url('register') ?>" method="post" novalidate>
    <?= csrf_field() ?>

    <div class="form-group" style="margin-bottom: 14px;">
        <label class="form-label" for="name">Full Name <span class="req">*</span></label>
        <input
            type="text"
            id="name"
            name="name"
            class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>"
            value="<?= esc(old('name')) ?>"
            placeholder="Alex Rivera"
            required
        >
        <?php if (isset($errors['name'])): ?>
            <span class="field-error"><?= esc($errors['name']) ?></span>
        <?php endif; ?>
    </div>

    <div class="form-group" style="margin-bottom: 14px;">
        <label class="form-label" for="email">Work Email <span class="req">*</span></label>
        <input
            type="email"
            id="email"
            name="email"
            class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
            value="<?= esc(old('email')) ?>"
            placeholder="alex@northstar.io"
            required
        >
        <?php if (isset($errors['email'])): ?>
            <span class="field-error"><?= esc($errors['email']) ?></span>
        <?php endif; ?>
    </div>

    <div class="form-group" style="margin-bottom: 14px;">
        <label class="form-label" for="password">Password <span class="req">*</span></label>
        <input
            type="password"
            id="password"
            name="password"
            class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>"
            placeholder="Minimum 6 characters"
            required
        >
        <?php if (isset($errors['password'])): ?>
            <span class="field-error"><?= esc($errors['password']) ?></span>
        <?php endif; ?>
    </div>

    <div class="form-group" style="margin-bottom: 20px;">
        <label class="form-label" for="password_confirm">Confirm Password <span class="req">*</span></label>
        <input
            type="password"
            id="password_confirm"
            name="password_confirm"
            class="form-control <?= isset($errors['password_confirm']) ? 'is-invalid' : '' ?>"
            placeholder="Repeat password"
            required
        >
        <?php if (isset($errors['password_confirm'])): ?>
            <span class="field-error"><?= esc($errors['password_confirm']) ?></span>
        <?php endif; ?>
    </div>

    <button type="submit" class="btn btn-primary" style="width: 100%; height: 40px;">
        Create Account
    </button>
</form>

<p style="margin: 18px 0 0; text-align: center; font-size: 13px; color: var(--ink-muted);">
    Already have an account?
    <a href="<?= site_url('login') ?>" style="color: var(--accent); font-weight: 600;">Sign in</a>
</p>
<?= $this->endSection() ?>
