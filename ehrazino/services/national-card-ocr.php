<?php
// این فایل را generate-sdks.ts ساخته است؛ دستی ویرایش نکنید.

require_once __DIR__ . '/../core.php';

/**
 * OCR کارت ملی
 *
 * POST /api/v1/national-card-ocr/ (multipart)
 *
 * @param string|null $front تصویر روی کارت ملی. فایل JPEG، PNG یا WebP، حداکثر ۴۰۹۶ کیلوبایت. (مسیر فایل روی دیسک)
 * @param string|null $back تصویر پشت کارت ملی. فایل JPEG، PNG یا WebP، حداکثر ۴۰۹۶ کیلوبایت. (مسیر فایل روی دیسک)
 * @param array $options api_key، timeout، idempotency_key (همه اختیاری)
 * @return array success، code، message، data، billing، request_id، http_status
 */
function ehrazino_national_card_ocr(string $front, ?string $back = null, array $options = []): array
{
    return ehrazino_request('POST', '/api/v1/national-card-ocr/', [

    ], [
        'front' => $front,
        'back' => $back,
    ], $options);
}
