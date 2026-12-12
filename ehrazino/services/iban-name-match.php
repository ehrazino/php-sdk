<?php
// این فایل را generate-sdks.ts ساخته است؛ دستی ویرایش نکنید.

require_once __DIR__ . '/../core.php';

/**
 * تطابق شبا و نام
 *
 * POST /api/v1/iban-name-match/
 *
 * @param string|null $iban شبا. IR و ۲۴ رقم، بی فاصله.
 * @param string|null $name نام. نام و نام خانوادگی به فارسی، دست‌کم سه حرف.
 * @param array $options api_key، timeout، idempotency_key (همه اختیاری)
 * @return array success، code، message، data، billing، request_id، http_status
 */
function ehrazino_iban_name_match(string $iban, string $name, array $options = []): array
{
    return ehrazino_request('POST', '/api/v1/iban-name-match/', [
        'iban' => $iban,
        'name' => $name,
    ], [

    ], $options);
}
