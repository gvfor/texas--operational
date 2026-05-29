<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SalesPortalService
{
    protected $baseUrl;
    protected $apiKey;

    public function __construct()
    {
        $this->baseUrl = rtrim(env('SALES_PORTAL_URL'), '/');
        $this->apiKey = env('SALES_PORTAL_KEY');
    }

    // Helper for requests
    private function request()
    {
        return Http::withHeaders([
            'X-OPS-KEY' => $this->apiKey,
            'Accept' => 'application/json'
        ])->timeout(15);
    }

    public function getApplications()
    {
        try {
            $response = $this->request()->get($this->baseUrl . '/sales-visa/applications');
            
            // Log for debugging
            if (!$response->successful()) {
                Log::error('Sales Portal API Error', [
                    'url' => $this->baseUrl . '/sales-visa/applications',
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);
            }
            
            return $response->successful() ? collect($response->json('data.data')) : collect([]);
        } catch (\Exception $e) {
            Log::error('Sales Portal Connection Error: ' . $e->getMessage(), [
                'url' => $this->baseUrl . '/sales-visa/applications',
                'trace' => $e->getTraceAsString()
            ]);
            return collect([]);
        }
    }

    public function getApplicationDetails($id)
    {
        try {
            $response = $this->request()->get($this->baseUrl . "/sales-visa/applications/{$id}");
            return $response->successful() ? $response->json('data') : null;
        } catch (\Exception $e) {
            return null;
        }
    }

    public function updateRemoteStatus($id, $status, $note = null)
    {
        try {
            $response = $this->request()->post($this->baseUrl . "/sales-visa/applications/{$id}/status", [
                'status' => $status,
                'note' => $note
            ]);
            return $response->successful();
        } catch (\Exception $e) {
            return false;
        }
    }

    public function markAsProcessing($id, $govAppNo, $govtFeeAmount = null, $govtFeeTransactionNo = null, $govtFeePaymentProof = null, array $govtFees = [])
    {
        try {
            // First, get the application to find the first applicant
            $application = $this->getApplicationDetails($id);
            
            if (!$application || !isset($application['applicants'][0])) {
                Log::error('No applicants found for application: ' . $id);
                return false;
            }
            
            $firstApplicantId = $application['applicants'][0]['id'];
            
            $request = $this->request();
            if ($govtFeePaymentProof && $govtFeePaymentProof->isValid()) {
                $request->attach('govt_fee_payment_proof', file_get_contents($govtFeePaymentProof->getRealPath()), $govtFeePaymentProof->getClientOriginalName());
            }

            // Attach nested govt_fees fields individually as multipart items to avoid Guzzle nested array error
            foreach ($govtFees as $index => $fee) {
                $amount = $fee['amount'] ?? 0.000;
                $txn = $fee['transaction_no'] ?? '';
                $existingProof = $fee['existing_payment_proof'] ?? '';
                $desc = $fee['govt_fee_description'] ?? '';

                $request->attach("govt_fees[{$index}][amount]", (string)$amount);
                $request->attach("govt_fees[{$index}][transaction_no]", (string)$txn);
                if (!empty($existingProof)) {
                    $request->attach("govt_fees[{$index}][existing_payment_proof]", (string)$existingProof);
                }
                if (!empty($desc)) {
                    $request->attach("govt_fees[{$index}][govt_fee_description]", (string)$desc);
                }

                if (isset($fee['payment_proof']) && $fee['payment_proof'] instanceof \Illuminate\Http\UploadedFile && $fee['payment_proof']->isValid()) {
                    $request->attach(
                        "govt_fees[{$index}][payment_proof]",
                        file_get_contents($fee['payment_proof']->getRealPath()),
                        $fee['payment_proof']->getClientOriginalName()
                    );
                }
            }

            // Call the new endpoint to update visa app ID
            $response = $request->post($this->baseUrl . "/sales-visa/applicants/{$firstApplicantId}/update-visa-id", [
                'visa_app_id' => $govAppNo,
                'processed_by' => auth()->id() ?? 1, // Send user ID
                'govt_fee_amount' => $govtFeeAmount,
                'govt_fee_transaction_no' => $govtFeeTransactionNo,
            ]);
            
            return $response->successful();
        } catch (\Exception $e) {
            Log::error('Failed to mark as processing: ' . $e->getMessage());
            return false;
        }
    }

    public function editGovRef($id, $govAppNo)
    {
        try {
            $application = $this->getApplicationDetails($id);
            
            if (!$application || !isset($application['applicants'][0])) {
                Log::error('No applicants found for application: ' . $id);
                return false;
            }
            
            $firstApplicantId = $application['applicants'][0]['id'];
            
            $response = $this->request()->post($this->baseUrl . "/sales-visa/applicants/{$firstApplicantId}/edit-visa-id", [
                'visa_app_id' => $govAppNo,
                'processed_by' => auth()->id() ?? 1
            ]);
            
            return $response->successful();
        } catch (\Exception $e) {
            Log::error('Failed to edit gov ref: ' . $e->getMessage());
            return false;
        }
    }

    public function approveApplication($id, $file, $note = null)
    {
        try {
            $response = $this->request()
                ->attach(
                    'visa_document',
                    file_get_contents($file->getRealPath()),
                    $file->getClientOriginalName()
                )
                ->post($this->baseUrl . "/sales-visa/applications/{$id}/approve", [
                    'desc_note' => $note,
                    'processed_by' => auth()->id() ?? 1
                ]);
            return $response->successful();
        } catch (\Exception $e) {
            Log::error('Failed to approve application: ' . $e->getMessage());
            return false;
        }
    }

    public function rejectApplication($id, $file, $note, $refundNote = null)
    {
        try {
            $response = $this->request()
                ->attach(
                    'rejection_document',
                    file_get_contents($file->getRealPath()),
                    $file->getClientOriginalName()
                )
                ->post($this->baseUrl . "/sales-visa/applications/{$id}/reject", [
                    'desc_note' => $note,
                    'refund_note' => $refundNote,
                    'processed_by' => auth()->id() ?? 1
                ]);
            return $response->successful();
        } catch (\Exception $e) {
            Log::error('Failed to reject application: ' . $e->getMessage());
            return false;
        }
    }
    // --------------------------------------------------------------------------
    // VFS APPOINTMENTS
    // --------------------------------------------------------------------------
    public function getVfsAppointments()
    {
        try {
            $response = $this->request()->get($this->baseUrl . '/vfs-appointments');
            return $response->successful() ? collect($response->json('data.data')) : collect([]);
        } catch (\Exception $e) {
            Log::error('Sales Portal VFS Error: ' . $e->getMessage());
            return collect([]);
        }
    }

    public function getVfsAppointmentDetails($id)
    {
        try {
            $response = $this->request()->get($this->baseUrl . "/vfs-appointments/{$id}");
            return $response->successful() ? $response->json('data') : null;
        } catch (\Exception $e) {
            return null;
        }
    }

    public function updateVfsStatus($id, $status, $files = [])
    {
        try {
            $request = $this->request();
            
            // Attach files if provided
            foreach ($files as $name => $file) {
                if ($file && $file->isValid()) {
                    $request->attach($name, fopen($file->getRealPath(), 'r'), $file->getClientOriginalName());
                }
            }

            $response = $request->post($this->baseUrl . "/vfs-appointments/{$id}/status", [
                'status' => $status,
                'processed_by' => auth()->id() ?? 1
            ]);
            return $response->successful();
        } catch (\Exception $e) {
            Log::error('Failed to update VFS status: ' . $e->getMessage());
            return false;
        }
    }

    public function updateVfsAppointmentDetails($id, array $data)
    {
        try {
            $response = $this->request()->post($this->baseUrl . "/vfs-appointments/{$id}/update", $data);
            return $response->successful();
        } catch (\Exception $e) {
            Log::error('Failed to update VFS appointment details: ' . $e->getMessage());
            return false;
        }
    }

    public function processVfsAppointment($id, $vfsAppId, array $govtFees = [])
    {
        try {
            $request = $this->request();

            // Attach nested govt_fees fields individually
            foreach ($govtFees as $index => $fee) {
                $amount = $fee['amount'] ?? 0.000;
                $txn = $fee['transaction_no'] ?? '';
                $existingProof = $fee['existing_payment_proof'] ?? '';
                $desc = $fee['govt_fee_description'] ?? '';

                $request->attach("govt_fees[{$index}][amount]", (string)$amount);
                $request->attach("govt_fees[{$index}][transaction_no]", (string)$txn);
                if (!empty($existingProof)) {
                    $request->attach("govt_fees[{$index}][existing_payment_proof]", (string)$existingProof);
                }
                if (!empty($desc)) {
                    $request->attach("govt_fees[{$index}][govt_fee_description]", (string)$desc);
                }

                if (isset($fee['payment_proof']) && $fee['payment_proof'] instanceof \Illuminate\Http\UploadedFile && $fee['payment_proof']->isValid()) {
                    $request->attach(
                        "govt_fees[{$index}][payment_proof]",
                        file_get_contents($fee['payment_proof']->getRealPath()),
                        $fee['payment_proof']->getClientOriginalName()
                    );
                }
            }

            $response = $request->post($this->baseUrl . "/vfs-appointments/{$id}/process", [
                'vfs_app_id' => $vfsAppId,
                'processed_by' => auth()->id() ?? 1
            ]);
            return $response->successful();
        } catch (\Exception $e) {
            Log::error('Failed to process VFS appointment: ' . $e->getMessage());
            return false;
        }
    }

    public function updateVfsRef($id, $vfsAppId)
    {
        try {
            $response = $this->request()->post($this->baseUrl . "/vfs-appointments/{$id}/update-vfs-id", [
                'vfs_app_id' => $vfsAppId,
                'processed_by' => auth()->id() ?? 1
            ]);
            return $response->successful();
        } catch (\Exception $e) {
            Log::error('Failed to update VFS ref: ' . $e->getMessage());
            return false;
        }
    }

    // --------------------------------------------------------------------------
    // HOLIDAY PACKAGES
    // --------------------------------------------------------------------------
    public function getHolidayPackages()
    {
        try {
            $response = $this->request()->get($this->baseUrl . '/holiday-packages');
            return $response->successful() ? collect($response->json('data.data')) : collect([]);
        } catch (\Exception $e) {
            Log::error('Sales Portal Holiday Error: ' . $e->getMessage());
            return collect([]);
        }
    }

    public function getHolidayPackageDetails($id)
    {
        try {
            $response = $this->request()->get($this->baseUrl . "/holiday-packages/{$id}");
            return $response->successful() ? $response->json('data') : null;
        } catch (\Exception $e) {
            return null;
        }
    }

    public function updateHolidayStatus($id, $status)
    {
        try {
            $response = $this->request()->post($this->baseUrl . "/holiday-packages/{$id}/status", [
                'status' => $status,
                'processed_by' => auth()->id() ?? 1
            ]);
            return $response->successful();
        } catch (\Exception $e) {
            Log::error('Failed to update Holiday status: ' . $e->getMessage());
            return false;
        }
    }

    public function processHolidayPackage($id, $holidayAppId, array $govtFees = [])
    {
        try {
            $request = $this->request();

            // Attach nested govt_fees fields individually
            foreach ($govtFees as $index => $fee) {
                $amount = $fee['amount'] ?? 0.000;
                $txn = $fee['transaction_no'] ?? '';
                $existingProof = $fee['existing_payment_proof'] ?? '';
                $desc = $fee['govt_fee_description'] ?? '';

                $request->attach("govt_fees[{$index}][amount]", (string)$amount);
                $request->attach("govt_fees[{$index}][transaction_no]", (string)$txn);
                if (!empty($existingProof)) {
                    $request->attach("govt_fees[{$index}][existing_payment_proof]", (string)$existingProof);
                }
                if (!empty($desc)) {
                    $request->attach("govt_fees[{$index}][govt_fee_description]", (string)$desc);
                }

                if (isset($fee['payment_proof']) && $fee['payment_proof'] instanceof \Illuminate\Http\UploadedFile && $fee['payment_proof']->isValid()) {
                    $request->attach(
                        "govt_fees[{$index}][payment_proof]",
                        file_get_contents($fee['payment_proof']->getRealPath()),
                        $fee['payment_proof']->getClientOriginalName()
                    );
                }
            }

            $response = $request->post($this->baseUrl . "/holiday-packages/{$id}/process", [
                'holiday_app_id' => $holidayAppId,
                'processed_by' => auth()->id() ?? 1
            ]);
            return $response->successful();
        } catch (\Exception $e) {
            Log::error('Failed to process Holiday package: ' . $e->getMessage());
            return false;
        }
    }

    public function updateHolidayAppId($id, $holidayAppId)
    {
        try {
            $response = $this->request()->post($this->baseUrl . "/holiday-packages/{$id}/update-holiday-id", [
                'holiday_app_id' => $holidayAppId,
                'processed_by' => auth()->id() ?? 1
            ]);
            return $response->successful();
        } catch (\Exception $e) {
            Log::error('Failed to update Holiday App ID: ' . $e->getMessage());
            return false;
        }
    }

    public function uploadHolidayDocuments($id, array $documents)
    {
        try {
            $request = $this->request();
            $formData = [];
            
            foreach ($documents as $index => $doc) {
                if (isset($doc['file']) && $doc['file']->isValid()) {
                    $request->attach(
                        "documents[{$index}][file]",
                        file_get_contents($doc['file']->getRealPath()),
                        $doc['file']->getClientOriginalName()
                    );
                    $formData["documents[{$index}][service_name]"] = $doc['service_name'];
                }
            }

            $response = $request->post($this->baseUrl . "/holiday-packages/{$id}/documents", $formData);
            
            return $response->successful();
        } catch (\Exception $e) {
            Log::error('Failed to upload Holiday documents: ' . $e->getMessage());
            return false;
        }
    }
}