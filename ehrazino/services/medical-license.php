<?php
// این فایل را generate-sdks.ts ساخته است؛ دستی ویرایش نکنید.

require_once __DIR__ . '/../core.php';

/**
 * استعلام نظام پزشکی
 *
 * POST /api/v1/medical-license/
 *
 * @param string|null $medical_code شمارهٔ نظام پزشکی. شمارهٔ نظام پزشکی، سه تا ده رقم.
 * @param array $options api_key، timeout، idempotency_key (همه اختیاری)
 * @return array success، code، message، data، billing، request_id، http_status
 */
function ehrazino_medical_license(string $medical_code, array $options = []): array
{
    return ehrazino_request('POST', '/api/v1/medical-license/', [
        'medicalCode' => $medical_code,
    ], [

    ], $options);
}
