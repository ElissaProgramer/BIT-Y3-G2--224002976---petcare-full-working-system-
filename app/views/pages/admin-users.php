<?php
require_role('admin');

$users = User::findAllWithOwners();
$activeAdminCount = User::countActiveAdmins();
$currentUserId = (int) current_user()['user_id'];

$pageTitle = 'Users — ' . SITE_NAME;
$pageScripts = ['admin-search.js'];
require INCLUDES_PATH . '/header.php';
?>
<section class="section">
    <div class="container">
        <header class="page-head">
            <div><h1>Manage Users</h1><p class="text-muted">View accounts and control who can sign in.</p></div>
            <a href="<?= BASE_URL ?>/dashboard.php" class="btn btn--ghost">Back to dashboard</a>
        </header>
        <div class="table-wrap">
            <label for="adminSearch">Search users by name, email, or phone</label>
            <input id="adminSearch" type="search" data-admin-search data-search-type="users" autocomplete="off">
            <p data-search-status role="status" aria-live="polite"></p>
            <table class="table">
                <thead><tr><th>User</th><th>Contact</th><th>Role</th><th>Created</th><th>Status</th><th>Action</th></tr></thead>
                <tbody>
                <?php if (!$users): ?>
                    <tr><td colspan="6" class="table__empty">There are no user accounts.</td></tr>
                <?php else: foreach ($users as $account): ?>
                    <tr data-search-id="<?= (int) $account['user_id'] ?>">
                        <td><strong><?= htmlspecialchars($account['username']) ?></strong><br><small class="text-muted">#<?= (int) $account['user_id'] ?></small></td>
                        <td><?= htmlspecialchars($account['email']) ?><?php if ($account['role'] === 'owner' && $account['owner_name']): ?><br><small class="text-muted"><?= htmlspecialchars($account['owner_name']) ?> · <?= htmlspecialchars($account['owner_phone']) ?></small><?php endif; ?></td>
                        <td><?= htmlspecialchars(ucfirst($account['role'])) ?></td>
                        <td><?= date('M j, Y', strtotime($account['created_at'])) ?></td>
                        <td><span class="badge badge--<?= $account['is_active'] ? 'success' : 'muted' ?>"><?= $account['is_active'] ? 'Active' : 'Deactivated' ?></span></td>
                        <td>
                            <?php if ((int) $account['user_id'] === $currentUserId): ?>
                                <span class="text-muted">Current account</span>
                            <?php elseif ($account['role'] === 'admin' && $account['is_active'] && $activeAdminCount <= 1): ?>
                                <span class="text-muted">Last active admin</span>
                            <?php else: ?>
                                <form method="post" action="<?= BASE_URL ?>/user-action.php" onsubmit="return confirm('<?= $account['is_active'] ? 'Deactivate' : 'Reactivate' ?> this account?');">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="user_id" value="<?= (int) $account['user_id'] ?>">
                                    <input type="hidden" name="active" value="<?= $account['is_active'] ? '0' : '1' ?>">
                                    <button type="submit" class="btn btn--sm <?= $account['is_active'] ? 'btn--danger' : 'btn--primary' ?>"><?= $account['is_active'] ? 'Deactivate' : 'Activate' ?></button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
<?php require INCLUDES_PATH . '/footer.php'; ?>
