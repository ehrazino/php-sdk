<?php
// این فایل را generate-sdks.ts ساخته است؛ دستی ویرایش نکنید.

require_once __DIR__ . '/../core.php';

/**
 * تطابق کد ملی و شماره حساب
 *
 * POST /api/v1/account-national-id-match/
 *
 * @param string|null $national_code کد ملی. ده رقم، با رقم کنترل معتبر.
 * @param string|null $birth_date تاریخ تولد. تاریخ شمسی (نه میلادی): سال چهاررقمی، ماه و روز دورقمی. 1370/01/05، 1370-01-05 و 13700105 هر سه پذیرفته می‌شوند.
 * @param string|null $bank بانک. شناسهٔ لاتین بانک از جدول «کد بانک‌ها»، مثل mellat. کد سه‌رقمی بانک در شبا (مثل 012) هم پذیرفته می‌شود.
 * @param string|null $bank_account شمارهٔ حساب. شماره حساب دقیقاً با همان قالبی که بانک داده؛ اگر خط تیره، اسلش یا نقطه دارد، همان‌طور بفرستید.
 * @param array $options api_key، timeout، idempotency_key (همه اختیاری)
 * @return array success، code، message، data، billing، request_id، http_status
 */
function ehrazino_account_national_id_match(string $national_code, string $birth_date, string $bank, string $bank_account, array $options = []): array
{
    return ehrazino_request('POST', '/api/v1/account-national-id-match/', [
        'nationalCode' => $national_code,
        'birthDate' => $birth_date,
        'bank' => $bank,
        'bankAccount' => $bank_account,
    ], [

    ], $options);
}
