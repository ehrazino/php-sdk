<?php
// این فایل را generate-sdks.ts ساخته است؛ دستی ویرایش نکنید.

require_once __DIR__ . '/../core.php';

/**
 * استعلام قبض همراه اول
 *
 * POST /api/v1/bill-mci/
 *
 * @param string|null $mobile شمارهٔ موبایل. یازده رقم که با 09 شروع می‌شود.
 * @param array $options api_key، timeout، idempotency_key (همه اختیاری)
 * @return array success، code، message، data، billing، request_id، http_status
 */
function ehrazino_bill_mci(string $mobile, array $options = []): array
{
    return ehrazino_request('POST', '/api/v1/bill-mci/', [
        'mobile' => $mobile,
    ], [

    ], $options);
}
