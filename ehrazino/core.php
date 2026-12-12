<?php
// این فایل را generate-sdks.ts ساخته است؛ دستی ویرایش نکنید.

require_once __DIR__ . '/config.php';

/**
 * یک فراخوان. هرگز استثنا نمی‌اندازد؛ همیشه همین آرایه:
 *
 *   success      bool    پاسخ موفق بود؟
 *   code         string  'ok'، یا کد خطای API (مثل 'not_found'، 'insufficient_funds')،
 *                        یا 'network_error' و 'invalid_response' برای خطای راه
 *   message      string  پیام فارسی خطا؛ برای موفق خالی
 *   data         mixed   پاسخ سرویس؛ برای ناموفق، شیء error کامل (با fields)
 *   billing      ?array  amountRial و balanceRial، اگر مبلغی تسویه شد
 *   request_id   ?string برای پیگیری در پشتیبانی
 *   http_status  int     کد HTTP؛ صفر یعنی پاسخی نیامد
 *
 * @param array $json  بدنه؛ مقدارهای null فرستاده نمی‌شوند
 * @param array $files فیلدهای فایل (مسیر روی دیسک)؛ اگر خالی نباشد، multipart
 */
function ehrazino_request(string $method, string $path, array $json = [], array $files = [], array $options = []): array
{
    $apiKey = $options['api_key'] ?? EHRAZINO_API_KEY;
    if (!is_string($apiKey) || $apiKey === '') {
        return ehrazino_result(false, 'missing_api_key', 'کلید API تنظیم نشده است (EHRAZINO_API_KEY).', null, null, null, 0);
    }

    $json = array_filter($json, static fn($v) => $v !== null);
    $files = array_filter($files, static fn($v) => $v !== null);
    $headers = ['Authorization: Bearer ' . $apiKey, 'Accept: application/json'];
    if (isset($options['idempotency_key']) && $options['idempotency_key'] !== '') {
        $headers[] = 'Idempotency-Key: ' . $options['idempotency_key'];
    }

    $ch = curl_init(rtrim(EHRAZINO_BASE_URL, '/') . $path);
    $opts = [
        CURLOPT_CUSTOMREQUEST => $method,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => (int) ($options['timeout'] ?? EHRAZINO_TIMEOUT),
        CURLOPT_CONNECTTIMEOUT => 15,
        CURLOPT_SSL_VERIFYPEER => EHRAZINO_SSL_VERIFY,
        CURLOPT_SSL_VERIFYHOST => EHRAZINO_SSL_VERIFY ? 2 : 0,
        CURLOPT_USERAGENT => 'ehrazino-php-sdk/' . EHRAZINO_SDK_VERSION,
    ];
    if ($method !== 'GET') {
        if (count($files) > 0) {
            // multipart: فیلدهای ساده متن، فایل‌ها CURLFile. شیء (پلاک) در multipart نیست.
            $form = [];
            foreach ($json as $k => $v) {
                $form[$k] = is_array($v) ? json_encode($v, JSON_UNESCAPED_UNICODE) : (string) $v;
            }
            foreach ($files as $k => $filePath) {
                if (!is_string($filePath) || !is_readable($filePath)) {
                    curl_close($ch);
                    return ehrazino_result(false, 'file_not_readable', 'فایل خوانده نمی‌شود: ' . (string) $filePath, null, null, null, 0);
                }
                // فقط نام فایل، نه مسیر کامل: پیش‌فرض CURLFile مسیر سرور مشتری را می‌فرستد.
                $form[$k] = new CURLFile($filePath, 'application/octet-stream', basename($filePath));
            }
            $opts[CURLOPT_POSTFIELDS] = $form;
        } else {
            $headers[] = 'Content-Type: application/json';
            $opts[CURLOPT_POSTFIELDS] = json_encode((object) $json, JSON_UNESCAPED_UNICODE);
        }
    }
    $opts[CURLOPT_HTTPHEADER] = $headers;
    curl_setopt_array($ch, $opts);

    $raw = curl_exec($ch);
    $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    if ($raw === false) {
        $error = curl_error($ch);
        curl_close($ch);
        return ehrazino_result(false, 'network_error', 'پاسخی نیامد: ' . $error, null, null, null, 0);
    }
    curl_close($ch);

    $body = json_decode((string) $raw, true);
    if (!is_array($body) || !array_key_exists('ok', $body)) {
        return ehrazino_result(false, 'invalid_response', 'پاسخ JSON معتبر نبود (HTTP ' . $status . ').', null, null, null, $status);
    }
    $billing = isset($body['billing']) && is_array($body['billing']) ? $body['billing'] : null;
    $requestId = isset($body['requestId']) && is_string($body['requestId']) ? $body['requestId'] : null;
    if ($body['ok'] === true) {
        // موجودی (/api/v1/balance/) بی data است؛ همان بدنه برمی‌گردد.
        $data = array_key_exists('data', $body) ? $body['data'] : $body;
        return ehrazino_result(true, 'ok', '', $data, $billing, $requestId, $status);
    }
    $error = isset($body['error']) && is_array($body['error']) ? $body['error'] : [];
    return ehrazino_result(
        false,
        (string) ($error['code'] ?? 'unknown_error'),
        (string) ($error['message'] ?? ''),
        $error,
        $billing,
        $requestId,
        $status
    );
}

function ehrazino_result(bool $success, string $code, string $message, $data, ?array $billing, ?string $requestId, int $status): array
{
    return [
        'success' => $success,
        'code' => $code,
        'message' => $message,
        'data' => $data,
        'billing' => $billing,
        'request_id' => $requestId,
        'http_status' => $status,
    ];
}

/** موجودی قابل خرج و مبلغ قفل‌شده، به ریال. مبلغی کسر نمی‌شود. */
function ehrazino_balance(array $options = []): array
{
    return ehrazino_request('GET', '/api/v1/balance/', [], [], $options);
}
