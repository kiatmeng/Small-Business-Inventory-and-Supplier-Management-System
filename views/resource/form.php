<?php
$bodyClass = 'app';
require __DIR__ . '/../layouts/header.php';
require __DIR__ . '/../layouts/sidebar.php';
?>
<div class="main">
    <?php require __DIR__ . '/../layouts/topbar.php'; ?>
    <main class="p-3 p-lg-4">
        <div class="card form-card"><div class="card-body">
            <?php if ($errors): ?>
                <div class="alert alert-danger" role="alert">Nothing was saved. Please fix the fields below.</div>
            <?php endif; ?>
            <form method="post" class="needs-validation" novalidate
                  action="index.php?page=<?= e($page) ?>&amp;action=<?= $isEdit ? 'edit' : 'create' ?>"
                  <?php if (isset($config['stock'])): ?>data-stock="<?= e(json_encode($config['stock'])) ?>"<?php endif; ?>>
                <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                <?php if ($isEdit): ?><input type="hidden" name="id" value="<?= e($record[$config['key']]) ?>"><?php endif; ?>

                <?php foreach ($config['fields'] as $name => $field): ?>
                    <?php
                    [$label, $type, $required] = $field;
                    $value = $record[$name] ?? '';
                    if ($type === 'password') {
                        $value = '';
                        $required = !$isEdit;   // 编辑时留空 = 不改密码
                    }
                    $req = $required ? 'required' : '';
                    $invalid = isset($errors[$name]) ? 'is-invalid' : '';
                    ?>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="<?= $name ?>"><?= e($label) ?></label>
                        <?php if ($type === 'select'): ?>
                            <select class="form-select <?= $invalid ?>" id="<?= $name ?>" name="<?= $name ?>" <?= $req ?>>
                                <option value="">Choose...</option>
                                <?php foreach ($field[3] as $key => $text): ?>
                                    <option value="<?= e($key) ?>" <?= (string) $key === (string) $value ? 'selected' : '' ?>><?= e($text) ?></option>
                                <?php endforeach; ?>
                            </select>
                        <?php elseif ($type === 'textarea'): ?>
                            <textarea class="form-control <?= $invalid ?>" id="<?= $name ?>" name="<?= $name ?>" rows="3" <?= $req ?>><?= e($value) ?></textarea>
                        <?php else: ?>
                            <input class="form-control <?= $invalid ?>" id="<?= $name ?>" name="<?= $name ?>" value="<?= e($value) ?>" <?= $req ?>
                                <?php if ($type === 'money'): ?>type="number" min="0" step="0.01"
                                <?php elseif ($type === 'number'): ?>type="number" min="0" step="1"
                                <?php elseif ($type === 'positive'): ?>type="number" min="1" step="1"
                                <?php elseif ($type === 'password'): ?>type="password" minlength="8" autocomplete="new-password"
                                <?php else: ?>type="<?= $type ?>"<?php endif; ?>>
                        <?php endif; ?>
                        <div class="invalid-feedback"><?= e($errors[$name] ?? 'Please enter a valid ' . strtolower($label) . '.') ?></div>
                    </div>
                <?php endforeach; ?>

                <button type="submit" class="btn btn-primary">Save</button>
                <a class="btn btn-light border" href="index.php?page=<?= e($page) ?>">Cancel</a>
            </form>
        </div></div>
    </main>
</div>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
