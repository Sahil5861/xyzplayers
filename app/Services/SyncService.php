<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SyncService
{
    protected $urls = [
        'https://dashboard.cpplayers.com/sync',
        'https://dash.zx24.net/sync',
    ];

    public function post($endpoint, $data = [], $errorMessage = 'Sync Failed')
    {
        $responses = [];

        foreach ($this->urls as $url) {

            try {

                $response = Http::timeout(30)->post(
                    rtrim($url, '/') . '/' . ltrim($endpoint, '/'),
                    [
                        'data'   => $data,
                        'secret' => env('SYNC_SECRET'),
                    ]
                );

                if (!$response->successful()) {
                    Log::error($errorMessage, [
                        'url'    => $url,
                        'status' => $response->status(),
                        'body'   => $response->body(),
                    ]);
                }

                $responses[] = $response;

            } catch (\Exception $e) {

                Log::error($errorMessage, [
                    'url'   => $url,
                    'error' => $e->getMessage(),
                ]);

                $responses[] = false;
            }
        }

        return $responses;
    }
}
