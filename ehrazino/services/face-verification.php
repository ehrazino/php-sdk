<?php
// این فایل را generate-sdks.ts ساخته است؛ دستی ویرایش نکنید.

require_once __DIR__ . '/../core.php';

/**
 * احراز هویت تصویری
 *
 * POST /api/v1/face-verification/ (multipart)
 *
 * @param string|null $national_code کد ملی. ده رقم، با رقم کنترل معتبر.
 * @param string|null $birth_date تاریخ تولد. تاریخ شمسی (نه میلادی): سال چهاررقمی، ماه و روز دورقمی. 1370/01/05، 1370-01-05 و 13700105 هر سه پذیرفته می‌شوند.
 * @param string|null $national_card_serial سریال کارت ملی. ده نویسهٔ پشت کارت ملی هوشمند، مثل 1A12345678. برای احراز تصویری و ویدئویی الزامی است؛ سامانهٔ مرجع بی آن تصویر ثبت احوال را نمی‌دهد.
 * @param string|null $face تصویر چهره. فایل JPEG، PNG یا WebP، حداکثر ۳۰۲۴ کیلوبایت. (مسیر فایل روی دیسک)
 * @param array $options api_key، timeout، idempotency_key (همه اختیاری)
 * @return array success، code، message، data، billing، request_id، http_status
 */
function ehrazino_face_verification(string $national_code, string $birth_date, string $national_card_serial, string $face, array $options = []): array
{
    return ehrazino_request('POST', '/api/v1/face-verification/', [
        'nationalCode' => $national_code,
        'birthDate' => $birth_date,
        'nationalCardSerial' => $national_card_serial,
    ], [
        'face' => $face,
    ], $options);
}
