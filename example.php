<?php
// نمونه: php example.php (کلید در متغیر محیطی EHRAZINO_API_KEY)
require_once __DIR__ . '/ehrazino/services/shahkar.php';

$result = ehrazino_shahkar('0013542419', '09120000000');

if ($result['success']) {
    echo $result['data']['matched'] ? "تطابق دارد\n" : "تطابق ندارد\n";
} else {
    echo "خطا: {$result['code']}، {$result['message']}\n";
}
if ($result['billing'] !== null) {
    echo "کسر شد: {$result['billing']['amountRial']} ریال\n";
}
