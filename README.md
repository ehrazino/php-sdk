# SDK احرازینو برای PHP

کتابخانهٔ احرازینو برای فراخوان وب‌سرویس‌های استعلام از PHP: هویتی، بانکی، چک، شرکت‌ها، خودرو، قبوض و پیامک. هر سرویس یک تابع است و خروجی همهٔ تابع‌ها یک شکل دارد.

- مستندات کامل API، کدهای خطا و هزینهٔ هر پاسخ: https://ehrazino.com/api/docs/
- تعرفهٔ هر فراخوان: https://ehrazino.com/api/pricing/
- ساخت حساب و کلید API: https://ehrazino.com/api/

> 🔴 **فقط سمت سرور.** کلید API را هرگز در مرورگر، اپ موبایل یا مخزن گیت نگذارید؛ هر کسی که کلید را داشته باشد، از موجودی شما استعلام می‌گیرد.

## پیش‌نیاز

PHP ۷٫۴ به بعد، با افزونه‌های `curl` و `json`.

## نصب

پوشهٔ `ehrazino/` را کنار کد خود کپی کنید. یا با Composer از همین مخزن:

```bash
composer config repositories.ehrazino vcs https://github.com/ehrazino/php-sdk
composer require ehrazino/php-sdk:dev-main
```

## تنظیم

```php
define('EHRAZINO_API_KEY', 'کلید از پنل کسب‌وکار'); // یا متغیر محیطی EHRAZINO_API_KEY
define('EHRAZINO_TIMEOUT', 30);       // ثانیه
define('EHRAZINO_SSL_VERIFY', true);
```

این‌ها را **پیش از** `require` تعریف کنید؛ وگرنه پیش‌فرض‌های `ehrazino/config.php` به کار می‌رود.

## نمونه

```php
require_once __DIR__ . '/ehrazino/services/shahkar.php';

$result = ehrazino_shahkar('0013542419', '09120000000');

if ($result['success']) {
    echo $result['data']['matched'] ? 'تطابق دارد' : 'تطابق ندارد';
} else {
    echo $result['code'] . ': ' . $result['message'];
}
```

برای همهٔ سرویس‌ها با یک `require`: `ehrazino/ehrazino.php`.

## شکل خروجی

هیچ تابعی استثنا نمی‌اندازد. خطای شبکه و خطای API هم همین شکل را دارند:

| فیلد | معنا |
|---|---|
| success | پاسخ موفق بود یا نه |
| code | `ok`، یا کد خطای API مثل `not_found` و `insufficient_funds`، یا `network_error` و `invalid_response` برای خطای راه |
| message | پیام فارسی خطا؛ برای پاسخ موفق خالی |
| data | پاسخ سرویس؛ برای پاسخ ناموفق، شیء خطا با جزئیات فیلدها |
| billing | مبلغ کسرشده (`amountRial`) و موجودی باقی‌مانده (`balanceRial`) به ریال؛ نبودنش یعنی مبلغی کسر نشد |
| request_id | شناسهٔ فراخوان، برای پیگیری در پشتیبانی |
| http_status | کد HTTP؛ صفر یعنی پاسخی نیامد |

در PHP آرایه است؛ کلیدها همین نام‌ها.

کدام پاسخ‌ها هزینه دارند: https://ehrazino.com/api/docs/#errors

## سرویس‌های دومرحله‌ای (پیامک)

بار اول بی کد فراخوان کنید تا پیامک برود؛ پاسخ `verification_id` دارد. بار دوم همان ورودی را به‌علاوهٔ کدی که کاربر گرفته و همان `verification_id` بفرستید. هزینه فقط هنگام ارسال پیامک کسر می‌شود.

```php
$step1 = ehrazino_sms_otp('09120000000');
$verificationId = $step1['data']['verification_id'];

// کاربر کد را وارد کرد:
$step2 = ehrazino_sms_otp('09120000000', $codeFromUser, $verificationId);
$verified = $step2['success'] && $step2['data']['verified'];
```

## سرویس‌های فایل‌دار

تصویر یا ویدیو را با مسیر فایل روی دیسک بدهید؛ SDK خودش آن را به‌صورت multipart می‌فرستد.

```php
$result = ehrazino_national_card_ocr('/path/to/front.jpg', '/path/to/back.jpg');
```

## تکرار امن

اگر مهلت فراخوان تمام شد و نمی‌دانید پاسخ رسید یا نه، همان فراخوان را با همان کلید تکرار بفرستید. تا ۲۴ ساعت، همان پاسخ اول برمی‌گردد، بی استعلام و کسر دوباره.

```php
$result = ehrazino_shahkar('0013542419', '09120000000', ['idempotency_key' => $uuid]);
```

## موجودی

```php
$result = ehrazino_balance();
```

## فهرست سرویس‌ها

نسخهٔ 1.0.0، 75 سرویس. هر سرویس فقط وقتی کار می‌کند که برای حساب شما فعال باشد؛ وگرنه `service_not_granted` برمی‌گردد.

| سرویس | تابع | ورودی اجباری | ورودی اختیاری |
|---|---|---|---|
| تطابق شماره حساب و نام | `ehrazino_account_name_match` | `$bank`، `$bank_account`، `$name` | - |
| تطابق کد ملی و شماره حساب | `ehrazino_account_national_id_match` | `$national_code`، `$birth_date`، `$bank`، `$bank_account` | - |
| تبدیل حساب به شبا | `ehrazino_account_to_iban` | `$bank_account`، `$bank` | - |
| استعلام تسهیلات فعال بانکی | `ehrazino_active_loans` | `$national_code` | - |
| استعلام پلاک‌های فعال | `ehrazino_active_plates` | `$national_code`، `$mobile` | - |
| تبدیل کد پستی به آدرس | `ehrazino_address_lookup` | `$postal_code` | - |
| استعلام قبض برق | `ehrazino_bill_electricity` | `$bill_id` | - |
| استعلام قبض گاز | `ehrazino_bill_gas` | `$bill_id` | - |
| استعلام قبض ایرانسل | `ehrazino_bill_irancell` | `$mobile` | - |
| استعلام قبض تلفن ثابت | `ehrazino_bill_landline` | `$phone_number` | - |
| استعلام قبض همراه اول | `ehrazino_bill_mci` | `$mobile` | - |
| استعلام قبض رایتل | `ehrazino_bill_rightel` | `$mobile` | - |
| استعلام قبض آب | `ehrazino_bill_water` | `$bill_id` | - |
| اعضای هیئت‌مدیره | `ehrazino_board_members` | `$company_national_id` | - |
| تاریخچه هیئت‌مدیره | `ehrazino_board_members_history` | `$company_national_id` | - |
| استعلام چک برگشتی | `ehrazino_bounced_check` | `$national_code` | `$nationality_type` |
| استعلام اعتبار مجوز کسب‌وکار | `ehrazino_business_license` | `$tracking_code` | - |
| استعلام نام صاحب کارت | `ehrazino_card_inquiry` | `$card_number` | - |
| تطابق کارت و موبایل | `ehrazino_card_mobile_match` | `$card_number`، `$mobile` | - |
| تطابق کارت و نام | `ehrazino_card_name_match` | `$card_number`، `$name` | - |
| تطابق کد ملی و کارت | `ehrazino_card_national_id_match` | `$national_code`، `$birth_date`، `$card_number` | - |
| تبدیل کارت به حساب | `ehrazino_card_to_account` | `$card_number` | - |
| تبدیل کارت به شبا | `ehrazino_card_to_iban` | `$card_number` | - |
| استعلام رنگ چک صیادی | `ehrazino_cheque_color` | `$national_code` | - |
| تطبیق شناسه ملی شرکت با موبایل مدیرعامل | `ehrazino_company_ceo_mobile_match` | `$company_national_id`، `$mobile` | - |
| استعلام اطلاعات شرکت | `ehrazino_company_inquiry` | `$company_national_id` | - |
| استعلام آگهی تغییرات شرکت | `ehrazino_company_newspapers` | `$company_national_id` | - |
| استعلام صاحبان امضای مجاز شرکت | `ehrazino_company_signatories` | `$company_national_id` | - |
| استعلام وضعیت گواهینامه | `ehrazino_driving_license` | `$national_code`، `$mobile` | - |
| استعلام نمره منفی گواهینامه | `ehrazino_driving_license_score` | `$national_code`، `$mobile`، `$license_number` | - |
| استعلام معافیت تحصیلی | `ehrazino_educational_exemption` | `$national_code` | - |
| استعلام اینماد | `ehrazino_enamad` | `$website` | - |
| احراز هویت تصویری | `ehrazino_face_verification` | `$national_code`، `$birth_date`، `$national_card_serial`، `$face` | - |
| استعلام هویت اتباع خارجی | `ehrazino_foreigner_identity` | `$fida` | - |
| استعلام خودروی کشف‌شده | `ehrazino_found_car` | `$vin` | `$agahi_case_number`، `$kalantari_case_number` |
| استعلام موتورسیکلت کشف‌شده | `ehrazino_found_motorcycle` | `$vin` | `$agahi_case_number`، `$kalantari_case_number` |
| استعلام اطلاعات صنف | `ehrazino_guild_inquiry` | `$guild_code` | - |
| استعلام شماره شبا | `ehrazino_iban_inquiry` | `$iban` | - |
| تطابق شبا و نام | `ehrazino_iban_name_match` | `$iban`، `$name` | - |
| تطابق کد ملی و شبا | `ehrazino_iban_national_id_match` | `$national_code`، `$birth_date`، `$iban` | - |
| تطابق کد ملی و شبا بدون تاریخ تولد | `ehrazino_iban_national_id_match_lite` | `$national_code`، `$iban` | - |
| تطابق درصدی اطلاعات هویتی | `ehrazino_identity_similarity` | `$national_code`، `$birth_date`، `$name`، `$father_name` | - |
| احراز هویت ویدئویی | `ehrazino_liveness` | `$national_code`، `$birth_date`، `$national_card_serial`، `$line`، `$video` | - |
| استعلام نظام پزشکی | `ehrazino_medical_license` | `$medical_code` | - |
| استعلام وضعیت نظام وظیفه | `ehrazino_military_service` | `$national_code` | - |
| OCR کارت ملی | `ehrazino_national_card_ocr` | `$front` | `$back` |
| استعلام اطلاعات هویتی | `ehrazino_national_id_inquiry` | `$national_code`، `$birth_date` | - |
| احراز هویت یکپارچه | `ehrazino_online_authentication` | `$national_code`، `$mobile`، `$birth_date` | `$otp` |
| استعلام گذرنامه عادی و زیارتی | `ehrazino_passport_details` | `$national_code` | - |
| استعلام گذرنامه عادی و زیارتی با تأیید صاحب آن (دومرحله‌ای) | `ehrazino_passport_details_consent` | `$national_code`، `$mobile` | `$otp`، `$verification_id` |
| تصویر صفحهٔ اول گذرنامه (دومرحله‌ای) | `ehrazino_passport_image` | `$national_code`، `$mobile` | `$otp`، `$verification_id` |
| استعلام نام لاتین گذرنامه (دومرحله‌ای) | `ehrazino_passport_latin` | `$national_code`، `$mobile` | `$otp`، `$verification_id` |
| استعلام وضعیت گذرنامه | `ehrazino_passport_status` | `$national_code`، `$mobile` | - |
| تبدیل فارسی به فینگلیش | `ehrazino_persian_to_finglish` | `$persian_text` | - |
| استعلام تاریخچه پلاک | `ehrazino_plate_history` | `$plate`، `$national_code` | - |
| مختصات جغرافیایی کد پستی | `ehrazino_postal_code_geo` | `$postal_code` | - |
| رهگیری مرسوله پستی | `ehrazino_postal_tracking` | `$tracking_code` | - |
| استعلام کد ثنا | `ehrazino_sana_inquiry` | `$national_code`، `$mobile` | - |
| زنجیره انتقالات چک صیادی | `ehrazino_sayad_chain` | `$sayad_id`، `$national_code` | `$cheque_type` |
| استعلام چک صیادی | `ehrazino_sayad_check` | `$sayad_id` | - |
| OCR چک صیادی | `ehrazino_sayad_cheque_ocr` | `$image` | - |
| استعلام شاهکار | `ehrazino_shahkar` | `$national_code`، `$mobile` | - |
| شاهکار با تأیید پیامکی (دومرحله‌ای) | `ehrazino_shahkar_sms_verified` | `$national_code`، `$mobile` | `$otp`، `$verification_id` |
| ارسال کد تأیید پیامکی | `ehrazino_sms_code` | `$mobile`، `$code` | `$brand` |
| کد یکبارمصرف پیامکی (دومرحله‌ای) | `ehrazino_sms_otp` | `$mobile` | `$otp`، `$verification_id` |
| استعلام پرونده مالیاتی | `ehrazino_tax_records` | `$national_code` | - |
| استعلام معاینه فنی خودرو | `ehrazino_technical_inspection` | `$plate` | - |
| استعلام کارت و سند خودرو | `ehrazino_vehicle_cards` | `$plate`، `$national_code` | - |
| استعلام خلافی خودرو | `ehrazino_vehicle_fines` | `$plate`، `$national_code`، `$mobile` | - |
| خلافی خودرو با جزئیات | `ehrazino_vehicle_fines_details` | `$plate`، `$national_code`، `$mobile` | - |
| استعلام سوابق خودرو پیش از خرید (دومرحله‌ای) | `ehrazino_vehicle_history` | `$national_code`، `$owner_national_code` | `$booklet_number`، `$barcode`، `$otp`، `$verification_id` |
| استعلام دوبارهٔ سوابق خودرو (دومرحله‌ای) | `ehrazino_vehicle_history_repeat` | `$history_tracking_code` | `$otp`، `$verification_id` |
| استعلام مشخصات خودرو | `ehrazino_vehicle_info` | `$plate`، `$national_code` | - |
| احراز مالکیت خودرو (دومرحله‌ای) | `ehrazino_vehicle_owner_verification` | `$national_code` | `$card_no`، `$certificate_no`، `$otp`، `$verification_id` |
| استعلام عکس تخلف خودرو | `ehrazino_vehicle_violation_photo` | `$plate`، `$national_code`، `$mobile`، `$serial_no` | - |

## مجوز

MIT. این مخزن از روی سند OpenAPI احرازینو ساخته می‌شود؛ برای گزارش اشکال یا پیشنهاد، issue باز کنید یا از پنل کسب‌وکار تیکت بفرستید.
