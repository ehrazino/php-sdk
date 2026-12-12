<?php
// این فایل را generate-sdks.ts ساخته است؛ دستی ویرایش نکنید.

require_once __DIR__ . '/../core.php';

/**
 * استعلام شماره شبا
 *
 * POST /api/v1/iban-inquiry/
 *
 * @param string|null $iban شبا. IR و ۲۴ رقم، بی فاصله.
 * @param array $options api_key، timeout، idempotency_key (همه اختیاری)
 * @return array success، code، message، data، billing، request_id، http_status
 */
function ehrazino_iban_inquiry(string $iban, array $options = []): array
{
    return ehrazino_request('POST', '/api/v1/iban-inquiry/', [
        'iban' => $iban,
    ], [

    ], $options);
}
