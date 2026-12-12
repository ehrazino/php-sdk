<?php
// این فایل را generate-sdks.ts ساخته است؛ دستی ویرایش نکنید.

require_once __DIR__ . '/../core.php';

/**
 * تطابق کد ملی و شبا
 *
 * POST /api/v1/iban-national-id-match/
 *
 * @param string|null $national_code کد ملی. ده رقم، با رقم کنترل معتبر.
 * @param string|null $birth_date تاریخ تولد. تاریخ شمسی (نه میلادی): سال چهاررقمی، ماه و روز دورقمی. 1370/01/05، 1370-01-05 و 13700105 هر سه پذیرفته می‌شوند.
 * @param string|null $iban شبا. IR و ۲۴ رقم، بی فاصله.
 * @param array $options api_key، timeout، idempotency_key (همه اختیاری)
 * @return array success، code، message، data، billing، request_id، http_status
 */
function ehrazino_iban_national_id_match(string $national_code, string $birth_date, string $iban, array $options = []): array
{
    return ehrazino_request('POST', '/api/v1/iban-national-id-match/', [
        'nationalCode' => $national_code,
        'birthDate' => $birth_date,
        'iban' => $iban,
    ], [

    ], $options);
}
