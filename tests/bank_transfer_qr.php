<?php
declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__));
$_ENV['BANK_NAME'] = 'Test Bank';
$_ENV['BANK_ACCOUNT_NUMBER'] = '0123456789';
$_ENV['BANK_ACCOUNT_NAME'] = 'NGUYEN VAN A';
$_ENV['BANK_BIN'] = '970436';
require BASE_PATH . '/app/Config/config.php';
require BASE_PATH . '/app/Models/BankTransfer.php';

use App\Models\BankTransfer;

function checkQr(bool $condition, string $message): void
{
    if (!$condition) throw new RuntimeException($message);
}

$order = [
    'order_code' => 'SS-20261202-ABC123',
    'created_at' => '2026-12-02 09:30:00',
    'grand_total' => '1530000',
    'items' => [
        ['name_snapshot' => 'Giày đá bóng Thể Thao rất dài dành cho vận động viên'],
        ['name_snapshot' => 'Áo tập'],
    ],
];
$content = BankTransfer::transferContent($order);
checkQr(str_starts_with($content, 'SS20261202ABC123 02122026 GIAY DA BONG'), 'Reference must contain the order code, order date and unaccented product.');
checkQr((bool) preg_match('/^[A-Z0-9 ]+$/D', $content), 'The reference must not contain special characters.');
checkQr(strlen($content) <= 50 && str_ends_with($content, ' VA KHAC'), 'Multiple products must fit the bank reference length.');
$url = BankTransfer::qrUrl($order);
checkQr($url !== null && str_starts_with($url, 'https://img.vietqr.io/image/970436-0123456789-compact2.svg?'), 'The QR must use the configured bank and account.');
parse_str((string) parse_url($url, PHP_URL_QUERY), $params);
checkQr($params['amount'] === '1530000' && $params['addInfo'] === $content && $params['accountName'] === 'NGUYEN VAN A', 'QR parameters must match the saved order and recipient.');

$_ENV['BANK_BIN'] = 'invalid';
checkQr(BankTransfer::available() && BankTransfer::qrUrl($order) === null, 'A missing or invalid BIN must not disable existing transfer details.');
$_ENV['BANK_BIN'] = '970436';
$_ENV['BANK_ACCOUNT_NUMBER'] = 'ABC123456789';
$_ENV['BANK_QR_TEMPLATE'] = 'my_template1';
checkQr(str_starts_with((string) BankTransfer::qrUrl($order), 'https://img.vietqr.io/image/970436-ABC123456789-my_template1.svg?'), 'Alphanumeric account and configured template must be supported.');
$_ENV['BANK_QR_TEMPLATE'] = '../unsafe';
checkQr(BankTransfer::qrUrl($order) === null, 'An invalid template must not enter the image path.');
$_ENV['BANK_QR_TEMPLATE'] = 'compact2';
$_ENV['BANK_ACCOUNT_NUMBER'] = '../other';
checkQr(BankTransfer::qrUrl($order) === null, 'An invalid account must not enter the image path.');
$_ENV['BANK_ACCOUNT_NUMBER'] = str_repeat('1', 20);
checkQr(BankTransfer::qrUrl($order) === null, 'An account longer than 19 characters must be rejected.');
$_ENV['BANK_ACCOUNT_NUMBER'] = '0123456789';
$order['grand_total'] = '10000000000000';
checkQr(BankTransfer::qrUrl($order) === null, 'An amount longer than 13 digits must be rejected.');
$order['grand_total'] = '1000000000000';
checkQr(BankTransfer::qrUrl($order) !== null, 'A 13-digit amount must be accepted.');
$order['grand_total'] = 0;
checkQr(BankTransfer::qrUrl($order) === null, 'A zero amount must not produce a QR.');
echo "Bank transfer QR checks passed.\n";
