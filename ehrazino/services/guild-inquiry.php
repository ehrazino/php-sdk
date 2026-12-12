<?php
// این فایل را generate-sdks.ts ساخته است؛ دستی ویرایش نکنید.

require_once __DIR__ . '/../core.php';

/**
 * استعلام اطلاعات صنف
 *
 * POST /api/v1/guild-inquiry/
 *
 * @param string|null $guild_code شناسهٔ صنفی. ده رقم.
 * @param array $options api_key، timeout، idempotency_key (همه اختیاری)
 * @return array success، code، message، data، billing، request_id، http_status
 */
function ehrazino_guild_inquiry(string $guild_code, array $options = []): array
{
    return ehrazino_request('POST', '/api/v1/guild-inquiry/', [
        'guildCode' => $guild_code,
    ], [

    ], $options);
}
