<?php
// این فایل را generate-sdks.ts ساخته است؛ دستی ویرایش نکنید.

require_once __DIR__ . '/../core.php';

/**
 * تطابق شماره حساب و نام
 *
 * POST /api/v1/account-name-match/
 *
 * @param string|null $bank بانک. شناسهٔ لاتین بانک از جدول «کد بانک‌ها»، مثل mellat. کد سه‌رقمی بانک در شبا (مثل 012) هم پذیرفته می‌شود.
 * @param string|null $bank_account شمارهٔ حساب. شماره حساب دقیقاً با همان قالبی که بانک داده؛ اگر خط تیره، اسلش یا نقطه دارد، همان‌طور بفرستید.
 * @param string|null $name نام. نام و نام خانوادگی به فارسی، دست‌کم سه حرف.
 * @param array $options api_key، timeout، idempotency_key (همه اختیاری)
 * @return array success، code، message، data، billing، request_id، http_status
 */
function ehrazino_account_name_match(string $bank, string $bank_account, string $name, array $options = []): array
{
    return ehrazino_request('POST', '/api/v1/account-name-match/', [
        'bank' => $bank,
        'bankAccount' => $bank_account,
        'name' => $name,
    ], [

    ], $options);
}
