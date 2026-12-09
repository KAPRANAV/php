<?= $this->extend('layouts/app') ?>

<?= $this->section('page_title') ?><?= $mode === 'edit' ? 'Edit Department' : 'New Department' ?><?= $this->endSection() ?>

<?= $this->section('topbar_actions') ?>
<a href="<?= site_url('departments') ?>" class="btn btn-secondary">Back to Departments</a>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$errors = session()->getFlashdata('errors') ?? [];
$action = $mode === 'edit'
    ? site_url('departments/' . $department['id'] . '/update')
    : site_url('departments/store');

$val = static function (string $key, $default = '') use ($department) {
    $old = old($key);
    if ($old !== null) {
        return $old;
    }
    return $department[$key] ?? $default;
};
?>

<div class="panel" style="max-width: 720px;">
    <div class="panel-header">
        <h2 class="panel-title">
            <?= $mode === 'edit' ? 'Update Department' : 'Create Department' ?>
        </h2>
    </div>

    <div class="panel-body">
        <form action="<?= $action ?>" method="post" novalidate>
            <?= csrf_field() ?>

            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label" for="code">Department Code <span class="req">*</span></label>
                    <input
                        type="text"
                        id="code"
                        name="code"
                        class="form-control mono <?= isset($errors['code']) ? 'is-invalid' : '' ?>"
                        value="<?= esc($val('code')) ?>"
                        placeholder="ENG"
                        required
                    >
                    <?php if (isset($errors['code'])): ?>
                        <span class="field-error"><?= esc($errors['code']) ?></span>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label class="form-label" for="name">Department Name <span class="req">*</span></label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>"
                        value="<?= esc($val('name')) ?>"
                        placeholder="Engineering"
                        required
                    >
                    <?php if (isset($errors['name'])): ?>
                        <span class="field-error"><?= esc($errors['name']) ?></span>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label class="form-label" for="manager_name">Department Lead</label>
                    <input
                        type="text"
                        id="manager_name"
                        name="manager_name"
                        class="form-control <?= isset($errors['manager_name']) ? 'is-invalid' : '' ?>"
                        value="<?= esc($val('manager_name')) ?>"
                        placeholder="Nadia Patel"
                    >
                    <?php if (isset($errors['manager_name'])): ?>
                        <span class="field-error"><?= esc($errors['manager_name']) ?></span>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label class="form-label" for="location">Office Location</label>
                    <input
                        type="text"
                        id="location"
                        name="location"
                        class="form-control <?= isset($errors['location']) ? 'is-invalid' : '' ?>"
                        value="<?= esc($val('location')) ?>"
                        placeholder="Floor 4 · West Wing"
                    >
                    <?php if (isset($errors['location'])): ?>
                        <span class="field-error"><?= esc($errors['location']) ?></span>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label class="form-label" for="budget">Annual Budget (USD) <span class="req">*</span></label>
                    <input
                        type="number"
                        step="0.01"
                        min="0"
                        id="budget"
                        name="budget"
                        class="form-control mono <?= isset($errors['budget']) ? 'is-invalid' : '' ?>"
                        value="<?= esc($val('budget', '500000')) ?>"
                        required
                    >
                    <?php if (isset($errors['budget'])): ?>
                        <span class="field-error"><?= esc($errors['budget']) ?></span>
                    <?php endif; ?>
                </div>

                <div class="form-group is-full">
                    <label class="form-label" for="description">Description</label>
                    <textarea
                        id="description"
                        name="description"
                        class="form-control <?= isset($errors['description']) ? 'is-invalid' : '' ?>"
                        placeholder="Core responsibilities and scope of this department..."
                    ><?= esc($val('description')) ?></textarea>
                    <?php if (isset($errors['description'])): ?>
                        <span class="field-error"><?= esc($errors['description']) ?></span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="form-actions">
                <a href="<?= site_url('departments') ?>" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">
                    <?= $mode === 'edit' ? 'Save Changes' : 'Create Department' ?>
                </button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
