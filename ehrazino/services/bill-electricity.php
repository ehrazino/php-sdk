<?php
// این فایل را generate-sdks.ts ساخته است؛ دستی ویرایش نکنید.

require_once __DIR__ . '/../core.php';

/**
 * استعلام قبض برق
 *
 * POST /api/v1/bill-electricity/
 *
 * @param string|null $bill_id شناسهٔ قبض. شش تا سیزده رقم.
 * @param array $options api_key، timeout، idempotency_key (همه اختیاری)
 * @return array success، code، message، data، billing، request_id، http_status
 */
function ehrazino_bill_electricity(string $bill_id, array $options = []): array
{
    return ehrazino_request('POST', '/api/v1/bill-electricity/', [
        'billId' => $bill_id,
    ], [

    ], $options);
}
