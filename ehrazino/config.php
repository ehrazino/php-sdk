<?php
// این فایل را generate-sdks.ts ساخته است؛ دستی ویرایش نکنید.

/*
 * تنظیمات. یا همین‌جا مقدار بدهید، یا پیش از require با define، یا با
 * متغیر محیطی EHRAZINO_API_KEY. کلید را در گیت نگذارید.
 *
 * 🔴 فقط سمت سرور. کلید API در مرورگر یا اپ موبایل یعنی هر کسی با آن
 * از موجودی شما استعلام می‌گیرد.
 */
if (!defined('EHRAZINO_API_KEY')) {
    define('EHRAZINO_API_KEY', getenv('EHRAZINO_API_KEY') ?: '');
}
if (!defined('EHRAZINO_TIMEOUT')) {
    define('EHRAZINO_TIMEOUT', 30);
}
if (!defined('EHRAZINO_SSL_VERIFY')) {
    define('EHRAZINO_SSL_VERIFY', true);
}
if (!defined('EHRAZINO_BASE_URL')) {
    define('EHRAZINO_BASE_URL', 'https://ehrazino.com');
}
const EHRAZINO_SDK_VERSION = '1.0.0';
