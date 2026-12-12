<?php
// این فایل را generate-sdks.ts ساخته است؛ دستی ویرایش نکنید.

require_once __DIR__ . '/../core.php';

/**
 * استعلام اینماد
 *
 * POST /api/v1/enamad/
 *
 * @param string|null $website نشانی وبگاه. نام دامنه، مثل example.com؛ https:// و www. خودکار حذف می‌شوند.
 * @param array $options api_key، timeout، idempotency_key (همه اختیاری)
 * @return array success، code، message، data، billing، request_id، http_status
 */
function ehrazino_enamad(string $website, array $options = []): array
{
    return ehrazino_request('POST', '/api/v1/enamad/', [
        'website' => $website,
    ], [

    ], $options);
}
