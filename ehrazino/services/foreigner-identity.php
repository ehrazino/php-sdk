<?php
// این فایل را generate-sdks.ts ساخته است؛ دستی ویرایش نکنید.

require_once __DIR__ . '/../core.php';

/**
 * استعلام هویت اتباع خارجی
 *
 * POST /api/v1/foreigner-identity/
 *
 * @param string|null $fida شناسهٔ فیدا. ده تا شانزده رقم.
 * @param array $options api_key، timeout، idempotency_key (همه اختیاری)
 * @return array success، code، message، data، billing، request_id، http_status
 */
function ehrazino_foreigner_identity(string $fida, array $options = []): array
{
    return ehrazino_request('POST', '/api/v1/foreigner-identity/', [
        'fida' => $fida,
    ], [

    ], $options);
}
