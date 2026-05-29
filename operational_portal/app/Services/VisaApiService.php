<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class VisaApiService
{
    protected $baseUrl;
    protected $token;
    protected $verifySSL;

    public function __construct()
    {
        $this->baseUrl = rtrim(config('services.texas.base_url'), '/');
        $this->token = config('services.texas.token');
        $this->verifySSL = config('services.texas.verify_ssl', false);
        
        Log::info('VisaApiService initialized', [
            'base_url' => $this->baseUrl,
            'token_present' => !empty($this->token),
            'token_preview' => $this->token ? substr($this->token, 0, 10) . '...' : 'MISSING',
            'verify_ssl' => $this->verifySSL
        ]);
    }

    // 1. Get List - WITH SAFE DEBUG LOGGING
    public function getVisaApplications(): array
    {
        try {
            Log::info('Fetching visa applications', [
                'url' => $this->baseUrl . '/visa-applications'
            ]);

            $response = Http::withToken($this->token)
                ->withOptions(['verify' => $this->verifySSL])
                ->timeout(30)
                ->get($this->baseUrl . '/visa-applications');
            
            Log::info('API Response', [
                'status' => $response->status(),
                'successful' => $response->successful(),
                'body_length' => strlen($response->body())
            ]);

            if ($response->successful()) {
                $jsonData = $response->json();
                
                // DEBUG: Safe logging - check if null first
                Log::info('DEBUG: Response is null?', [
                    'is_null' => is_null($jsonData),
                    'is_array' => is_array($jsonData),
                    'type' => gettype($jsonData)
                ]);
                
                if (is_array($jsonData)) {
                    Log::info('DEBUG: Response structure', [
                        'top_level_keys' => array_keys($jsonData),
                        'has_success' => isset($jsonData['success']),
                        'success_value' => $jsonData['success'] ?? 'not set',
                        'has_data' => isset($jsonData['data']),
                    ]);
                    
                    // Check data key
                    if (isset($jsonData['data'])) {
                        Log::info('DEBUG: Data key info', [
                            'data_type' => gettype($jsonData['data']),
                            'data_is_array' => is_array($jsonData['data']),
                        ]);
                        
                        if (is_array($jsonData['data'])) {
                            Log::info('DEBUG: Data structure', [
                                'data_keys' => array_keys($jsonData['data']),
                                'has_nested_data' => isset($jsonData['data']['data']),
                            ]);
                            
                            // Check nested data
                            if (isset($jsonData['data']['data'])) {
                                Log::info('DEBUG: Nested data', [
                                    'nested_type' => gettype($jsonData['data']['data']),
                                    'nested_is_array' => is_array($jsonData['data']['data']),
                                    'nested_count' => is_array($jsonData['data']['data']) ? count($jsonData['data']['data']) : 0,
                                ]);
                            }
                        }
                    }
                } else {
                    Log::error('DEBUG: Response is not an array!', [
                        'raw_body' => substr($response->body(), 0, 500)
                    ]);
                }
                
                // Try to extract applications
                $applications = [];
                
                if (is_array($jsonData) && isset($jsonData['data'])) {
                    if (is_array($jsonData['data']) && isset($jsonData['data']['data'])) {
                        $applications = $jsonData['data']['data'];
                    } elseif (is_array($jsonData['data'])) {
                        $applications = $jsonData['data'];
                    }
                }
                
                Log::info('Applications extracted', [
                    'count' => count($applications),
                    'first_id' => isset($applications[0]['id']) ? $applications[0]['id'] : 'none'
                ]);
                
                return $applications;
            }
            
            Log::error('API request failed', [
                'status' => $response->status(),
                'body' => substr($response->body(), 0, 500)
            ]);
            
            return [];
            
        } catch (\Exception $e) {
            Log::error('Exception in getVisaApplications', [
                'error' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile()
            ]);
            return [];
        }
    }

    // 2. Get Single Detail
    public function getApplicationDetails($id)
    {
        try {
            $response = Http::withToken($this->token)
                ->withOptions(['verify' => $this->verifySSL])
                ->timeout(30)
                ->get($this->baseUrl . '/visa-applications/' . $id);
            
            if ($response->successful()) {
                $jsonData = $response->json();
                return is_array($jsonData) && isset($jsonData['data']) ? $jsonData['data'] : null;
            }
            
            return null;
        } catch (\Exception $e) {
            Log::error('Exception in getApplicationDetails', ['error' => $e->getMessage()]);
            return null;
        }
    }

    // 5. Approve Application
    public function approveApplication($id, $file, $note, $staffUsername)
    {
        try {
            $response = Http::withToken($this->token)
                ->withOptions(['verify' => $this->verifySSL])
                ->attach(
                    'visa_document', 
                    file_get_contents($file->getRealPath()), 
                    $file->getClientOriginalName()
                )
                ->post($this->baseUrl . "/visa-applications/{$id}/approve", [
                    'desc_note'    => $note,
                    'processed_by' => $staffUsername,
                ]);

            Log::info('Approve application API call', [
                'application_id' => $id,
                'staff_username' => $staffUsername,
                'status' => $response->status(),
                'successful' => $response->successful()
            ]);

            return $response->successful();
        } catch (\Exception $e) {
            Log::error('Exception in approveApplication', [
                'application_id' => $id,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    // 6. Reject Application
    public function rejectApplication($id, $file, $note, $refundNote, $staffUsername)
    {
        try {
            $response = Http::withToken($this->token)
                ->withOptions(['verify' => $this->verifySSL])
                ->attach(
                    'rejection_document', 
                    file_get_contents($file->getRealPath()), 
                    $file->getClientOriginalName()
                )
                ->post($this->baseUrl . "/visa-applications/{$id}/reject", [
                    'desc_note'    => $note,
                    'refund_note'  => $refundNote,
                    'processed_by' => $staffUsername,
                ]);

            Log::info('Reject application API call', [
                'application_id' => $id,
                'staff_username' => $staffUsername,
                'status' => $response->status(),
                'successful' => $response->successful()
            ]);

            return $response->successful();
        } catch (\Exception $e) {
            Log::error('Exception in rejectApplication', [
                'application_id' => $id,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    public function markAsProcessing($id, $govAppNo, $staffName)
    {
        try {
            $response = Http::withToken($this->token)
                ->withOptions(['verify' => $this->verifySSL])
                ->post($this->baseUrl . "/visa-applications/{$id}/process", [
                    'gov_application_no' => $govAppNo,
                    'processed_by'       => $staffName,
                ]);

            return $response->successful();
        } catch (\Exception $e) {
            Log::error('Exception in markAsProcessing', ['error' => $e->getMessage()]);
            return false;
        }
    }
}