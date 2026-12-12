<?php
// این فایل را generate-sdks.ts ساخته است؛ دستی ویرایش نکنید.

require_once __DIR__ . '/../core.php';

/**
 * تطبیق شناسه ملی شرکت با موبایل مدیرعامل
 *
 * POST /api/v1/company-ceo-mobile-match/
 *
 * @param string|null $company_national_id شناسهٔ ملی شخص حقوقی. یازده رقم.
 * @param string|null $mobile شمارهٔ موبایل. یازده رقم که با 09 شروع می‌شود.
 * @param array $options api_key، timeout، idempotency_key (همه اختیاری)
 * @return array success، code، message، data، billing، request_id، http_status
 */
function ehrazino_company_ceo_mobile_match(string $company_national_id, string $mobile, array $options = []): array
{
    return ehrazino_request('POST', '/api/v1/company-ceo-mobile-match/', [
        'companyNationalId' => $company_national_id,
        'mobile' => $mobile,
    ], [

    ], $options);
}
