<?= $this->extend('layouts/app') ?>

<?= $this->section('page_title') ?>Employees<?= $this->endSection() ?>

<?= $this->section('topbar_actions') ?>
<a href="<?= site_url('employees/create') ?>" class="btn btn-primary">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
    Add Employee
</a>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="panel">
    <div class="toolbar">
        <div class="search-box" id="employeeSearchBox">
            <svg class="search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            <input
                type="search"
                id="employeeSearchInput"
                class="search-input"
                value="<?= esc($filters['q']) ?>"
                placeholder="Search by name, email, ID, title, or department..."
                autocomplete="off"
            >
            <span class="search-spinner" aria-hidden="true"></span>
        </div>

        <select id="employeeDeptFilter" class="filter-select" aria-label="Filter by department">
            <option value="">All Departments</option>
            <?php foreach ($departments as $dept): ?>
                <option value="<?= esc((string) $dept['id']) ?>" <?= (string) $filters['department_id'] === (string) $dept['id'] ? 'selected' : '' ?>>
                    <?= esc($dept['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <select id="employeeStatusFilter" class="filter-select" aria-label="Filter by status">
            <option value="">All Statuses</option>
            <?php foreach (['Active', 'On Leave', 'Inactive'] as $st): ?>
                <option value="<?= esc($st) ?>" <?= $filters['status'] === $st ? 'selected' : '' ?>>
                    <?= esc($st) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <select id="employeeSortFilter" class="filter-select" aria-label="Sort employees">
            <option value="newest" <?= $filters['sort'] === 'newest' ? 'selected' : '' ?>>Newest first</option>
            <option value="name_asc" <?= $filters['sort'] === 'name_asc' ? 'selected' : '' ?>>Name (A–Z)</option>
            <option value="salary_desc" <?= $filters['sort'] === 'salary_desc' ? 'selected' : '' ?>>Highest salary</option>
            <option value="hire_asc" <?= $filters['sort'] === 'hire_asc' ? 'selected' : '' ?>>Longest tenure</option>
        </select>

        <button type="button" id="employeeResetBtn" class="btn btn-ghost btn-sm">Reset</button>
    </div>

    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Employee</th>
                    <th>Department</th>
                    <th>Role &amp; Type</th>
                    <th>Status</th>
                    <th style="text-align: right;">Salary</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody id="employeeTableBody" data-search-url="<?= site_url('employees/search') ?>">
                <?= view('employees/_table_rows', ['employees' => $employees]) ?>
            </tbody>
        </table>
    </div>

    <div class="table-footer">
        <span id="employeeResultCount"><?= count($employees) ?> employee<?= count($employees) === 1 ? '' : 's' ?> shown</span>
        <span>Live AJAX search enabled</span>
    </div>
</div>
<?= $this->endSection() ?>
