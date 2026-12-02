<?php
/**
 * Admin Dashboard.
 * Variables: $stats, $recentOrders
 */
$statusMap = [
    'pending'   => 'Chờ xác nhận',
    'confirmed' => 'Đã xác nhận',
    'shipping'  => 'Đang giao',
    'delivered' => 'Đã giao',
    'cancelled' => 'Đã hủy',
];
?>
<h1>Dashboard</h1>

<div class="stat-grid">
    <div class="stat-card">
        <div class="stat-value"><?= number_format((int)($stats['total_orders'] ?? 0)) ?></div>
        <div class="stat-label">Tổng đơn hàng</div>
    </div>
    <div class="stat-card">
        <div class="stat-value" style="color:var(--color-sale);"><?= (int)($stats['pending_orders'] ?? 0) ?></div>
        <div class="stat-label">Chờ xác nhận</div>
    </div>
    <div class="stat-card">
        <div class="stat-value"><?= number_format((int)($stats['total_revenue'] ?? 0), 0, ',', '.') ?> ₫</div>
        <div class="stat-label">Doanh thu đã thanh toán</div>
    </div>
    <div class="stat-card">
        <div class="stat-value"><?= (int)($stats['total_products'] ?? 0) ?></div>
        <div class="stat-label">Sản phẩm</div>
    </div>
    <div class="stat-card">
        <div class="stat-value"><?= (int)($stats['total_users'] ?? 0) ?></div>
        <div class="stat-label">Khách hàng</div>
    </div>
    <div class="stat-card">
        <div class="stat-value" style="color:<?= ((int)($stats['low_stock'] ?? 0) > 0) ? 'var(--color-sale)' : 'var(--color-success)' ?>;">
            <?= (int)($stats['low_stock'] ?? 0) ?>
        </div>
        <div class="stat-label">Sắp hết hàng</div>
    </div>
</div>

<section class="sales-chart" aria-labelledby="sales-chart-title">
    <h2 id="sales-chart-title">Doanh thu 30 ngày gần đây</h2>
    <p>Đơn đã thanh toán, theo ngày đặt hàng; bao gồm phí vận chuyển và không tính đơn đã hủy.</p>
    <?php
    $maxSales = max(4, ...array_column($sales, 'amount'));
    $chartPoints = [];
    $lastIndex = count($sales) - 1;
    foreach ($sales as $index => $day) {
        $chartPoints[] = [
            'x' => 160 + ($lastIndex > 0 ? $index / $lastIndex * 810 : 0),
            'y' => 230 - $day['amount'] / $maxSales * 200,
        ];
    }
    ?>
    <div class="sales-chart-viewport">
        <svg class="sales-chart-graph" viewBox="0 0 1000 285" role="img" aria-label="Đồ thị doanh thu theo ngày đặt hàng trong 30 ngày gần đây. Xem bảng số liệu từng ngày bên dưới.">
            <text x="150" y="16" class="sales-chart-unit" text-anchor="end">Doanh thu (₫)</text>
            <?php for ($tick = 0; $tick <= 4; $tick++):
                $y = 230 - $tick * 50;
            ?>
                <line class="sales-chart-grid" x1="160" y1="<?= $y ?>" x2="970" y2="<?= $y ?>"></line>
                <text class="sales-chart-label" x="150" y="<?= $y + 4 ?>" text-anchor="end"><?= number_format($maxSales * $tick / 4, 0, ',', '.') ?></text>
            <?php endfor; ?>
            <polyline class="sales-chart-line" points="<?php foreach ($chartPoints as $point): ?><?= round($point['x'], 2) ?>,<?= round($point['y'], 2) ?> <?php endforeach; ?>"></polyline>
            <?php foreach ($sales as $index => $day): ?>
                <circle class="sales-chart-point" cx="<?= round($chartPoints[$index]['x'], 2) ?>" cy="<?= round($chartPoints[$index]['y'], 2) ?>" r="4">
                    <title><?= date('d/m/Y', strtotime($day['date'])) ?>: <?= number_format($day['amount'], 0, ',', '.') ?> ₫</title>
                </circle>
                <?php if ($index % 5 === 0 || $index === $lastIndex): ?>
                    <text class="sales-chart-label" x="<?= round($chartPoints[$index]['x'], 2) ?>" y="252" text-anchor="middle"><?= date('d/m', strtotime($day['date'])) ?></text>
                <?php endif; ?>
            <?php endforeach; ?>
            <text class="sales-chart-unit" x="970" y="278" text-anchor="end">Ngày đặt hàng</text>
        </svg>
    </div>
    <details><summary>Xem số liệu từng ngày</summary><table class="data-table"><thead><tr><th>Ngày đặt</th><th>Doanh thu</th></tr></thead><tbody>
        <?php foreach (array_reverse($sales) as $day): ?><tr><td><?= date('d/m/Y', strtotime($day['date'])) ?></td><td><?= number_format($day['amount'], 0, ',', '.') ?> ₫</td></tr><?php endforeach; ?>
    </tbody></table></details>
</section>

<h2 style="margin-bottom:var(--space-lg);">Đơn hàng gần đây</h2>

<?php if (empty($recentOrders)): ?>
    <div class="empty-state"><p>Chưa có đơn hàng nào.</p></div>
<?php else: ?>
    <table class="data-table">
        <thead>
            <tr>
                <th>Mã đơn</th>
                <th>Khách hàng</th>
                <th>Tổng tiền</th>
                <th>Trạng thái</th>
                <th>Ngày tạo</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($recentOrders as $o): ?>
            <tr>
                <td style="font-weight:500;"><?= htmlspecialchars($o['order_code'] ?? '') ?></td>
                <td><?= htmlspecialchars($o['customer_name'] ?? '') ?></td>
                <td><?= number_format((int)($o['grand_total'] ?? 0), 0, ',', '.') ?> ₫</td>
                <td>
                    <span class="badge badge-<?= htmlspecialchars($o['order_status'] ?? 'pending') ?>">
                        <?= $statusMap[$o['order_status'] ?? 'pending'] ?? $o['order_status'] ?>
                    </span>
                </td>
                <td><?= date('d/m/Y H:i', strtotime($o['created_at'] ?? 'now')) ?></td>
                <td><a href="/admin/orders/<?= (int)$o['id'] ?>" class="btn btn-sm btn-outline">Xem</a></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

