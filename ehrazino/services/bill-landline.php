<?php
// این فایل را generate-sdks.ts ساخته است؛ دستی ویرایش نکنید.

require_once __DIR__ . '/../core.php';

/**
 * استعلام قبض تلفن ثابت
 *
 * POST /api/v1/bill-landline/
 *
 * @param string|null $phone_number شماره تلفن ثابت. شمارهٔ تلفن ثابت با کد شهر، یازده رقم، مثل 02188776655.
 * @param array $options api_key، timeout، idempotency_key (همه اختیاری)
 * @return array success، code، message، data، billing، request_id، http_status
 */
function ehrazino_bill_landline(string $phone_number, array $options = []): array
{
    return ehrazino_request('POST', '/api/v1/bill-landline/', [
        'phoneNumber' => $phone_number,
    ], [

    ], $options);
}
