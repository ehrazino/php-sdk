<?php
// این فایل را generate-sdks.ts ساخته است؛ دستی ویرایش نکنید.

require_once __DIR__ . '/../core.php';

/**
 * تبدیل کد پستی به آدرس
 *
 * POST /api/v1/address-lookup/
 *
 * @param string|null $postal_code کد پستی. ده رقم.
 * @param array $options api_key، timeout، idempotency_key (همه اختیاری)
 * @return array success، code، message، data، billing، request_id، http_status
 */
function ehrazino_address_lookup(string $postal_code, array $options = []): array
{
    return ehrazino_request('POST', '/api/v1/address-lookup/', [
        'postalCode' => $postal_code,
    ], [

    ], $options);
}
