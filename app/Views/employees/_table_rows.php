<?php if (empty($employees)): ?>
    <tr>
        <td colspan="7">
            <div class="empty-state">
                <strong>No matching employees found</strong>
                Try adjusting your search query or clearing the department and status filters.
            </div>
        </td>
    </tr>
<?php else: ?>
    <?php foreach ($employees as $emp): ?>
        <?php
        $initials = strtoupper(($emp['first_name'][0] ?? '') . ($emp['last_name'][0] ?? ''));
        $badgeClass = match ($emp['status']) {
            'Active'   => 'badge-active',
            'On Leave' => 'badge-leave',
            default    => 'badge-inactive',
        };
        $fullName = $emp['first_name'] . ' ' . $emp['last_name'];
        ?>
        <tr>
            <td class="mono" style="color: var(--ink-muted);"><?= esc($emp['employee_code']) ?></td>
            <td>
                <div class="person-cell">
                    <div class="avatar-circle"><?= esc($initials) ?></div>
                    <div>
                        <a href="<?= site_url('employees/' . $emp['id']) ?>" class="person-name">
                            <?= esc($fullName) ?>
                        </a>
                        <span class="person-email"><?= esc($emp['email']) ?></span>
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
            <td>
                <div style="font-weight: 500;"><?= esc($emp['job_title']) ?></div>
                <div style="font-size: 12px; color: var(--ink-muted);"><?= esc($emp['employment_type']) ?></div>
            </td>
            <td>
                <span class="badge <?= $badgeClass ?>">
                    <span class="badge-dot"></span>
                    <?= esc($emp['status']) ?>
                </span>
            </td>
            <td style="text-align: right;" class="mono">
                $<?= number_format((float) $emp['salary'], 0) ?>
            </td>
            <td style="text-align: right; white-space: nowrap;">
                <a href="<?= site_url('employees/' . $emp['id']) ?>" class="icon-btn" title="View profile">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                </a>
                <a href="<?= site_url('employees/' . $emp['id'] . '/edit') ?>" class="icon-btn" title="Edit employee">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                </a>
                <button
                    type="button"
                    class="icon-btn is-danger"
                    title="Delete employee"
                    data-delete-url="<?= site_url('employees/' . $emp['id'] . '/delete') ?>"
                    data-delete-name="<?= esc($fullName) ?>"
                >
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
                </button>
            </td>
        </tr>
    <?php endforeach; ?>
<?php endif; ?>
