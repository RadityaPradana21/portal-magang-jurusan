<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Menulis ke tabel audit_logs (append-only). Dipanggil dari controller untuk aksi sensitif:
 *   AuditLogger::log('job.approve', $request, entityType: 'job_posting', entityId: $job->id);
 *   AuditLogger::log('login.failed', $request, detail: ['email' => $email]);
 * Butir Indeks KAMI: 6.9, 6.10, 6.11.
 */
final class AuditLogger
{
    /** Kunci (huruf kecil) yang nilainya tidak boleh masuk log. */
    private const REDACT = [
        'password', 'password_confirmation', 'current_password', 'new_password',
        'token', '_token', 'api_key', 'secret', 'two_factor_secret', 'recovery_codes',
        'authorization', 'cookie', 'nim', 'phone', 'telepon',
    ];

    /**
     * @param bool $strict true = lempar exception jika log gagal ditulis (pakai untuk aksi
     *                     yang tidak boleh terjadi tanpa jejak, mis. approve/unduh CV).
     */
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
                'user_id'     => $userId ?? $request->user()?->id,
                'action'      => mb_substr($action, 0, 60),
                'entity_type' => $entityType !== null ? mb_substr($entityType, 0, 40) : null,
                'entity_id'   => $entityId,
                'ip'          => $request->ip(),
                'user_agent'  => mb_substr((string) $request->userAgent(), 0, 255),
                'detail'      => $detail === [] ? null : json_encode(self::redact($detail), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            ]);
        } catch (\Throwable $e) {
            Log::error('audit_log_failed', ['action' => $action, 'error' => $e::class]);
            if ($strict) {
                throw $e;
            }
        }
    }

    /** Ganti nilai kunci sensitif (rekursif) dengan penanda. */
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
