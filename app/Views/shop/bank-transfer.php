<?php if (($order['payment_method'] ?? '') === 'bank_transfer'): ?>
<div style="text-align:left;padding:var(--space-lg);margin:var(--space-lg) 0;background:var(--color-soft-cloud);">
    <h2>Thanh toán chuyển khoản</h2>
    <?php if (($order['payment_status'] ?? '') === 'paid'): ?>
        <p>Đã xác nhận thanh toán.</p>
    <?php elseif (($order['order_status'] ?? '') === 'cancelled'): ?>
        <p>Đơn hàng đã hủy.</p>
    <?php elseif (\App\Models\BankTransfer::available()):
        $bank = \App\Models\BankTransfer::details();
        $transferContent = \App\Models\BankTransfer::transferContent($order);
        $qrUrl = \App\Models\BankTransfer::qrUrl($order);
    ?>
        <div style="display:flex;gap:var(--space-xl);align-items:flex-start;flex-wrap:wrap;margin-top:var(--space-lg);">
            <?php if ($qrUrl): ?>
            <div style="flex:0 1 240px;max-width:240px;">
                <img src="<?= htmlspecialchars($qrUrl, ENT_QUOTES, 'UTF-8') ?>" alt="Mã QR chuyển khoản cho đơn hàng <?= htmlspecialchars($order['order_code'] ?? '', ENT_QUOTES, 'UTF-8') ?>" style="display:block;width:100%;height:auto;background:#fff;">
                <p style="font-size:14px;color:var(--color-mute);">Quét mã bằng ứng dụng ngân hàng để chuyển khoản.</p>
            </div>
            <?php endif; ?>
            <div style="flex:1 1 240px;min-width:0;overflow-wrap:anywhere;">
                <p>Ngân hàng: <strong><?= htmlspecialchars($bank['bank'], ENT_QUOTES, 'UTF-8') ?></strong></p>
                <p>Số tài khoản: <strong><?= htmlspecialchars($bank['account'], ENT_QUOTES, 'UTF-8') ?></strong></p>
                <p>Chủ tài khoản: <strong><?= htmlspecialchars($bank['holder'], ENT_QUOTES, 'UTF-8') ?></strong></p>
                <p>Số tiền: <strong><?= number_format((int)$order['grand_total'], 0, ',', '.') ?> ₫</strong></p>
                <p>Nội dung chuyển khoản: <strong><?= htmlspecialchars($transferContent, ENT_QUOTES, 'UTF-8') ?></strong></p>
                <?php if (!$qrUrl): ?>
                <p>Vui lòng chuyển khoản theo thông tin trên.</p>
                <?php endif; ?>
                <p>Trạng thái: Chờ cửa hàng xác nhận đã nhận tiền.</p>
            </div>
        </div>
    <?php else: ?>
        <p>Thông tin chuyển khoản chưa khả dụng. Vui lòng liên hệ cửa hàng.</p>
    <?php endif; ?>
</div>
<?php endif; ?>
