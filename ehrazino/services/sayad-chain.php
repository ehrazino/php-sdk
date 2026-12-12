<?php
// این فایل را generate-sdks.ts ساخته است؛ دستی ویرایش نکنید.

require_once __DIR__ . '/../core.php';

/**
 * زنجیره انتقالات چک صیادی
 *
 * POST /api/v1/sayad-chain/
 *
 * @param string|null $sayad_id شناسهٔ صیاد. شانزده رقم.
 * @param string|null $national_code کد ملی یا شناسهٔ ملی صادرکنندهٔ چک. شخص حقیقی: کد ملی ده‌رقمی. شخص حقوقی: شناسهٔ ملی یازده‌رقمی شرکت.
 * @param string|null $cheque_type نوع چک. اگر نفرستید، 1.
 * @param array $options api_key، timeout، idempotency_key (همه اختیاری)
 * @return array success، code، message، data، billing، request_id، http_status
 */
function ehrazino_sayad_chain(string $sayad_id, string $national_code, ?string $cheque_type = null, array $options = []): array
{
    return ehrazino_request('POST', '/api/v1/sayad-chain/', [
        'sayadId' => $sayad_id,
        'nationalCode' => $national_code,
        'chequeType' => $cheque_type,
    ], [

    ], $options);
}
