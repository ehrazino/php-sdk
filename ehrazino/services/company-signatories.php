<?php
// این فایل را generate-sdks.ts ساخته است؛ دستی ویرایش نکنید.

require_once __DIR__ . '/../core.php';

/**
 * استعلام صاحبان امضای مجاز شرکت
 *
 * POST /api/v1/company-signatories/
 *
 * @param string|null $company_national_id شناسهٔ ملی شخص حقوقی. یازده رقم.
 * @param array $options api_key، timeout، idempotency_key (همه اختیاری)
 * @return array success، code، message، data، billing، request_id، http_status
 */
function ehrazino_company_signatories(string $company_national_id, array $options = []): array
{
    return ehrazino_request('POST', '/api/v1/company-signatories/', [
        'companyNationalId' => $company_national_id,
    ], [

    ], $options);
}
