<?php
// این فایل را generate-sdks.ts ساخته است؛ دستی ویرایش نکنید.

require_once __DIR__ . '/../core.php';

/**
 * استعلام قبض گاز
 *
 * POST /api/v1/bill-gas/
 *
 * @param string|null $bill_id شناسهٔ قبض. شش تا سیزده رقم.
 * @param array $options api_key، timeout، idempotency_key (همه اختیاری)
 * @return array success، code، message، data، billing، request_id، http_status
 */
function ehrazino_bill_gas(string $bill_id, array $options = []): array
{
    return ehrazino_request('POST', '/api/v1/bill-gas/', [
        'billId' => $bill_id,
    ], [

    ], $options);
}
