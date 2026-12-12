<?php
// این فایل را generate-sdks.ts ساخته است؛ دستی ویرایش نکنید.

require_once __DIR__ . '/../core.php';

/**
 * استعلام تاریخچه پلاک
 *
 * POST /api/v1/plate-history/
 *
 * @param array $plate  کلیدها: left2، letter، right3، iran2
 * @param string|null $national_code کد ملی. ده رقم، با رقم کنترل معتبر.
 * @param array $options api_key، timeout، idempotency_key (همه اختیاری)
 * @return array success، code، message، data، billing، request_id، http_status
 */
function ehrazino_plate_history(array $plate, string $national_code, array $options = []): array
{
    return ehrazino_request('POST', '/api/v1/plate-history/', [
        'plate' => $plate,
        'nationalCode' => $national_code,
    ], [

    ], $options);
}
