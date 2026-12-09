<?= $this->extend('layouts/app') ?>

<?= $this->section('page_title') ?>Overview<?= $this->endSection() ?>

<?= $this->section('topbar_actions') ?>
<a href="<?= site_url('employees/create') ?>" class="btn btn-primary">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
    Add Employee
</a>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="metrics-grid">
    <div class="metric-card">
        <div class="metric-label">Total Headcount</div>
        <div class="metric-value"><?= esc((string) $stats['total_employees']) ?></div>
        <div class="metric-note">Across <?= esc((string) count($departments)) ?> active departments</div>
    </div>

    <div class="metric-card">
        <div class="metric-label">Active Staff</div>
        <div class="metric-value"><?= esc((string) $stats['active_count']) ?></div>
        <div class="metric-note"><?= esc((string) $stats['on_leave_count']) ?> currently on leave</div>
    </div>

    <div class="metric-card">
        <div class="metric-label">Departments</div>
        <div class="metric-value"><?= esc((string) count($departments)) ?></div>
        <div class="metric-note"><a href="<?= site_url('departments') ?>" style="color: var(--accent); font-weight: 600;">Manage structure &rarr;</a></div>
    </div>

    <div class="metric-card">
        <div class="metric-label">Annual Payroll</div>
        <div class="metric-value">$<?= number_format($stats['annual_payroll'], 0) ?></div>
        <div class="metric-note">Active &amp; on-leave compensation</div>
    </div>
</div>

<div class="dashboard-split">
    <section class="panel">
        <div class="panel-header">
            <h2 class="panel-title">Recent Directory Additions</h2>
            <a href="<?= site_url('employees') ?>" class="btn btn-secondary btn-sm">View all</a>
        </div>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Department</th>
                        <th>Role</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($recentHires)): ?>
                        <tr>
                            <td colspan="4" class="empty-state">No employees recorded yet.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($recentHires as $emp): ?>
                            <?php
                            $initials = strtoupper(($emp['first_name'][0] ?? '') . ($emp['last_name'][0] ?? ''));
                            $badgeClass = match ($emp['status']) {
                                'Active'   => 'badge-active',
                                'On Leave' => 'badge-leave',
                                default    => 'badge-inactive',
                            };
                            ?>
                            <tr>
                                <td>
                                    <div class="person-cell">
                                        <div class="avatar-circle"><?= esc($initials) ?></div>
                                        <div>
                                            <a href="<?= site_url('employees/' . $emp['id']) ?>" class="person-name">
                                                <?= esc($emp['first_name'] . ' ' . $emp['last_name']) ?>
                                            </a>
                                            <span class="person-email mono"><?= esc($emp['employee_code']) ?></span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <?php if (! empty($emp['department_name'])): ?>
                                        <span class="dept-pill">
                                            <span class="dept-code"><?= esc($emp['department_code']) ?></span>
                                            <?= esc($emp['department_name']) ?>
                                        </span>
                                    <?php else: ?>
                                        <span style="color: var(--ink-faint);">Unassigned</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= esc($emp['job_title']) ?></td>
                                <td>
                                    <span class="badge <?= $badgeClass ?>">
                                        <span class="badge-dot"></span>
                                        <?= esc($emp['status']) ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <section class="panel">
        <div class="panel-header">
            <h2 class="panel-title">Department Breakdown</h2>
            <a href="<?= site_url('departments/create') ?>" class="btn btn-secondary btn-sm">New</a>
        </div>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Department</th>
                        <th style="text-align: right;">Staff</th>
                        <th style="text-align: right;">Payroll</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($departments)): ?>
                        <tr>
                            <td colspan="3" class="empty-state">No departments created yet.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($departments as $dept): ?>
                            <tr>
                                <td>
                                    <div style="font-weight: 600;"><?= esc($dept['name']) ?></div>
                                    <div class="mono" style="color: var(--ink-muted);"><?= esc($dept['code']) ?></div>
                                </td>
                                <td style="text-align: right; font-weight: 600; font-variant-numeric: tabular-nums;">
                                    <?= esc((string) $dept['employee_count']) ?>
                                </td>
                                <td style="text-align: right; font-variant-numeric: tabular-nums;" class="mono">
                                    $<?= number_format((float) $dept['total_salary'], 0) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
<?= $this->endSection() ?>
