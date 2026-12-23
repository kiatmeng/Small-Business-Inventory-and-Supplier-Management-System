<div class="table-responsive">
    <table class="table align-middle text-nowrap mb-0">
        <thead class="table-light">
            <tr><th>SKU</th><th>Product Name</th><th>Quantity</th><th>Reorder Level</th><th>Status</th></tr>
        </thead>
        <tbody>
        <?php if (empty($lowStockProducts)): ?>
            <tr><td colspan="5" class="text-center text-secondary py-4">All products are above their reorder level.</td></tr>
        <?php endif; ?>
        <?php foreach ($lowStockProducts as $item): ?>
            <tr>
                <td><?= e($item['sku']) ?></td>
                <td><?= e($item['productName']) ?></td>
                <td class="text-danger fw-bold"><?= e($item['quantity']) ?></td>
                <td><?= e($item['reorderLevel']) ?></td>
                <td><span class="badge <?= $item['quantity'] == 0 ? 'text-bg-danger' : 'badge-out' ?>"><?= $item['quantity'] == 0 ? 'Out of Stock' : 'Low Stock' ?></span></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
