<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\SalesPortalService;
use Illuminate\Http\Request;

class SalesVisaController extends Controller
{
    protected $salesService;

    public function __construct(SalesPortalService $salesService)
    {
        $this->salesService = $salesService;
    }

    public function index(Request $request)
    {
        // Fetch data directly from Sales Portal API (now includes visa_pack_name)
        try {
            $allApplications = $this->salesService->getApplications();
            
            // Check if the API returned an empty result
            if ($allApplications->isEmpty()) {
                \Log::warning('Sales Portal API returned empty data');
            }

            $status = $request->query('status', 'all');
            
            $applications = $allApplications;
            if ($status !== 'all') {
                $applications = $applications->filter(function ($app) use ($status) {
                    $primary = $app['applicants'][0] ?? null;
                    $processingStatus = strtolower($primary['processing_status'] ?? $app['processing_status'] ?? 'pending');
                    
                    // Normalize space to underscore to ensure consistent matching
                    $normalizedStatus = str_replace(' ', '_', $processingStatus);
                    
                    if ($status === 'success') {
                        return $normalizedStatus === 'approved';
                    }
                    if ($status === 'under_review') {
                        return in_array($normalizedStatus, ['under_review', 'processing']);
                    }
                    if ($status === 'rejected') {
                        return $normalizedStatus === 'rejected';
                    }
                    if ($status === 'pending') {
                        return $normalizedStatus === 'pending';
                    }
                    return true;
                });
            }
            
            // Pass to view
            return view('admin.sales-visa.index', compact('applications', 'status', 'allApplications'));
        } catch (\Exception $e) {
            \Log::error('Error in SalesVisaController::index: ' . $e->getMessage());
            return back()->with('error', 'Failed to connect to Sales Portal: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $application = $this->salesService->getApplicationDetails($id);

        if (!$application) {
            return back()->with('error', 'Application not found on Sales Portal');
        }

        return view('admin.sales-visa.show', compact('application'));
    }

    public function process(Request $request, $id)
    {
        $validated = $request->validate([
            'gov_application_no' => 'required|string|max:50',
            'govt_fee_amount' => 'nullable|numeric|min:0',
            'govt_fee_transaction_no' => 'nullable|string|max:100',
            'govt_fee_payment_proof' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
            'govt_fees' => 'nullable|array',
            'govt_fees.*.amount' => 'nullable|numeric|min:0',
            'govt_fees.*.transaction_no' => 'nullable|string|max:100',
            'govt_fees.*.payment_proof' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
            'govt_fees.*.existing_payment_proof' => 'nullable|string',
            'govt_fees.*.govt_fee_description' => 'nullable|string|max:255',
        ]);

        $govtFees = $request->input('govt_fees', []);
        $govtFeesFiles = $request->file('govt_fees', []);

        foreach ($govtFeesFiles as $index => $fileData) {
            if (isset($fileData['payment_proof'])) {
                if (!isset($govtFees[$index])) {
                    $govtFees[$index] = [];
                }
                $govtFees[$index]['payment_proof'] = $fileData['payment_proof'];
            }
        }

        $success = $this->salesService->markAsProcessing(
            $id, 
            $validated['gov_application_no'],
            $validated['govt_fee_amount'] ?? null,
            $validated['govt_fee_transaction_no'] ?? null,
            $request->file('govt_fee_payment_proof'),
            $govtFees
        );

        if ($success) {
            return back()->with('success', 'Application marked as Under Review');
        }
        return back()->with('error', 'Failed to update application status');
    }

    public function updateGovRef(Request $request, $id)
    {
        $validated = $request->validate([
            'gov_application_no' => 'required|string|max:50',
        ]);

        $success = $this->salesService->editGovRef($id, $validated['gov_application_no']);

        if ($success) {
            return back()->with('success', 'Government Reference updated successfully');
        }
        return back()->with('error', 'Failed to update Government Reference');
    }

    public function approve(Request $request, $id)
    {
        $validated = $request->validate([
            'visa_document' => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240',
            'desc_note' => 'nullable|string|max:1000'
        ]);

        $success = $this->salesService->approveApplication(
            $id,
            $request->file('visa_document'),
            $validated['desc_note'] ?? null
        );

        if ($success) {
            return back()->with('success', 'Application approved successfully');
        }
        return back()->with('error', 'Failed to approve application');
    }

    public function reject(Request $request, $id)
    {
        $validated = $request->validate([
            'rejection_document' => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240',
            'desc_note' => 'required|string|max:1000',
            'refund_note' => 'nullable|string|max:500'
        ]);

        $success = $this->salesService->rejectApplication(
            $id,
            $request->file('rejection_document'),
            $validated['desc_note'],
            $validated['refund_note'] ?? null
        );

        if ($success) {
            return back()->with('success', 'Application rejected');
        }
        return back()->with('error', 'Failed to reject application');
    }
}