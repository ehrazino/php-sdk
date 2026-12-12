<?php
// این فایل را generate-sdks.ts ساخته است؛ دستی ویرایش نکنید.

require_once __DIR__ . '/../core.php';

/**
 * استعلام معاینه فنی خودرو
 *
 * POST /api/v1/technical-inspection/
 *
 * @param array $plate  کلیدها: left2، letter، right3، iran2
 * @param array $options api_key، timeout، idempotency_key (همه اختیاری)
 * @return array success، code، message، data، billing، request_id، http_status
 */
function ehrazino_technical_inspection(array $plate, array $options = []): array
{
    return ehrazino_request('POST', '/api/v1/technical-inspection/', [
        'plate' => $plate,
    ], [

    ], $options);
}
