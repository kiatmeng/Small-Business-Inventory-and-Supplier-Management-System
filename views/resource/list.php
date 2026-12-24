<?php
$bodyClass = 'app';
require __DIR__ . '/../layouts/header.php';
require __DIR__ . '/../layouts/sidebar.php';

$canAdd    = $page === 'transactions' || is_admin();
$canEdit   = $page !== 'transactions' && is_admin();
$canDelete = $canEdit && $page !== 'users';
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<div class="main">
    <?php require __DIR__ . '/../layouts/topbar.php'; ?>
    <main class="p-3 p-lg-4">
        <?php if ($flash): ?>
            <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show" role="alert">
                <?= e($flash['message']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="card"><div class="card-body">
            <div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
                <input type="search" class="form-control table-search" data-table="#list"
                       placeholder="Search <?= e(strtolower($config['title'])) ?>..." aria-label="Search">
                <?php if ($canAdd): ?>
                    <a class="btn btn-primary" href="index.php?page=<?= e($page) ?>&amp;action=create">
                        <i class="bi bi-plus-lg"></i> Add <?= e($config['singular']) ?>
                    </a>
                <?php endif; ?>
            </div>

            <div class="table-responsive">
                <table class="table align-middle text-nowrap mb-0" id="list">
                    <thead class="table-light">
                        <tr>
                            <?php foreach ($config['columns'] as $label): ?><th><?= e($label) ?></th><?php endforeach; ?>
                            <?php if ($canEdit): ?><th class="text-end">Actions</th><?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (empty($config['rows'])): ?>
                        <tr><td colspan="8" class="text-center text-secondary py-4">No records yet.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($config['rows'] as $row): ?>
                        <tr>
                            <?php foreach ($config['columns'] as $column => $label): ?>
                                <td>
                                    <?php if ($page === 'transactions'): ?>
                                        <?php require __DIR__ . '/../partials/transaction_cells.php'; ?>
                                    <?php elseif (isset($config['lookup'][$column])): ?>
                                        <?= e($config['lookup'][$column][$row[$column]] ?? '-') ?>
                                    <?php elseif ($column === 'price'): ?>
                                        <?= e(number_format($row[$column], 2)) ?>
                                    <?php elseif ($column === 'quantity' && $row['quantity'] <= $row['reorderLevel']): ?>
                                        <span class="text-danger fw-bold"><?= e($row[$column]) ?></span>
                                    <?php else: ?>
                                        <?= e($row[$column]) ?>
                                    <?php endif; ?>
                                </td>
                            <?php endforeach; ?>
                            <?php if ($canEdit): ?>
                                <td class="text-end">
                                    <a class="btn btn-sm btn-outline-primary" aria-label="Edit"
                                       href="index.php?page=<?= e($page) ?>&amp;action=edit&amp;id=<?= e($row[$config['key']]) ?>"><i class="bi bi-pencil"></i></a>
                                    <?php if ($canDelete): ?>
                                        <button type="button" class="btn btn-sm btn-outline-danger" aria-label="Delete"
                                                data-bs-toggle="modal" data-bs-target="#deleteModal"
                                                data-id="<?= e($row[$config['key']]) ?>"><i class="bi bi-trash"></i></button>
                                    <?php endif; ?>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div></div>
    </main>
</div>

<?php if ($canDelete): ?>
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" method="post" action="index.php?page=<?= e($page) ?>&amp;action=delete">
            <div class="modal-header"><h2 class="modal-title h5" id="deleteTitle">Delete <?= e($config['singular']) ?></h2></div>
            <div class="modal-body">Are you sure? This cannot be undone.</div>
            <div class="modal-footer">
                <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="id" id="deleteId">
                <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-danger">Delete</button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
