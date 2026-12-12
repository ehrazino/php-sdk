<?php
// این فایل را generate-sdks.ts ساخته است؛ دستی ویرایش نکنید.

require_once __DIR__ . '/../core.php';

/**
 * تطابق کارت و نام
 *
 * POST /api/v1/card-name-match/
 *
 * @param string|null $card_number شمارهٔ کارت. شانزده رقم، بی فاصله یا با فاصله.
 * @param string|null $name نام. نام و نام خانوادگی به فارسی، دست‌کم سه حرف.
 * @param array $options api_key، timeout، idempotency_key (همه اختیاری)
 * @return array success، code، message، data، billing، request_id، http_status
 */
function ehrazino_card_name_match(string $card_number, string $name, array $options = []): array
{
    return ehrazino_request('POST', '/api/v1/card-name-match/', [
        'cardNumber' => $card_number,
        'name' => $name,
    ], [

    ], $options);
}
