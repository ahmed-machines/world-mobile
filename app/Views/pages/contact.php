<section class="section">
    <div class="container">
        <div class="auth-wrap" style="max-width: 620px;">
            <div class="panel">
                <h1 style="margin-top: 0;"><?= e(__('contact_title')) ?></h1>
                <p style="color: var(--muted);"><?= e(__('contact_sub')) ?></p>

                <form action="<?= url('/contact') ?>" method="POST">
                    <?= csrf_field() ?>
                    <div class="form-group">
                        <label class="form-label" for="name"><?= e(__('full_name')) ?></label>
                        <input type="text" id="name" name="name" class="form-control" value="<?= old('name', $authUser['full_name'] ?? '') ?>" required>
                        <?php if (!empty($errors['name'])): ?><div class="field-error"><?= e($errors['name']) ?></div><?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="email"><?= e(__('email')) ?></label>
                        <input type="email" id="email" name="email" class="form-control" value="<?= old('email', $authUser['email'] ?? '') ?>" required>
                        <?php if (!empty($errors['email'])): ?><div class="field-error"><?= e($errors['email']) ?></div><?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="subject"><?= e(__('subject')) ?></label>
                        <input type="text" id="subject" name="subject" class="form-control" value="<?= old('subject') ?>" required>
                        <?php if (!empty($errors['subject'])): ?><div class="field-error"><?= e($errors['subject']) ?></div><?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="message"><?= e(__('message_label')) ?></label>
                        <textarea id="message" name="message" rows="5" class="form-control" required><?= old('message') ?></textarea>
                        <?php if (!empty($errors['message'])): ?><div class="field-error"><?= e($errors['message']) ?></div><?php endif; ?>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block"><?= e(__('send_message_btn')) ?></button>
                </form>
            </div>
        </div>
    </div>
</section>
