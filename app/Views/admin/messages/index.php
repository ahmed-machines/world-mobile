<div class="panel table-wrap">
    <h2 style="margin-top:0;"><?= e(__('customer_messages')) ?></h2>
    <?php if (empty($messages)): ?>
        <p style="color:var(--muted);"><?= e(__('no_messages')) ?></p>
    <?php else: ?>
        <table class="data-table">
            <thead><tr><th><?= e(__('col_sender')) ?></th><th><?= e(__('subject')) ?></th><th><?= e(__('message_label')) ?></th><th><?= e(__('col_status')) ?></th><th><?= e(__('col_actions')) ?></th></tr></thead>
            <tbody>
                <?php foreach ($messages as $m): ?>
                    <tr>
                        <td>
                            <strong><?= e($m['name']) ?></strong>
                            <div style="font-size:.8rem; color:var(--muted);"><?= e($m['email']) ?></div>
                        </td>
                        <td><?= e($m['subject']) ?></td>
                        <td style="max-width:360px;"><?= e($m['message']) ?></td>
                        <td><?= (int) $m['is_read'] ? '<span class="badge badge-secondary">' . e(__('msg_read')) . '</span>' : '<span class="badge badge-warning">' . e(__('msg_new')) . '</span>' ?></td>
                        <td>
                            <div style="display:flex; gap:6px;">
                                <?php if (!(int) $m['is_read']): ?>
                                    <form action="<?= url('/admin/messages/' . (int) $m['id'] . '/read') ?>" method="POST">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-outline btn-sm"><?= e(__('mark_read_btn')) ?></button>
                                    </form>
                                <?php endif; ?>
                                <form action="<?= url('/admin/messages/' . (int) $m['id'] . '/delete') ?>" method="POST" onsubmit="return confirm('<?= e(__('confirm_delete_msg')) ?>');">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-danger btn-sm"><?= e(__('delete_btn')) ?></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
