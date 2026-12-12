<?php
// این فایل را generate-sdks.ts ساخته است؛ دستی ویرایش نکنید.

require_once __DIR__ . '/../core.php';

/**
 * تطابق کارت و موبایل
 *
 * POST /api/v1/card-mobile-match/
 *
 * @param string|null $card_number شمارهٔ کارت. شانزده رقم، بی فاصله یا با فاصله.
 * @param string|null $mobile شمارهٔ موبایل. یازده رقم که با 09 شروع می‌شود.
 * @param array $options api_key، timeout، idempotency_key (همه اختیاری)
 * @return array success، code، message، data، billing، request_id، http_status
 */
function ehrazino_card_mobile_match(string $card_number, string $mobile, array $options = []): array
{
    return ehrazino_request('POST', '/api/v1/card-mobile-match/', [
        'cardNumber' => $card_number,
        'mobile' => $mobile,
    ], [

    ], $options);
}
