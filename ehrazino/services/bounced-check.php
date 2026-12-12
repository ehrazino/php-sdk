<?php
// این فایل را generate-sdks.ts ساخته است؛ دستی ویرایش نکنید.

require_once __DIR__ . '/../core.php';

/**
 * استعلام چک برگشتی
 *
 * POST /api/v1/bounced-check/
 *
 * @param string|null $national_code کد ملی. ده رقم، با رقم کنترل معتبر.
 * @param int|null $nationality_type نوع تابعیت. 1 یا 2؛ اگر نفرستید، 1.
 * @param array $options api_key، timeout، idempotency_key (همه اختیاری)
 * @return array success، code، message، data، billing، request_id، http_status
 */
function ehrazino_bounced_check(string $national_code, ?int $nationality_type = null, array $options = []): array
{
    return ehrazino_request('POST', '/api/v1/bounced-check/', [
        'nationalCode' => $national_code,
        'nationalityType' => $nationality_type,
    ], [

    ], $options);
}
