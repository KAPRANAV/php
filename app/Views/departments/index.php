<?= $this->extend('layouts/app') ?>

<?= $this->section('page_title') ?>Departments<?= $this->endSection() ?>

<?= $this->section('topbar_actions') ?>
<a href="<?= site_url('departments/create') ?>" class="btn btn-primary">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
    New Department
</a>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="panel">
    <div class="toolbar">
        <div class="search-box" id="departmentSearchBox">
            <svg class="search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            <input
                type="search"
                id="departmentSearchInput"
                class="search-input"
                value="<?= esc($search) ?>"
                placeholder="Search departments by name, code, lead, or location..."
                autocomplete="off"
            >
            <span class="search-spinner" aria-hidden="true"></span>
        </div>
    </div>

    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Department</th>
                    <th>Lead</th>
                    <th>Location</th>
                    <th style="text-align: right;">Headcount</th>
                    <th style="text-align: right;">Annual Budget</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody id="departmentTableBody" data-search-url="<?= site_url('departments/search') ?>">
                <?= view('departments/_table_rows', ['departments' => $departments]) ?>
            </tbody>
        </table>
    </div>

    <div class="table-footer">
        <span id="departmentResultCount"><?= count($departments) ?> department<?= count($departments) === 1 ? '' : 's' ?> shown</span>
        <span>Departments with assigned staff cannot be deleted</span>
    </div>
</div>
<?= $this->endSection() ?>
