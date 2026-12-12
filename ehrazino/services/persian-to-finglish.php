<?php
// این فایل را generate-sdks.ts ساخته است؛ دستی ویرایش نکنید.

require_once __DIR__ . '/../core.php';

/**
 * تبدیل فارسی به فینگلیش
 *
 * POST /api/v1/persian-to-finglish/
 *
 * @param string|null $persian_text متن فارسی. دو تا دویست نویسه.
 * @param array $options api_key، timeout، idempotency_key (همه اختیاری)
 * @return array success، code، message، data، billing، request_id، http_status
 */
function ehrazino_persian_to_finglish(string $persian_text, array $options = []): array
{
    return ehrazino_request('POST', '/api/v1/persian-to-finglish/', [
        'persianText' => $persian_text,
    ], [

    ], $options);
}
