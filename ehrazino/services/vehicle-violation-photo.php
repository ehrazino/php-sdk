<?php
// این فایل را generate-sdks.ts ساخته است؛ دستی ویرایش نکنید.

require_once __DIR__ . '/../core.php';

/**
 * استعلام عکس تخلف خودرو
 *
 * POST /api/v1/vehicle-violation-photo/
 *
 * @param array $plate  کلیدها: left2، letter، right3، iran2
 * @param string|null $national_code کد ملی. ده رقم، با رقم کنترل معتبر.
 * @param string|null $mobile شمارهٔ موبایل. یازده رقم که با 09 شروع می‌شود.
 * @param string|null $serial_no شناسهٔ تخلف. همان serial_no یک تخلف در خروجی «خلافی با جزئیات»، با رقم. فقط برای تخلفی که has_image آن true است عکس دارد.
 * @param array $options api_key، timeout، idempotency_key (همه اختیاری)
 * @return array success، code، message، data، billing، request_id، http_status
 */
function ehrazino_vehicle_violation_photo(array $plate, string $national_code, string $mobile, string $serial_no, array $options = []): array
{
    return ehrazino_request('POST', '/api/v1/vehicle-violation-photo/', [
        'plate' => $plate,
        'nationalCode' => $national_code,
        'mobile' => $mobile,
        'serialNo' => $serial_no,
    ], [

    ], $options);
}
