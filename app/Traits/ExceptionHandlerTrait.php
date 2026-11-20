<?php

declare(strict_types=1);

namespace App\Traits;

use Closure;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

trait ExceptionHandlerTrait
{
    /**
     * Membungkus eksekusi logika dalam database transaction dengan error handling terpusat.
     *
     * @template T
     * @param Closure(): T $callback
     * @param string $logContext
     * @return T
     * @throws Throwable
     */
    protected function executeInTransaction(Closure $callback, string $logContext = 'Database Transaction')
    {
        DB::beginTransaction();

        try {
            $result = $callback();
            DB::commit();

            return $result;
        } catch (Throwable $e) {
            DB::rollBack();
            Log::error("[{$logContext}] Error: " . $e->getMessage(), [
                'exception' => $e,
                'trace'     => $e->getTraceAsString(),
            ]);

            throw $e;
        }
    }

    /**
     * Menjalankan aksi yang aman dari kegagalan (misal: pengiriman email sekunder)
     * tanpa melempar exception ke alur utama, namun tetap mencatat log error.
     *
     * @param Closure(): void $callback
     * @param string $logContext
     * @return void
     */
    protected function executeSafely(Closure $callback, string $logContext = 'Safe Execution'): void
    {
        try {
            $callback();
        } catch (Throwable $e) {
            Log::error("[{$logContext}] Suppressed Error: " . $e->getMessage(), [
                'exception' => $e,
            ]);
        }
    }
}
