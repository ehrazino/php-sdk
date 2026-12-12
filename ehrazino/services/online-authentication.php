<?php
// این فایل را generate-sdks.ts ساخته است؛ دستی ویرایش نکنید.

require_once __DIR__ . '/../core.php';

/**
 * احراز هویت یکپارچه
 *
 * POST /api/v1/online-authentication/
 *
 * @param string|null $national_code کد ملی. ده رقم، با رقم کنترل معتبر.
 * @param string|null $mobile شمارهٔ موبایل. یازده رقم که با 09 شروع می‌شود.
 * @param string|null $birth_date تاریخ تولد. تاریخ شمسی (نه میلادی): سال چهاررقمی، ماه و روز دورقمی. 1370/01/05، 1370-01-05 و 13700105 هر سه پذیرفته می‌شوند.
 * @param string|null $otp کد تأیید. اختیاری. نفرستید یا خالی بفرستید: مرحلهٔ اول، کد به موبایل شخص فرستاده می‌شود. کدی که شخص دریافت کرده را بفرستید: مرحلهٔ دوم، کد سنجیده می‌شود. چهار تا هشت رقم. هر مرحله جدا هزینه دارد.
 * @param array $options api_key، timeout، idempotency_key (همه اختیاری)
 * @return array success، code، message، data، billing، request_id، http_status
 */
function ehrazino_online_authentication(string $national_code, string $mobile, string $birth_date, ?string $otp = null, array $options = []): array
{
    return ehrazino_request('POST', '/api/v1/online-authentication/', [
        'nationalCode' => $national_code,
        'mobile' => $mobile,
        'birthDate' => $birth_date,
        'otp' => $otp,
    ], [

    ], $options);
}
