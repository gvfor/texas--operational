<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\VisaApiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

use Illuminate\Routing\Controllers\HasMiddleware; 
use Illuminate\Routing\Controllers\Middleware;

class VisaController extends Controller
{
    protected $visaApi;

    public function __construct(VisaApiService $visaApi)
    {
        $this->middleware('auth');
        // $this->middleware('can:manage-visas'); // Add authorization middleware
        $this->visaApi = $visaApi;
    }

    /**
     * Display a listing of visa applications.
     *
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function index()
    {
        try {
            $visaApplications = $this->visaApi->getVisaApplications();
            
            return view('admin.visa.visas', [
                'visaApplications' => $visaApplications,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to fetch visa applications', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return redirect()->back()
                ->with('error', 'Unable to load visa applications. Please try again later.');
        }
    }

    /**
     * Display the specified visa application.
     *
     * @param int $id
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function show($id)
    {
        try {
            // Validate ID is numeric
            if (!is_numeric($id) || $id <= 0) {
                return redirect()->route('admin.visas.index')
                    ->with('error', 'Invalid application ID.');
            }

            $application = $this->visaApi->getApplicationDetails($id);

            if (!$application) {
                Log::warning('Application not found', ['application_id' => $id]);
                return redirect()->route('admin.visas.index')
                    ->with('error', 'Application not found.');
            }

            return view('admin.visa.manage-visa-application', compact('application'));
        } catch (\Exception $e) {
            Log::error('Failed to fetch application details', [
                'application_id' => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return redirect()->route('admin.visas.index')
                ->with('error', 'Unable to load application details. Please try again later.');
        }
    }

    public function process(Request $request)
    {
        $validated = $request->validate([
            'application_id'     => 'required|integer',
            'gov_application_no' => 'required|string|max:50',
        ]);

        $success = $this->visaApi->markAsProcessing(
            $validated['application_id'],
            $validated['gov_application_no'],
            auth()->user()->name
        );

        if ($success) {
            return redirect()->back()->with('success', 'Application updated to Under Review.');
        }

        return redirect()->back()->with('error', 'Failed to update application status.');
    }

    /**
     * Approve a visa application.
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function approve(Request $request)
    {
        try {
            // Validate request
            $validated = $request->validate([
                'application_id' => 'required|integer|min:1',
                'visa_document' => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240', // 10MB max
                'desc_note' => 'nullable|string|max:1000'
            ]);

            DB::beginTransaction();
            
            try {
                // Send staff username instead of ID
                $success = $this->visaApi->approveApplication(
                    $validated['application_id'], 
                    $request->file('visa_document'), 
                    $validated['desc_note'] ?? null,
                    auth()->user()->name // Send username as string
                );

                if ($success) {
                    DB::commit();
                    
                    Log::info('Application approved', [
                        'application_id' => $validated['application_id'],
                        'admin_username' => auth()->user()->name
                    ]);
                    
                    return redirect()->back()
                        ->with('success', 'Application has been approved successfully!');
                }
                
                DB::rollBack();
                Log::warning('Failed to approve application', [
                    'application_id' => $validated['application_id']
                ]);
                
                return redirect()->back()
                    ->with('error', 'Failed to approve application. Please try again.');
                    
            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }
            
        } catch (ValidationException $e) {
            return redirect()->back()
                ->withErrors($e->errors())
                ->withInput();
                
        } catch (\Exception $e) {
            Log::error('Error approving application', [
                'application_id' => $request->application_id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return redirect()->back()
                ->with('error', 'An error occurred while approving the application. Please try again later.')
                ->withInput();
        }
    }

    /**
     * Reject a visa application.
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function reject(Request $request)
    {
        try {
            // Validate request
            $validated = $request->validate([
                'application_id' => 'required|integer|min:1',
                'rejection_document' => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240', // 10MB max
                'desc_note' => 'required|string|max:1000',
                'refund_note' => 'nullable|string|max:500'
            ]);

            DB::beginTransaction();
            
            try {
                // Send staff username instead of ID
                $success = $this->visaApi->rejectApplication(
                    $validated['application_id'],
                    $request->file('rejection_document'),
                    $validated['desc_note'],
                    $validated['refund_note'] ?? null,
                    auth()->user()->name // Send username as string
                );

                if ($success) {
                    DB::commit();
                    
                    Log::info('Application rejected', [
                        'application_id' => $validated['application_id'],
                        'admin_username' => auth()->user()->name,
                        'reason' => $validated['desc_note']
                    ]);
                    
                    return redirect()->back()
                        ->with('success', 'Application has been rejected.');
                }
                
                DB::rollBack();
                Log::warning('Failed to reject application', [
                    'application_id' => $validated['application_id']
                ]);
                
                return redirect()->back()
                    ->with('error', 'Failed to reject application. Please try again.');
                    
            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }
            
        } catch (ValidationException $e) {
            return redirect()->back()
                ->withErrors($e->errors())
                ->withInput();
                
        } catch (\Exception $e) {
            Log::error('Error rejecting application', [
                'application_id' => $request->application_id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return redirect()->back()
                ->with('error', 'An error occurred while rejecting the application. Please try again later.')
                ->withInput();
        }
    }

    public function pending()
    {
        $allApps = collect($this->visaApi->getVisaApplications());
        $pending = $allApps->filter(fn($a) => $a['application_status'] === 'Pending');

        return view('admin.visa.list', [
            'visaApplications' => $pending,
            'pageTitle' => 'Pending Applications',
            'statusColor' => 'warning'
        ]);
    }

    // 2. APPROVED PAGE
    public function approved()
    {
        $allApps = collect($this->visaApi->getVisaApplications());
        $approved = $allApps->filter(fn($a) => $a['application_status'] === 'Approved');

        return view('admin.visa.list', [
            'visaApplications' => $approved,
            'pageTitle' => 'Approved Visas',
            'statusColor' => 'success'
        ]);
    }

    // 3. REJECTED PAGE
    public function rejected()
    {
        $allApps = collect($this->visaApi->getVisaApplications());
        // Includes both 'Rejected' and 'Failed'
        $rejected = $allApps->filter(fn($a) => in_array($a['application_status'], ['Rejected', 'Failed']));

        return view('admin.visa.list', [
            'visaApplications' => $rejected,
            'pageTitle' => 'Rejected Applications',
            'statusColor' => 'danger'
        ]);
    }
}