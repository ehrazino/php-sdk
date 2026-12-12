<?php
// این فایل را generate-sdks.ts ساخته است؛ دستی ویرایش نکنید.

require_once __DIR__ . '/../core.php';

/**
 * استعلام پرونده مالیاتی
 *
 * POST /api/v1/tax-records/
 *
 * @param string|null $national_code کد ملی یا شناسهٔ ملی. شخص حقیقی: کد ملی ده‌رقمی. شخص حقوقی: شناسهٔ ملی یازده‌رقمی شرکت.
 * @param array $options api_key، timeout، idempotency_key (همه اختیاری)
 * @return array success، code، message، data، billing، request_id، http_status
 */
function ehrazino_tax_records(string $national_code, array $options = []): array
{
    return ehrazino_request('POST', '/api/v1/tax-records/', [
        'nationalCode' => $national_code,
    ], [

    ], $options);
}
