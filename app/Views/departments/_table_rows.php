<?php if (empty($departments)): ?>
    <tr>
        <td colspan="7">
            <div class="empty-state">
                <strong>No departments found</strong>
                Create a department or adjust your search query.
            </div>
        </td>
    </tr>
<?php else: ?>
    <?php foreach ($departments as $dept): ?>
        <tr>
            <td><span class="dept-code"><?= esc($dept['code']) ?></span></td>
            <td>
                <div style="font-weight: 600;"><?= esc($dept['name']) ?></div>
                <?php if (! empty($dept['description'])): ?>
                    <div style="font-size: 12px; color: var(--ink-muted); max-width: 320px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                        <?= esc($dept['description']) ?>
                    </div>
                <?php endif; ?>
            </td>
            <td><?= esc($dept['manager_name'] ?: '—') ?></td>
            <td style="color: var(--ink-secondary);"><?= esc($dept['location'] ?: '—') ?></td>
            <td style="text-align: right; font-weight: 600; font-variant-numeric: tabular-nums;">
                <?= esc((string) $dept['employee_count']) ?>
            </td>
            <td style="text-align: right;" class="mono">
                $<?= number_format((float) $dept['budget'], 0) ?>
            </td>
            <td style="text-align: right; white-space: nowrap;">
                <a href="<?= site_url('departments/' . $dept['id'] . '/edit') ?>" class="icon-btn" title="Edit department">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                </a>
                <button
                    type="button"
                    class="icon-btn is-danger"
                    title="Delete department"
                    data-delete-url="<?= site_url('departments/' . $dept['id'] . '/delete') ?>"
                    data-delete-name="<?= esc($dept['name']) ?>"
                >
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
                </button>
            </td>
        </tr>
    <?php endforeach; ?>
<?php endif; ?>
