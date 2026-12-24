<?php /* 进出货记录的一格：需要 $column 和 $row */
if ($column === 'transactionID'): ?>
    TRX-<?= e(str_pad((string) $row['transactionID'], 6, '0', STR_PAD_LEFT)) ?>
<?php elseif ($column === 'transactionType'): $isIn = $row['transactionType'] === 'IN'; ?>
    <span class="badge <?= $isIn ? 'badge-in' : 'badge-out' ?>"><?= $isIn ? 'Stock In' : 'Stock Out' ?></span>
<?php elseif ($column === 'transactionDate'): ?>
    <?= e(date('M d, Y h:i A', strtotime($row['transactionDate']))) ?>
<?php else: ?>
    <?= e($row[$column]) ?>
<?php endif; ?>