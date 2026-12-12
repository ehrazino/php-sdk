<?php
// این فایل را generate-sdks.ts ساخته است؛ دستی ویرایش نکنید.

require_once __DIR__ . '/../core.php';

/**
 * احراز مالکیت خودرو
 *
 * POST /api/v1/vehicle-owner-verification/
 *
 * دومرحله‌ای: بار اول بی otp و verification_id؛ بار دوم همان ورودی به‌علاوهٔ این دو.
 *
 * @param string|null $national_code کد ملی مالک. ده رقم. کد تأیید به موبایل ثبت‌شدهٔ همین شخص پیامک می‌شود.
 * @param string|null $card_no بارکد پشت کارت خودرو. شمارهٔ بارکد پشت کارت خودرو، با رقم. دست‌کم یکی از این و شمارهٔ سند لازم است.
 * @param string|null $certificate_no شمارهٔ سند خودرو. شمارهٔ سند خودرو، با رقم. دست‌کم یکی از این و بارکد پشت کارت لازم است.
 * @param string|null $otp فقط مرحلهٔ دوم: کدی که شخص با پیامک گرفته.
 * @param string|null $verification_id فقط مرحلهٔ دوم: همان verification_id پاسخ مرحلهٔ اول. به ورودی همان مرحله بسته است.
 * @param array $options api_key، timeout، idempotency_key (همه اختیاری)
 * @return array success، code، message، data، billing، request_id، http_status
 */
function ehrazino_vehicle_owner_verification(string $national_code, ?string $card_no = null, ?string $certificate_no = null, ?string $otp = null, ?string $verification_id = null, array $options = []): array
{
    return ehrazino_request('POST', '/api/v1/vehicle-owner-verification/', [
        'nationalCode' => $national_code,
        'cardNo' => $card_no,
        'certificateNo' => $certificate_no,
        'otp' => $otp,
        'verification_id' => $verification_id,
    ], [

    ], $options);
}
