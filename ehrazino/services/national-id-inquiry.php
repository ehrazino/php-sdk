<?php
// این فایل را generate-sdks.ts ساخته است؛ دستی ویرایش نکنید.

require_once __DIR__ . '/../core.php';

/**
 * استعلام اطلاعات هویتی
 *
 * POST /api/v1/national-id-inquiry/
 *
 * @param string|null $national_code کد ملی. ده رقم، با رقم کنترل معتبر.
 * @param string|null $birth_date تاریخ تولد. تاریخ شمسی (نه میلادی): سال چهاررقمی، ماه و روز دورقمی. 1370/01/05، 1370-01-05 و 13700105 هر سه پذیرفته می‌شوند.
 * @param array $options api_key، timeout، idempotency_key (همه اختیاری)
 * @return array success، code، message، data، billing، request_id، http_status
 */
function ehrazino_national_id_inquiry(string $national_code, string $birth_date, array $options = []): array
{
    return ehrazino_request('POST', '/api/v1/national-id-inquiry/', [
        'nationalCode' => $national_code,
        'birthDate' => $birth_date,
    ], [

    ], $options);
}
