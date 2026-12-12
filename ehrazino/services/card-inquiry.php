<?php
// این فایل را generate-sdks.ts ساخته است؛ دستی ویرایش نکنید.

require_once __DIR__ . '/../core.php';

/**
 * استعلام نام صاحب کارت
 *
 * POST /api/v1/card-inquiry/
 *
 * @param string|null $card_number شمارهٔ کارت. شانزده رقم، بی فاصله یا با فاصله.
 * @param array $options api_key، timeout، idempotency_key (همه اختیاری)
 * @return array success، code، message، data، billing، request_id، http_status
 */
function ehrazino_card_inquiry(string $card_number, array $options = []): array
{
    return ehrazino_request('POST', '/api/v1/card-inquiry/', [
        'cardNumber' => $card_number,
    ], [

    ], $options);
}
