<?php
namespace App\Models;

class BankTransfer
{
    public static function details(): array
    {
        return [
            'bank' => (string) \App\Config\env('BANK_NAME', ''),
            'account' => (string) \App\Config\env('BANK_ACCOUNT_NUMBER', ''),
            'holder' => (string) \App\Config\env('BANK_ACCOUNT_NAME', ''),
        ];
    }

    public static function available(): bool
    {
        return !in_array('', self::details(), true);
    }

    /** A short, bank-friendly reference based on the saved order snapshot. */
    public static function transferContent(array $order): string
    {
        $code = preg_replace('/[^A-Za-z0-9]/', '', (string) ($order['order_code'] ?? '')) ?? '';
        $timestamp = strtotime((string) ($order['created_at'] ?? ''));
        $prefix = trim($code . ($timestamp === false ? '' : ' ' . date('dmY', $timestamp)));

        $items = $order['items'] ?? [];
        $name = (string) ($items[0]['name_snapshot'] ?? '');
        // Avoid depending on the host's iconv transliteration tables for Vietnamese.
        $name = preg_replace(
            ['/[^\S\r\n]+/u', '/[àáạảãâầấậẩẫăằắặẳẵ]/u', '/[ÀÁẠẢÃÂẦẤẬẨẪĂẰẮẶẲẴ]/u',
             '/[èéẹẻẽêềếệểễ]/u', '/[ÈÉẸẺẼÊỀẾỆỂỄ]/u', '/[ìíịỉĩ]/u', '/[ÌÍỊỈĨ]/u',
             '/[òóọỏõôồốộổỗơờớợởỡ]/u', '/[ÒÓỌỎÕÔỒỐỘỔỖƠỜỚỢỞỠ]/u',
             '/[ùúụủũưừứựửữ]/u', '/[ÙÚỤỦŨƯỪỨỰỬỮ]/u', '/[ỳýỵỷỹ]/u', '/[ỲÝỴỶỸ]/u',
             '/đ/u', '/Đ/u'],
            [' ', 'a', 'A', 'e', 'E', 'i', 'I', 'o', 'O', 'u', 'U', 'y', 'Y', 'd', 'D'],
            $name
        ) ?? '';
        $name = strtoupper(trim(preg_replace('/[^A-Za-z0-9]+/', ' ', $name) ?? ''));
        $name = preg_replace('/\s+/', ' ', $name) ?? '';
        $suffix = count($items) > 1 ? ' VA KHAC' : '';
        $remaining = max(0, 50 - strlen($prefix) - 1);
        if ($remaining === 0 || $name === '') return $prefix;
        if (strlen($suffix) >= $remaining) $suffix = '';
        $name = rtrim(substr($name, 0, $remaining - strlen($suffix)));
        return trim($prefix . ' ' . $name . $suffix);
    }

    /** Return a VietQR image URL only when the recipient and amount are usable. */
    public static function qrUrl(array $order): ?string
    {
        $bank = self::details();
        $bin = (string) \App\Config\env('BANK_BIN', '');
        $template = (string) \App\Config\env('BANK_QR_TEMPLATE', 'compact2');
        $amount = (string) ($order['grand_total'] ?? '');
        if (!self::available() || !preg_match('/^\d{6}$/D', $bin)
            || !preg_match('/^[A-Za-z0-9]{1,19}$/D', $bank['account'])
            || !preg_match('/^[A-Za-z0-9_]+$/D', $template)
            || !preg_match('/^\d{1,13}$/D', $amount) || ltrim($amount, '0') === '') {
            return null;
        }

        $query = http_build_query([
            'amount' => $amount,
            'addInfo' => self::transferContent($order),
            'accountName' => $bank['holder'],
        ], '', '&', PHP_QUERY_RFC3986);
        return 'https://img.vietqr.io/image/' . $bin . '-' . $bank['account'] . '-' . $template . '.svg?' . $query;
    }
}
