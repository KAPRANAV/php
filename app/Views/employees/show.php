<?= $this->extend('layouts/app') ?>

<?= $this->section('page_title') ?>Employee Profile<?= $this->endSection() ?>

<?= $this->section('topbar_actions') ?>
<div style="display: flex; gap: 8px;">
    <a href="<?= site_url('employees') ?>" class="btn btn-secondary">Back</a>
    <a href="<?= site_url('employees/' . $employee['id'] . '/edit') ?>" class="btn btn-primary">Edit Profile</a>
</div>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$fullName   = $employee['first_name'] . ' ' . $employee['last_name'];
$initials   = strtoupper(($employee['first_name'][0] ?? '') . ($employee['last_name'][0] ?? ''));
$badgeClass = match ($employee['status']) {
    'Active'   => 'badge-active',
    'On Leave' => 'badge-leave',
    default    => 'badge-inactive',
};
?>
<div class="panel" style="max-width: 820px;">
    <div class="panel-header" style="padding: 22px 24px;">
        <div class="person-cell" style="gap: 14px;">
            <div class="avatar-circle is-accent" style="width: 48px; height: 48px; font-size: 16px;">
                <?= esc($initials) ?>
            </div>
            <div>
                <h2 style="margin: 0; font-size: 19px; letter-spacing: -0.02em;"><?= esc($fullName) ?></h2>
                <div style="color: var(--ink-muted); font-size: 13.5px; margin-top: 2px;">
                    <?= esc($employee['job_title']) ?> &middot; <span class="mono"><?= esc($employee['employee_code']) ?></span>
                </div>
            </div>
        </div>

        <span class="badge <?= $badgeClass ?>">
            <span class="badge-dot"></span>
            <?= esc($employee['status']) ?>
        </span>
    </div>

    <div class="panel-body" style="padding: 24px;">
        <div class="form-grid">
            <div>
                <div style="font-size: 12px; color: var(--ink-muted); margin-bottom: 4px;">Department</div>
                <div style="font-weight: 600;">
                    <?= ! empty($employee['department_name']) ? esc($employee['department_name']) . ' (' . esc($employee['department_code']) . ')' : 'Unassigned' ?>
                </div>
            </div>

            <div>
                <div style="font-size: 12px; color: var(--ink-muted); margin-bottom: 4px;">Department Lead</div>
                <div style="font-weight: 600;"><?= esc($employee['department_manager'] ?: '—') ?></div>
            </div>

            <div>
                <div style="font-size: 12px; color: var(--ink-muted); margin-bottom: 4px;">Work Email</div>
                <div style="font-weight: 500;"><?= esc($employee['email']) ?></div>
            </div>

            <div>
                <div style="font-size: 12px; color: var(--ink-muted); margin-bottom: 4px;">Phone</div>
                <div style="font-weight: 500;"><?= esc($employee['phone'] ?: '—') ?></div>
            </div>

            <div>
                <div style="font-size: 12px; color: var(--ink-muted); margin-bottom: 4px;">Employment Type</div>
                <div style="font-weight: 500;"><?= esc($employee['employment_type']) ?></div>
            </div>

            <div>
                <div style="font-size: 12px; color: var(--ink-muted); margin-bottom: 4px;">Annual Compensation</div>
                <div class="mono" style="font-weight: 600; font-size: 14px;">$<?= number_format((float) $employee['salary'], 2) ?></div>
            </div>

            <div>
                <div style="font-size: 12px; color: var(--ink-muted); margin-bottom: 4px;">Hire Date</div>
                <div class="mono"><?= esc($employee['hire_date']) ?></div>
            </div>

            <div>
                <div style="font-size: 12px; color: var(--ink-muted); margin-bottom: 4px;">Address</div>
                <div><?= esc($employee['address'] ?: '—') ?></div>
            </div>
        </div>

        <div class="form-actions" style="justify-content: space-between;">
            <button
                type="button"
                class="btn btn-secondary"
                style="color: var(--danger); border-color: var(--danger-border);"
                data-delete-url="<?= site_url('employees/' . $employee['id'] . '/delete') ?>"
                data-delete-name="<?= esc($fullName) ?>"
            >
                Remove Employee
            </button>
            <a href="<?= site_url('employees/' . $employee['id'] . '/edit') ?>" class="btn btn-primary">Edit Details</a>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
