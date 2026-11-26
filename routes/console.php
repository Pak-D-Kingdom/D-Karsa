<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::call(function (): void {
    $baseUrl = rtrim((string) config('services.ai_engine.url'), '/');

    try {
        $response = Http::acceptJson()->timeout(5)->get($baseUrl.'/api/v1/health/ready');
        $payload = $response->json();

        if ($response->successful() && ($payload['status'] ?? null) === 'ready') {
            Log::info('dkarsa.ai_engine.ready', ['latency_ms' => data_get($payload, 'gateway.latency_ms')]);

            return;
        }

        Log::warning('dkarsa.ai_engine.degraded', ['http_status' => $response->status()]);
    } catch (\Throwable $exception) {
        Log::warning('dkarsa.ai_engine.unreachable', ['exception' => $exception->getMessage()]);
    }
})->name('dkarsa-ai-engine-health-check')->everyFiveMinutes()->withoutOverlapping();
