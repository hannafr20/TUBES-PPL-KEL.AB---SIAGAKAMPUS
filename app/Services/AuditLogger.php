<?php

namespace App\Services;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

/**
 * Pencatat audit yang AMAN: tidak akan pernah membuat request gagal.
 * - Bila tabel `audit_logs` sudah ada (PBI-10) -> tulis ke tabel.
 * - Bila belum ada -> cukup tulis ke storage/logs/laravel.log.
 * Kolom yang tidak ada di tabel otomatis dilewati.
 */
class AuditLogger
{
    public static function record(string $action, string $description = ''): void
    {
        try {
            $user = Auth::user();
            $data = [
                'user_id'     => $user?->id,
                'action'      => $action,
                'description' => $description,
                'ip_address'  => request()->ip(),
                'user_agent'  => substr((string) request()->userAgent(), 0, 255),
                'created_at'  => now(),
                'updated_at'  => now(),
            ];

            Log::info("[AUDIT] {$action}: {$description}", ['user_id' => $user?->id, 'ip' => $data['ip_address']]);

            if (Schema::hasTable('audit_logs')) {
                $columns = Schema::getColumnListing('audit_logs');
                DB::table('audit_logs')->insert(array_intersect_key($data, array_flip($columns)));
            }
        } catch (\Throwable $e) {
            Log::warning('AuditLogger gagal: ' . $e->getMessage());
        }
    }
}