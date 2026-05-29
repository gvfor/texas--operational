<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\SalesPortalService;
use Illuminate\Http\Request;

class HolidayPackageController extends Controller
{
    protected $salesService;

    public function __construct(SalesPortalService $salesService)
    {
        $this->salesService = $salesService;
    }

    public function index(Request $request)
    {
        $allPackages = $this->salesService->getHolidayPackages();
        
        $status = $request->query('status', 'all');
        $packages = $allPackages;
        
        if ($status !== 'all') {
            $packages = $packages->filter(function ($pkg) use ($status) {
                $processingStatus = strtolower($pkg['processing_status'] ?? 'pending');
                $normalizedStatus = str_replace(' ', '_', $processingStatus);
                
                if ($status === 'success') {
                    return in_array($normalizedStatus, ['approved', 'completed', 'success', 'confirmed']);
                }
                if ($status === 'under_review') {
                    return in_array($normalizedStatus, ['under_review', 'processing']);
                }
                if ($status === 'rejected') {
                    return in_array($normalizedStatus, ['rejected', 'cancelled']);
                }
                if ($status === 'pending') {
                    return $normalizedStatus === 'pending';
                }
                return true;
            });
        }

        return view('admin.holiday.index', compact('packages', 'status', 'allPackages'));
    }

    public function show($id)
    {
        $package = $this->salesService->getHolidayPackageDetails($id);

        if (!$package) {
            return back()->with('error', 'Package not found on Sales Portal');
        }

        return view('admin.holiday.show', compact('package'));
    }

    public function updateStatus(Request $request, $id)
    {
        $package = $this->salesService->getHolidayPackageDetails($id);
        if (!$package) {
            return back()->with('error', 'Package not found');
        }

        $validated = $request->validate([
            'processing_status' => 'required|in:completed,cancelled',
        ]);

        // Final actions only allowed if status is 'Under Review'
        if (strtolower($package['processing_status'] ?? '') !== 'under review') {
            return back()->with('error', 'Actions are locked until the package is moved to Under Review.');
        }

        $success = $this->salesService->updateHolidayStatus($id, $validated['processing_status']);

        if ($success) {
            return back()->with('success', 'Processing status updated successfully');
        }
        return back()->with('error', 'Failed to update processing status');
    }

    public function process(Request $request, $id)
    {
        $validated = $request->validate([
            'holiday_app_id' => 'required|string|max:50',
            'govt_fees'  => 'nullable|array',
            'govt_fees.*.amount' => 'nullable|numeric|min:0',
            'govt_fees.*.transaction_no' => 'nullable|string',
            'govt_fees.*.payment_proof' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
            'govt_fees.*.govt_fee_description' => 'nullable|string|max:255',
            'govt_fees.*.existing_payment_proof' => 'nullable|string',
        ]);

        $success = $this->salesService->processHolidayPackage($id, $validated['holiday_app_id'], $request->govt_fees ?? []);

        if ($success) {
            return back()->with('success', 'Holiday package is now Under Review');
        }
        return back()->with('error', 'Failed to start processing');
    }

    public function updateAppId(Request $request, $id)
    {
        $validated = $request->request->all();
        $request->validate([
            'holiday_app_id' => 'required|string|max:50',
        ]);

        $success = $this->salesService->updateHolidayAppId($id, $request->input('holiday_app_id'));

        if ($success) {
            return back()->with('success', 'Holiday App ID updated successfully');
        }
        return back()->with('error', 'Failed to update Holiday App ID');
    }

    public function uploadDocuments(Request $request, $id)
    {
        $request->validate([
            'docs' => 'required|array|min:1',
            'docs.*.service_name' => 'required|string|max:100',
            'docs.*.file' => 'required|file|max:10240',
        ]);

        $success = $this->salesService->uploadHolidayDocuments($id, $request->docs);

        if ($success) {
            return back()->with('success', 'Documents uploaded successfully');
        }
        return back()->with('error', 'Failed to upload documents');
    }
}
