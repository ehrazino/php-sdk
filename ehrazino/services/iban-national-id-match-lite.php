<?php
// این فایل را generate-sdks.ts ساخته است؛ دستی ویرایش نکنید.

require_once __DIR__ . '/../core.php';

/**
 * تطابق کد ملی و شبا بدون تاریخ تولد
 *
 * POST /api/v1/iban-national-id-match-lite/
 *
 * @param string|null $national_code کد ملی. ده رقم، با رقم کنترل معتبر.
 * @param string|null $iban شبا. IR و ۲۴ رقم، بی فاصله.
 * @param array $options api_key، timeout، idempotency_key (همه اختیاری)
 * @return array success، code، message، data، billing، request_id، http_status
 */
function ehrazino_iban_national_id_match_lite(string $national_code, string $iban, array $options = []): array
{
    return ehrazino_request('POST', '/api/v1/iban-national-id-match-lite/', [
        'nationalCode' => $national_code,
        'iban' => $iban,
    ], [

    ], $options);
}
