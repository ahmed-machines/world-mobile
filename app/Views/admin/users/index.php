<div class="panel table-wrap">
    <h2 style="margin-top:0;"><?= e(__('registered_users')) ?></h2>
    <table class="data-table">
        <thead>
            <tr>
                <th><?= e(__('full_name')) ?></th>
                <th><?= e(__('email')) ?></th>
                <th><?= e(__('col_role')) ?></th>
                <th><?= e(__('admin_menu_orders')) ?></th>
                <th><?= e(__('col_spent')) ?></th>
                <th><?= e(__('col_status')) ?></th>
                <th><?= e(__('col_actions')) ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $u): ?>
                <tr>
                    <td><strong><?= e($u['full_name']) ?></strong></td>
                    <td><?= e($u['email']) ?></td>
                    <td><?= $u['role'] === 'admin' ? '<span class="badge badge-warning">' . e(__('admin_role_label')) . '</span>' : '<span class="badge badge-info">' . e(__('customer_role_label')) . '</span>' ?></td>
                    <td><?= (int) $u['orders_count'] ?></td>
                    <td><?= format_price($u['total_spent']) ?></td>
                    <td><?= (int) $u['is_active'] ? '<span class="badge badge-success">' . e(__('user_active')) . '</span>' : '<span class="badge badge-danger">' . e(__('user_disabled')) . '</span>' ?></td>
                    <td>
                        <?php if ((int) $u['id'] !== (int) ($authUser['id'] ?? 0)): ?>
                            <form action="<?= url('/admin/users/' . (int) $u['id'] . '/toggle') ?>" method="POST">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-outline btn-sm">
                                    <?= (int) $u['is_active'] ? e(__('disable_btn')) : e(__('enable_btn')) ?>
                                </button>
                            </form>
                        <?php else: ?>
                            <small style="color:var(--muted);"><?= e(__('current_account')) ?></small>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
