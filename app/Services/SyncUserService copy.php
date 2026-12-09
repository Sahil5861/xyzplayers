<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SyncUserService
{
    protected string $baseUrl = 'https://dash.zx24.net/sync';

    /**
     * Sync user to ZX24
     */
    public function sync(array $data)
    {
        try {

            $response = Http::withoutVerifying()
                ->timeout(30)
                ->connectTimeout(10)
                ->post(
                    rtrim($this->baseUrl, '/') . '/user',
                    [
                        'data'   => $data,
                        'secret' => env('SYNC_SECRET'),
                    ]
                );

            if (!$response->successful()) {

                Log::error('ZX24 User Sync Failed', [
                    'status' => $response->status(),
                    'body'   => $response->body(),
                    'data'   => $data,
                ]);

                throw new \Exception(
                    'ZX24 Sync Failed: ' . $response->status()
                );
            }

            Log::info('ZX24 User Synced Successfully', [
                'email' => $data['email'] ?? null,
            ]);

            return $response->json();

        } catch (\Exception $e) {

            Log::error('ZX24 User Sync Exception', [
                'error' => $e->getMessage(),
                'data'  => $data,
            ]);

            throw $e;
        }
    }
}