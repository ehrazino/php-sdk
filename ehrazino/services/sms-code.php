<?php
// این فایل را generate-sdks.ts ساخته است؛ دستی ویرایش نکنید.

require_once __DIR__ . '/../core.php';

/**
 * ارسال کد تأیید پیامکی
 *
 * POST /api/v1/sms-code/
 *
 * @param string|null $mobile شمارهٔ موبایل. یازده رقم که با 09 شروع می‌شود.
 * @param string|null $code کد تأیید. فقط رقم، چهار تا هشت رقم؛ همان کدی که کاربرتان باید وارد کند.
 * @param string|null $brand نام برند در پیامک (اختیاری). فقط برای حساب‌های واسطی که این امکان برایشان باز شده؛ دو تا سی نویسه، فقط حرف، فاصله، نیم‌فاصله و خط تیره. بقیهٔ حساب‌ها این فیلد را نفرستند؛ نام برندشان از پنل، بخش «پیامک»، ثبت می‌شود.
 * @param array $options api_key، timeout، idempotency_key (همه اختیاری)
 * @return array success، code، message، data، billing، request_id، http_status
 */
function ehrazino_sms_code(string $mobile, string $code, ?string $brand = null, array $options = []): array
{
    return ehrazino_request('POST', '/api/v1/sms-code/', [
        'mobile' => $mobile,
        'code' => $code,
        'brand' => $brand,
    ], [

    ], $options);
}
