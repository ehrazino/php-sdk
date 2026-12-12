<?php
// این فایل را generate-sdks.ts ساخته است؛ دستی ویرایش نکنید.

require_once __DIR__ . '/../core.php';

/**
 * تبدیل حساب به شبا
 *
 * POST /api/v1/account-to-iban/
 *
 * @param string|null $bank_account شمارهٔ حساب. شماره حساب دقیقاً با همان قالبی که بانک داده؛ اگر خط تیره، اسلش یا نقطه دارد، همان‌طور بفرستید.
 * @param string|null $bank بانک. شناسهٔ لاتین بانک از جدول «کد بانک‌ها»، مثل mellat. کد سه‌رقمی بانک در شبا (مثل 012) هم پذیرفته می‌شود.
 * @param array $options api_key، timeout، idempotency_key (همه اختیاری)
 * @return array success، code، message، data، billing، request_id، http_status
 */
function ehrazino_account_to_iban(string $bank_account, string $bank, array $options = []): array
{
    return ehrazino_request('POST', '/api/v1/account-to-iban/', [
        'bankAccount' => $bank_account,
        'bank' => $bank,
    ], [

    ], $options);
}
