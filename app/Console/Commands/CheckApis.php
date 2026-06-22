<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use App\Models\Api;
use App\Models\ApiLog;

class CheckApis extends Command
{
    protected $signature = 'apis:check';
    protected $description = 'Monitor all APIs';

    public function handle()
    {
        $apis = Api::where('is_active', 1)->get();

        foreach ($apis as $api) {

            try {

                $startTime = microtime(true);

                $response = Http::timeout(10)->get($api->url);

                $responseTime = round(
                    (microtime(true) - $startTime) * 1000
                );

                ApiLog::create([
                    'api_id' => $api->id,
                    'status' => $response->successful()
                        ? 'online'
                        : 'offline',
                    'status_code' => $response->status(),
                    'response_time' => $responseTime,
                    'checked_at' => now(),
                    'error_message' => null
                ]);

                $this->info(
                    "{$api->name} - {$response->status()} - {$responseTime}ms"
                );

            } catch (\Exception $e) {

                ApiLog::create([
                    'api_id' => $api->id,
                    'status' => 'offline',
                    'status_code' => null,
                    'response_time' => null,
                    'checked_at' => now(),
                    'error_message' => $e->getMessage()
                ]);

                $this->error(
                    "{$api->name} - FAILED"
                );
            }
        }

        return Command::SUCCESS;
    }
}