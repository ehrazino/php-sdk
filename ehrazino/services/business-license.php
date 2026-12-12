<?php
// این فایل را generate-sdks.ts ساخته است؛ دستی ویرایش نکنید.

require_once __DIR__ . '/../core.php';

/**
 * استعلام اعتبار مجوز کسب‌وکار
 *
 * POST /api/v1/business-license/
 *
 * @param string|null $tracking_code کد رهگیری مجوز. چهار تا سی رقم، همان که روی مجوز آمده.
 * @param array $options api_key، timeout، idempotency_key (همه اختیاری)
 * @return array success، code، message، data، billing، request_id، http_status
 */
function ehrazino_business_license(string $tracking_code, array $options = []): array
{
    return ehrazino_request('POST', '/api/v1/business-license/', [
        'trackingCode' => $tracking_code,
    ], [

    ], $options);
}
