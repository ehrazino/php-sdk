<?php
// این فایل را generate-sdks.ts ساخته است؛ دستی ویرایش نکنید.

require_once __DIR__ . '/../core.php';

/**
 * استعلام وضعیت گذرنامه
 *
 * POST /api/v1/passport-status/
 *
 * @param string|null $national_code کد ملی. ده رقم، با رقم کنترل معتبر.
 * @param string|null $mobile شمارهٔ موبایل. یازده رقم که با 09 شروع می‌شود.
 * @param array $options api_key، timeout، idempotency_key (همه اختیاری)
 * @return array success، code، message، data، billing، request_id، http_status
 */
function ehrazino_passport_status(string $national_code, string $mobile, array $options = []): array
{
    return ehrazino_request('POST', '/api/v1/passport-status/', [
        'nationalCode' => $national_code,
        'mobile' => $mobile,
    ], [

    ], $options);
}
