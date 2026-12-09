<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

final class AuditLogger
{
    private const REDACT = [
        'password', 'password_confirmation', 'current_password', 'new_password',
        'token', '_token', 'api_key', 'secret', 'two_factor_secret', 'recovery_codes',
        'authorization', 'cookie', 'nim', 'phone', 'telepon',
    ];

    public static function log(
        string $action,
        ?Request $request = null,
        ?int $userId = null,
        ?string $entityType = null,
        ?int $entityId = null,
        array $detail = [],
        bool $strict = false,
    ): void {
        $request ??= request();

        try {
            DB::table('audit_logs')->insert([
                'user_id' => $userId ?? $request->user()?->id,
                'action' => mb_substr($action, 0, 60),
                'entity_type' => $entityType !== null ? mb_substr($entityType, 0, 40) : null,
                'entity_id' => $entityId,
                'ip' => $request->ip(),
                'user_agent' => mb_substr((string) $request->userAgent(), 0, 255),
                'detail' => $detail === [] ? null : json_encode(self::redact($detail), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'created_at' => now(),
            ]);
        } catch (\Throwable $exception) {
            Log::error('audit_log_failed', ['action' => $action, 'error' => $exception::class]);
            if ($strict) {
                throw $exception;
            }
        }
    }

    private static function redact(array $data): array
    {
        foreach ($data as $key => $value) {
            if (is_string($key) && in_array(strtolower($key), self::REDACT, true)) {
                $data[$key] = '[disembunyikan]';
            } elseif (is_array($value)) {
                $data[$key] = self::redact($value);
            }
        }

        return $data;
    }
}
