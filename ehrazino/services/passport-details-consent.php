<?php
// این فایل را generate-sdks.ts ساخته است؛ دستی ویرایش نکنید.

require_once __DIR__ . '/../core.php';

/**
 * استعلام گذرنامه عادی و زیارتی با تأیید صاحب آن
 *
 * POST /api/v1/passport-details-consent/
 *
 * دومرحله‌ای: بار اول بی otp و verification_id؛ بار دوم همان ورودی به‌علاوهٔ این دو.
 *
 * @param string|null $national_code کد ملی. ده رقم، با رقم کنترل معتبر.
 * @param string|null $mobile شمارهٔ موبایل. یازده رقم که با 09 شروع می‌شود.
 * @param string|null $otp فقط مرحلهٔ دوم: کدی که شخص با پیامک گرفته.
 * @param string|null $verification_id فقط مرحلهٔ دوم: همان verification_id پاسخ مرحلهٔ اول. به ورودی همان مرحله بسته است.
 * @param array $options api_key، timeout، idempotency_key (همه اختیاری)
 * @return array success، code، message، data، billing، request_id، http_status
 */
function ehrazino_passport_details_consent(string $national_code, string $mobile, ?string $otp = null, ?string $verification_id = null, array $options = []): array
{
    return ehrazino_request('POST', '/api/v1/passport-details-consent/', [
        'nationalCode' => $national_code,
        'mobile' => $mobile,
        'otp' => $otp,
        'verification_id' => $verification_id,
    ], [

    ], $options);
}
