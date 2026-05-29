<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\SalesPortalService;
use Illuminate\Http\Request;

class VfsAppointmentController extends Controller
{
    protected $salesService;

    public function __construct(SalesPortalService $salesService)
    {
        $this->salesService = $salesService;
    }

    public function index(Request $request)
    {
        $allAppointments = $this->salesService->getVfsAppointments();
        
        $status = $request->query('status', 'all');
        $appointments = $allAppointments;
        
        if ($status !== 'all') {
            $appointments = $appointments->filter(function ($app) use ($status) {
                $processingStatus = strtolower($app['processing_status'] ?? 'pending');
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

        return view('admin.vfs.index', compact('appointments', 'status', 'allAppointments'));
    }

    public function show($id)
    {
        $appointment = $this->salesService->getVfsAppointmentDetails($id);

        if (!$appointment) {
            return back()->with('error', 'Appointment not found on Sales Portal');
        }

        return view('admin.vfs.show', compact('appointment'));
    }

    public function updateStatus(Request $request, $id)
    {
        $appointment = $this->salesService->getVfsAppointmentDetails($id);
        if (!$appointment) {
            return back()->with('error', 'Appointment not found');
        }

        $validated = $request->validate([
            'processing_status' => 'required|in:completed,cancelled',
            'vfs_doc' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
            'verified_reciept' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
            'rejected_reciept' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
        ]);

        // Final actions only allowed if status is 'Under Review'
        if (strtolower($appointment['processing_status'] ?? '') !== 'under review') {
            return back()->with('error', 'Actions are locked until the appointment is moved to Under Review.');
        }

        $files = $request->only(['vfs_doc', 'verified_reciept', 'rejected_reciept']);

        $success = $this->salesService->updateVfsStatus($id, $validated['processing_status'], $files);

        if ($success) {
            return back()->with('success', 'Processing status updated successfully');
        }
        return back()->with('error', 'Failed to update processing status');
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'appointment_date' => 'required|date',
            'appointment_time' => 'required',
            'description'      => 'nullable|string',
        ]);

        $success = $this->salesService->updateVfsAppointmentDetails($id, $validated);

        if ($success) {
            return back()->with('success', 'Appointment schedule updated successfully');
        }
        return back()->with('error', 'Failed to update appointment schedule');
    }

    public function process(Request $request, $id)
    {
        $validated = $request->validate([
            'vfs_app_id' => 'required|string|max:50',
            'govt_fees'  => 'nullable|array',
            'govt_fees.*.amount' => 'nullable|numeric|min:0',
            'govt_fees.*.transaction_no' => 'nullable|string',
            'govt_fees.*.payment_proof' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
            'govt_fees.*.govt_fee_description' => 'nullable|string|max:255',
            'govt_fees.*.existing_payment_proof' => 'nullable|string',
        ]);

        $success = $this->salesService->processVfsAppointment($id, $validated['vfs_app_id'], $request->govt_fees ?? []);

        if ($success) {
            return back()->with('success', 'Appointment processing started successfully');
        }
        return back()->with('error', 'Failed to start appointment processing');
    }

    public function updateVfsRef(Request $request, $id)
    {
        $validated = $request->validate([
            'vfs_app_id' => 'required|string|max:50',
        ]);

        $success = $this->salesService->updateVfsRef($id, $validated['vfs_app_id']);

        if ($success) {
            return back()->with('success', 'VFS Reference updated successfully');
        }
        return back()->with('error', 'Failed to update VFS Reference');
    }
}
