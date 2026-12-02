<?php
declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__));
$_ENV['BANK_NAME'] = 'Test Bank';
$_ENV['BANK_ACCOUNT_NUMBER'] = '0123456789';
$_ENV['BANK_ACCOUNT_NAME'] = 'TEST ACCOUNT';
$_ENV['BANK_BIN'] = '970436';
require BASE_PATH . '/app/Config/config.php';
require BASE_PATH . '/app/Models/BankTransfer.php';

function renderTransfer(array $order): string
{
    ob_start();
    require BASE_PATH . '/app/Views/shop/bank-transfer.php';
    return ob_get_clean();
}

function checkView(bool $condition, string $message): void
{
    if (!$condition) throw new RuntimeException($message);
}

$order = [
    'payment_method' => 'bank_transfer', 'payment_status' => 'unpaid', 'order_status' => 'pending',
    'order_code' => 'SS-20261202-ABC123', 'created_at' => '2026-12-02 09:30:00',
    'grand_total' => '130000', 'items' => [['name_snapshot' => 'Giày thể thao']],
];
$html = renderTransfer($order);
checkView(str_contains($html, 'img.vietqr.io/image/') && str_contains($html, '130.000 ₫'), 'Unpaid order must show QR and total.');
checkView(str_contains($html, htmlspecialchars(\App\Models\BankTransfer::transferContent($order), ENT_QUOTES, 'UTF-8')), 'The displayed reference must match the QR reference.');
foreach (['paid' => 'payment_status', 'cancelled' => 'order_status'] as $status => $field) {
    $closedOrder = $order;
    $closedOrder[$field] = $status;
    checkView(!str_contains(renderTransfer($closedOrder), 'img.vietqr.io/image/'), 'Closed orders must not show a payment QR.');
}
$_ENV['BANK_BIN'] = '';
$html = renderTransfer($order);
checkView(!str_contains($html, 'img.vietqr.io/image/') && str_contains($html, '0123456789'), 'Manual payment details must remain available without a QR.');
echo "Bank transfer view checks passed.\n";
