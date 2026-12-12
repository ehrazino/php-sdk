<?php
// این فایل را generate-sdks.ts ساخته است؛ دستی ویرایش نکنید.

require_once __DIR__ . '/../core.php';

/**
 * استعلام وضعیت نظام وظیفه
 *
 * POST /api/v1/military-service/
 *
 * @param string|null $national_code کد ملی. ده رقم، با رقم کنترل معتبر.
 * @param array $options api_key، timeout، idempotency_key (همه اختیاری)
 * @return array success، code، message، data، billing، request_id، http_status
 */
function ehrazino_military_service(string $national_code, array $options = []): array
{
    return ehrazino_request('POST', '/api/v1/military-service/', [
        'nationalCode' => $national_code,
    ], [

    ], $options);
}
