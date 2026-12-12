<?php
// این فایل را generate-sdks.ts ساخته است؛ دستی ویرایش نکنید.

require_once __DIR__ . '/../core.php';

/**
 * تطابق درصدی اطلاعات هویتی
 *
 * POST /api/v1/identity-similarity/
 *
 * @param string|null $national_code کد ملی. ده رقم، با رقم کنترل معتبر.
 * @param string|null $birth_date تاریخ تولد. تاریخ شمسی (نه میلادی): سال چهاررقمی، ماه و روز دورقمی. 1370/01/05، 1370-01-05 و 13700105 هر سه پذیرفته می‌شوند.
 * @param string|null $name نام. نام و نام خانوادگی به فارسی، دست‌کم سه حرف.
 * @param string|null $father_name نام پدر. اختیاری؛ نام پدر به فارسی.
 * @param array $options api_key، timeout، idempotency_key (همه اختیاری)
 * @return array success، code، message، data، billing، request_id، http_status
 */
function ehrazino_identity_similarity(string $national_code, string $birth_date, string $name, string $father_name, array $options = []): array
{
    return ehrazino_request('POST', '/api/v1/identity-similarity/', [
        'nationalCode' => $national_code,
        'birthDate' => $birth_date,
        'name' => $name,
        'fatherName' => $father_name,
    ], [

    ], $options);
}
