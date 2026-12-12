<?php
// این فایل را generate-sdks.ts ساخته است؛ دستی ویرایش نکنید.

require_once __DIR__ . '/../core.php';

/**
 * رهگیری مرسوله پستی
 *
 * POST /api/v1/postal-tracking/
 *
 * @param string|null $tracking_code کد رهگیری مرسوله. ده تا سی رقم، همان که روی رسید پست آمده.
 * @param array $options api_key، timeout، idempotency_key (همه اختیاری)
 * @return array success، code، message، data، billing، request_id، http_status
 */
function ehrazino_postal_tracking(string $tracking_code, array $options = []): array
{
    return ehrazino_request('POST', '/api/v1/postal-tracking/', [
        'trackingCode' => $tracking_code,
    ], [

    ], $options);
}
