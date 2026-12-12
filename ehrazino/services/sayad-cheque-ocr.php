<?php
// این فایل را generate-sdks.ts ساخته است؛ دستی ویرایش نکنید.

require_once __DIR__ . '/../core.php';

/**
 * OCR چک صیادی
 *
 * POST /api/v1/sayad-cheque-ocr/ (multipart)
 *
 * @param string|null $image تصویر چک. فایل JPEG، PNG یا WebP، حداکثر ۵۰۰۰ کیلوبایت. (مسیر فایل روی دیسک)
 * @param array $options api_key، timeout، idempotency_key (همه اختیاری)
 * @return array success، code، message، data، billing، request_id، http_status
 */
function ehrazino_sayad_cheque_ocr(string $image, array $options = []): array
{
    return ehrazino_request('POST', '/api/v1/sayad-cheque-ocr/', [

    ], [
        'image' => $image,
    ], $options);
}
