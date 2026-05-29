<?php

namespace App\Console\Commands;

use App\Services\SalesPortalService;
use Illuminate\Console\Command;

class TestSalesPortalConnection extends Command
{
    protected $signature = 'test:sales-portal';
    protected $description = 'Test connection to Sales Portal API';

    public function handle()
    {
        $this->info('Testing Sales Portal API Connection...');
        $this->info('URL: ' . env('SALES_PORTAL_URL'));
        $this->info('API Key: ' . (env('SALES_PORTAL_KEY') ? 'Set (***)' : 'NOT SET'));
        $this->newLine();

        try {
            // Make raw HTTP request to see actual response
            $baseUrl = rtrim(env('SALES_PORTAL_URL'), '/');
            $apiKey = env('SALES_PORTAL_KEY');
            
            $this->info('Making raw API request to: ' . $baseUrl . '/sales-visa/applications');
            
            $response = \Illuminate\Support\Facades\Http::withHeaders([
                'X-OPS-KEY' => $apiKey,
                'Accept' => 'application/json'
            ])->timeout(15)->get($baseUrl . '/sales-visa/applications');
            
            $this->info('Response Status: ' . $response->status());
            $this->newLine();
            
            if ($response->successful()) {
                $this->info('Raw Response Body:');
                $this->line($response->body());
                $this->newLine();
                
                // Try to parse the response
                $json = $response->json();
                $this->info('Parsed JSON structure:');
                $this->line(print_r($json, true));
                $this->newLine();
                
                // Check different possible data locations
                $this->info('Checking data locations:');
                $this->line('- $response->json("data"): ' . (isset($json['data']) ? 'EXISTS' : 'NULL'));
                $this->line('- $response->json("data.data"): ' . (isset($json['data']['data']) ? 'EXISTS (count: ' . count($json['data']['data']) . ')' : 'NULL'));
                $this->line('- Direct array: ' . (is_array($json) && !isset($json['data']) ? 'YES (count: ' . count($json) . ')' : 'NO'));
            } else {
                $this->error('API request failed!');
                $this->error('Response: ' . $response->body());
            }

            $this->newLine();
            $this->info('✓ Test completed!');
            return 0;
        } catch (\Exception $e) {
            $this->error('✗ Connection failed: ' . $e->getMessage());
            $this->error($e->getTraceAsString());
            return 1;
        }
    }
}
