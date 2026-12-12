<?php
// این فایل را generate-sdks.ts ساخته است؛ دستی ویرایش نکنید.

require_once __DIR__ . '/../core.php';

/**
 * استعلام موتورسیکلت کشف‌شده
 *
 * POST /api/v1/found-motorcycle/
 *
 * @param string|null $vin شمارهٔ شاسی (VIN). شمارهٔ شاسی یا تنه، پنج تا ۲۵ نویسهٔ لاتین و رقم؛ فاصله و خط تیره برداشته می‌شوند.
 * @param string|null $agahi_case_number شمارهٔ کلاسهٔ آگاهی. شمارهٔ کلاسهٔ پرونده در آگاهی. دست‌کم یکی از این و کلاسهٔ کلانتری لازم است.
 * @param string|null $kalantari_case_number شمارهٔ کلاسهٔ کلانتری. شمارهٔ کلاسهٔ پرونده در کلانتری. دست‌کم یکی از این و کلاسهٔ آگاهی لازم است.
 * @param array $options api_key، timeout، idempotency_key (همه اختیاری)
 * @return array success، code، message، data، billing، request_id، http_status
 */
function ehrazino_found_motorcycle(string $vin, ?string $agahi_case_number = null, ?string $kalantari_case_number = null, array $options = []): array
{
    return ehrazino_request('POST', '/api/v1/found-motorcycle/', [
        'vin' => $vin,
        'agahiCaseNumber' => $agahi_case_number,
        'kalantariCaseNumber' => $kalantari_case_number,
    ], [

    ], $options);
}
