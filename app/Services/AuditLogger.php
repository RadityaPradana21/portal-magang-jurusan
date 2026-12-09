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
        'authorization', 'cookie', 'email', 'name', 'original_name', 'stored_name',
        'file_name', 'filename', 'user_id', 'student_id', 'ip', 'user_agent',
        'nim', 'phone', 'telepon',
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
                'ip' => null,
                'user_agent' => null,
                'detail' => $detail === [] ? null : json_encode(self::redact($detail), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'created_at' => now(),
            ]);
        } catch (\Throwable $e) {
            Log::error('audit_log_failed', ['action' => $action, 'error' => $e::class]);
            if ($strict) {
                throw $e;
            }
        }
    }

    public static function redact(array $data): array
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
