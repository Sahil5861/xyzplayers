<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class SyncUserService
{
    protected array $sites = [
        'https://dash.zx24.net/sync',
        'https://dash.xyzplayers.com/sync'
    ];


    /**
     * Sync user to multiple sites.
     */
    public function sync(array $data): array
    {
        $results = [];

        foreach ($this->sites as $site) {
            $site = rtrim($site, '/');

            try {
                $response = Http::timeout(30)
                    ->connectTimeout(10)
                    ->post($site . '/user', [
                        'data'   => $data,
                        'secret' => env('SYNC_SECRET'),
                    ]);

                if (!$response->successful()) {
                    Log::error('User Sync Failed', [
                        'site'   => $site,
                        'status' => $response->status(),
                        'body'   => $response->body(),
                    ]);

                    $results[$site] = [
                        'success' => false,
                        'status'  => $response->status(),
                    ];

                    continue;
                }

                Log::info('User Synced Successfully', [
                    'site'  => $site,
                    'email' => $data['email'] ?? null,
                ]);

                $results[$site] = [
                    'success'  => true,
                    'status'   => $response->status(),
                    'response' => $response->json(),
                ];

            } catch (Throwable $e) {
                Log::error('User Sync Exception', [
                    'site'  => $site,
                    'error' => $e->getMessage(),
                ]);

                $results[$site] = [
                    'success' => false,
                    'error'   => $e->getMessage(),
                ];

                continue;
            }
        }

        return $results;
    }
}
