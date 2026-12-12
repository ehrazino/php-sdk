<?php
// این فایل را generate-sdks.ts ساخته است؛ دستی ویرایش نکنید.

require_once __DIR__ . '/../core.php';

/**
 * استعلام چک صیادی
 *
 * POST /api/v1/sayad-check/
 *
 * @param string|null $sayad_id شناسهٔ صیاد. شانزده رقم.
 * @param array $options api_key، timeout، idempotency_key (همه اختیاری)
 * @return array success، code، message، data، billing، request_id، http_status
 */
function ehrazino_sayad_check(string $sayad_id, array $options = []): array
{
    return ehrazino_request('POST', '/api/v1/sayad-check/', [
        'sayadId' => $sayad_id,
    ], [

    ], $options);
}
