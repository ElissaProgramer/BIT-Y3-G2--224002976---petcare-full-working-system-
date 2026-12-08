<?php
require_role('admin');
$pageTitle = 'Activity Log - ' . SITE_NAME;
$entries = ActivityLog::recent(200);
require INCLUDES_PATH . '/header.php';
?>
<section class="section">
    <div class="container">
        <header class="page-head"><div><h1>Activity Log</h1><p class="text-muted">Recent admin and staff actions. Showing up to 200 entries.</p></div></header>
        <div class="panel">
            <?php if (!$entries): ?><p class="text-muted">No recorded actions yet.</p>
            <?php else: ?><div class="table-wrap"><table class="table"><thead><tr><th>Time</th><th>User</th><th>Role</th><th>Action</th><th>Details</th><th>IP</th></tr></thead><tbody>
                <?php foreach ($entries as $entry): ?><tr>
                    <td><?= htmlspecialchars((string) ($entry['timestamp'] ?? '')) ?></td>
                    <td><?= htmlspecialchars((string) ($entry['user_name'] ?? '')) ?><?php if (!empty($entry['user_id'])): ?> #<?= (int) $entry['user_id'] ?><?php endif; ?></td>
                    <td><?= htmlspecialchars(ucfirst((string) ($entry['role'] ?? ''))) ?></td>
                    <td><?= htmlspecialchars((string) ($entry['action'] ?? '')) ?></td>
                    <td><?= htmlspecialchars((string) ($entry['detail'] ?? '')) ?></td>
                    <td><?= htmlspecialchars((string) ($entry['ip'] ?? '')) ?></td>
                </tr><?php endforeach; ?>
            </tbody></table></div><?php endif; ?>
        </div>
    </div>
</section>
<?php require INCLUDES_PATH . '/footer.php'; ?>
