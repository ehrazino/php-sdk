<?php
// این فایل را generate-sdks.ts ساخته است؛ دستی ویرایش نکنید.

require_once __DIR__ . '/../core.php';

/**
 * استعلام دوبارهٔ سوابق خودرو
 *
 * POST /api/v1/vehicle-history-repeat/
 *
 * دومرحله‌ای: بار اول بی otp و verification_id؛ بار دوم همان ورودی به‌علاوهٔ این دو.
 *
 * @param string|null $history_tracking_code کد رهگیری سوابق خودرو. همان history_tracking_code خروجی «سوابق خودرو». کد تأیید تازه به موبایل مالک پیامک می‌شود.
 * @param string|null $otp فقط مرحلهٔ دوم: کدی که شخص با پیامک گرفته.
 * @param string|null $verification_id فقط مرحلهٔ دوم: همان verification_id پاسخ مرحلهٔ اول. به ورودی همان مرحله بسته است.
 * @param array $options api_key، timeout، idempotency_key (همه اختیاری)
 * @return array success، code، message، data، billing، request_id، http_status
 */
function ehrazino_vehicle_history_repeat(string $history_tracking_code, ?string $otp = null, ?string $verification_id = null, array $options = []): array
{
    return ehrazino_request('POST', '/api/v1/vehicle-history-repeat/', [
        'historyTrackingCode' => $history_tracking_code,
        'otp' => $otp,
        'verification_id' => $verification_id,
    ], [

    ], $options);
}
