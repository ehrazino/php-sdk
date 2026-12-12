<?php
// این فایل را generate-sdks.ts ساخته است؛ دستی ویرایش نکنید.

require_once __DIR__ . '/../core.php';

/**
 * استعلام سوابق خودرو پیش از خرید
 *
 * POST /api/v1/vehicle-history/
 *
 * دومرحله‌ای: بار اول بی otp و verification_id؛ بار دوم همان ورودی به‌علاوهٔ این دو.
 *
 * @param string|null $national_code کد ملی خریدار. ده رقم؛ کد ملی کسی که استعلام را می‌خواهد.
 * @param string|null $owner_national_code کد ملی مالک. کد ملی مالک (فروشنده)، ده رقم. کد تأیید به موبایل همین شخص پیامک می‌شود.
 * @param string|null $booklet_number شمارهٔ برگ سبز. شمارهٔ برگ سبز خودرو، حداکثر پانزده رقم. دست‌کم یکی از این و بارکد خودرو لازم است.
 * @param string|null $barcode بارکد خودرو. بارکد خودرو، حداکثر ده رقم. دست‌کم یکی از این و شمارهٔ برگ سبز لازم است.
 * @param string|null $otp فقط مرحلهٔ دوم: کدی که شخص با پیامک گرفته.
 * @param string|null $verification_id فقط مرحلهٔ دوم: همان verification_id پاسخ مرحلهٔ اول. به ورودی همان مرحله بسته است.
 * @param array $options api_key، timeout، idempotency_key (همه اختیاری)
 * @return array success، code، message، data، billing، request_id، http_status
 */
function ehrazino_vehicle_history(string $national_code, string $owner_national_code, ?string $booklet_number = null, ?string $barcode = null, ?string $otp = null, ?string $verification_id = null, array $options = []): array
{
    return ehrazino_request('POST', '/api/v1/vehicle-history/', [
        'nationalCode' => $national_code,
        'ownerNationalCode' => $owner_national_code,
        'bookletNumber' => $booklet_number,
        'barcode' => $barcode,
        'otp' => $otp,
        'verification_id' => $verification_id,
    ], [

    ], $options);
}
