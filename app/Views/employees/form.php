<?= $this->extend('layouts/app') ?>

<?= $this->section('page_title') ?><?= $mode === 'edit' ? 'Edit Employee' : 'Add Employee' ?><?= $this->endSection() ?>

<?= $this->section('topbar_actions') ?>
<a href="<?= site_url('employees') ?>" class="btn btn-secondary">Back to Directory</a>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$errors = session()->getFlashdata('errors') ?? [];
$action = $mode === 'edit'
    ? site_url('employees/' . $employee['id'] . '/update')
    : site_url('employees/store');

$val = static function (string $key, $default = '') use ($employee) {
    $old = old($key);
    if ($old !== null) {
        return $old;
    }
    return $employee[$key] ?? $default;
};
?>

<div class="panel" style="max-width: 860px;">
    <div class="panel-header">
        <h2 class="panel-title">
            <?= $mode === 'edit' ? 'Update Employee Profile' : 'New Employee Record' ?>
        </h2>
        <span class="mono" style="color: var(--ink-muted);"><?= esc($val('employee_code', $nextCode)) ?></span>
    </div>

    <div class="panel-body">
        <form action="<?= $action ?>" method="post" novalidate>
            <?= csrf_field() ?>

            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label" for="employee_code">Employee ID <span class="req">*</span></label>
                    <input
                        type="text"
                        id="employee_code"
                        name="employee_code"
                        class="form-control mono <?= isset($errors['employee_code']) ? 'is-invalid' : '' ?>"
                        value="<?= esc($val('employee_code', $nextCode)) ?>"
                        placeholder="EMP-1015"
                        required
                    >
                    <?php if (isset($errors['employee_code'])): ?>
                        <span class="field-error"><?= esc($errors['employee_code']) ?></span>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label class="form-label" for="department_id">Department <span class="req">*</span></label>
                    <select
                        id="department_id"
                        name="department_id"
                        class="form-control <?= isset($errors['department_id']) ? 'is-invalid' : '' ?>"
                        required
                    >
                        <option value="">Select department...</option>
                        <?php foreach ($departments as $dept): ?>
                            <option value="<?= esc((string) $dept['id']) ?>" <?= (string) $val('department_id') === (string) $dept['id'] ? 'selected' : '' ?>>
                                <?= esc($dept['name']) ?> (<?= esc($dept['code']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (isset($errors['department_id'])): ?>
                        <span class="field-error"><?= esc($errors['department_id']) ?></span>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label class="form-label" for="first_name">First Name <span class="req">*</span></label>
                    <input
                        type="text"
                        id="first_name"
                        name="first_name"
                        class="form-control <?= isset($errors['first_name']) ? 'is-invalid' : '' ?>"
                        value="<?= esc($val('first_name')) ?>"
                        placeholder="Nadia"
                        required
                    >
                    <?php if (isset($errors['first_name'])): ?>
                        <span class="field-error"><?= esc($errors['first_name']) ?></span>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label class="form-label" for="last_name">Last Name <span class="req">*</span></label>
                    <input
                        type="text"
                        id="last_name"
                        name="last_name"
                        class="form-control <?= isset($errors['last_name']) ? 'is-invalid' : '' ?>"
                        value="<?= esc($val('last_name')) ?>"
                        placeholder="Patel"
                        required
                    >
                    <?php if (isset($errors['last_name'])): ?>
                        <span class="field-error"><?= esc($errors['last_name']) ?></span>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label class="form-label" for="email">Work Email <span class="req">*</span></label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                        value="<?= esc($val('email')) ?>"
                        placeholder="nadia.patel@northstar.io"
                        required
                    >
                    <?php if (isset($errors['email'])): ?>
                        <span class="field-error"><?= esc($errors['email']) ?></span>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label class="form-label" for="phone">Phone Number</label>
                    <input
                        type="text"
                        id="phone"
                        name="phone"
                        class="form-control <?= isset($errors['phone']) ? 'is-invalid' : '' ?>"
                        value="<?= esc($val('phone')) ?>"
                        placeholder="+1 (415) 555-0142"
                    >
                    <?php if (isset($errors['phone'])): ?>
                        <span class="field-error"><?= esc($errors['phone']) ?></span>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label class="form-label" for="job_title">Job Title <span class="req">*</span></label>
                    <input
                        type="text"
                        id="job_title"
                        name="job_title"
                        class="form-control <?= isset($errors['job_title']) ? 'is-invalid' : '' ?>"
                        value="<?= esc($val('job_title')) ?>"
                        placeholder="Staff Software Engineer"
                        required
                    >
                    <?php if (isset($errors['job_title'])): ?>
                        <span class="field-error"><?= esc($errors['job_title']) ?></span>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label class="form-label" for="employment_type">Employment Type <span class="req">*</span></label>
                    <select
                        id="employment_type"
                        name="employment_type"
                        class="form-control <?= isset($errors['employment_type']) ? 'is-invalid' : '' ?>"
                        required
                    >
                        <?php foreach (['Full-time', 'Part-time', 'Contract'] as $type): ?>
                            <option value="<?= esc($type) ?>" <?= $val('employment_type', 'Full-time') === $type ? 'selected' : '' ?>>
                                <?= esc($type) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (isset($errors['employment_type'])): ?>
                        <span class="field-error"><?= esc($errors['employment_type']) ?></span>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label class="form-label" for="status">Status <span class="req">*</span></label>
                    <select
                        id="status"
                        name="status"
                        class="form-control <?= isset($errors['status']) ? 'is-invalid' : '' ?>"
                        required
                    >
                        <?php foreach (['Active', 'On Leave', 'Inactive'] as $st): ?>
                            <option value="<?= esc($st) ?>" <?= $val('status', 'Active') === $st ? 'selected' : '' ?>>
                                <?= esc($st) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (isset($errors['status'])): ?>
                        <span class="field-error"><?= esc($errors['status']) ?></span>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label class="form-label" for="salary">Annual Salary (USD) <span class="req">*</span></label>
                    <input
                        type="number"
                        step="0.01"
                        min="0"
                        id="salary"
                        name="salary"
                        class="form-control mono <?= isset($errors['salary']) ? 'is-invalid' : '' ?>"
                        value="<?= esc($val('salary', '95000')) ?>"
                        required
                    >
                    <?php if (isset($errors['salary'])): ?>
                        <span class="field-error"><?= esc($errors['salary']) ?></span>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label class="form-label" for="hire_date">Hire Date <span class="req">*</span></label>
                    <input
                        type="date"
                        id="hire_date"
                        name="hire_date"
                        class="form-control <?= isset($errors['hire_date']) ? 'is-invalid' : '' ?>"
                        value="<?= esc($val('hire_date', date('Y-m-d'))) ?>"
                        required
                    >
                    <?php if (isset($errors['hire_date'])): ?>
                        <span class="field-error"><?= esc($errors['hire_date']) ?></span>
                    <?php endif; ?>
                </div>

                <div class="form-group is-full">
                    <label class="form-label" for="address">Street Address</label>
                    <input
                        type="text"
                        id="address"
                        name="address"
                        class="form-control <?= isset($errors['address']) ? 'is-invalid' : '' ?>"
                        value="<?= esc($val('address')) ?>"
                        placeholder="450 Mission St, San Francisco, CA"
                    >
                    <?php if (isset($errors['address'])): ?>
                        <span class="field-error"><?= esc($errors['address']) ?></span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="form-actions">
                <a href="<?= site_url('employees') ?>" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">
                    <?= $mode === 'edit' ? 'Save Changes' : 'Create Employee' ?>
                </button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
