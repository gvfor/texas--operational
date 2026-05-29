<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\SalesPortalService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class OperationsDashboardController extends Controller
{
    protected $salesPortal;

    public function __construct(SalesPortalService $salesPortal)
    {
        $this->middleware('auth');
        $this->salesPortal = $salesPortal;
    }

    /**
     * Display the operations dashboard
     */
    public function index()
    {
        try {
            // Fetch data
            $allApplications = $this->salesPortal->getApplications();
            $vfsAppointments = $this->salesPortal->getVfsAppointments();
            $holidayPackages = $this->salesPortal->getHolidayPackages();

            // Calculate statistics
            $stats = $this->calculateStatistics($allApplications);
            $my_stats = $this->calculateMyStatistics($allApplications);
            $vfs_stats = $this->calculateVfsStats($vfsAppointments);
            $holiday_stats = $this->calculateHolidayStats($holidayPackages);

            // Get pending applications that need processing (limit to 10 most recent)
            $pending_applications = $allApplications
                ->filter(function ($app) {
                    $primary = $app['applicants'][0] ?? null;
                    $processingStatus = strtolower($primary['processing_status'] ?? $app['processing_status'] ?? 'pending');
                    $paymentStatus = strtolower($primary['payment_status'] ?? $app['payment_status'] ?? 'pending');
                    
                    return in_array($processingStatus, ['pending', 'under_review', 'processing']) 
                        && in_array($paymentStatus, ['paid', 'confirmed', 'success', 'verified']);
                })
                ->sortByDesc('created_at')
                ->take(10)
                ->values()
                ->toArray();

            return view('admin.dashboard', compact('stats', 'my_stats', 'pending_applications', 'vfs_stats', 'holiday_stats'));

        } catch (\Exception $e) {
            Log::error('Operations Dashboard loading failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return view('admin.dashboard', [
                'stats' => $this->getDefaultStats(),
                'my_stats' => $this->getDefaultMyStats(),
                'vfs_stats' => $this->getDefaultVfsStats(),
                'holiday_stats' => $this->getDefaultHolidayStats(),
                'pending_applications' => []
            ]);
        }
    }

    /**
     * Calculate overall statistics
     */
    private function calculateStatistics($applications)
    {
        $now = Carbon::now();
        $startOfDay = Carbon::today();
        $startOfWeek = Carbon::now()->startOfWeek();
        $startOfMonth = Carbon::now()->startOfMonth();
        
        $totalApplications = $applications->count();

        // Map the processing statuses
        $pendingCount = 0;
        $inProgressCount = 0;
        $totalApproved = 0;
        $totalRejected = 0;

        foreach ($applications as $app) {
            $primary = $app['applicants'][0] ?? null;
            $processingStatus = strtolower($primary['processing_status'] ?? $app['processing_status'] ?? 'pending');
            $normalizedStatus = str_replace(' ', '_', $processingStatus);

            if ($normalizedStatus === 'pending') {
                $pendingCount++;
            } elseif (in_array($normalizedStatus, ['under_review', 'processing'])) {
                $inProgressCount++;
            } elseif (in_array($normalizedStatus, ['approved', 'completed', 'success', 'confirmed'])) {
                $totalApproved++;
            } elseif (in_array($normalizedStatus, ['rejected', 'cancelled'])) {
                $totalRejected++;
            }
        }

        // Approved Today
        $approvedToday = $applications->filter(function ($app) use ($startOfDay) {
            $primary = $app['applicants'][0] ?? null;
            $processingStatus = strtolower($primary['processing_status'] ?? $app['processing_status'] ?? 'pending');
            $normalizedStatus = str_replace(' ', '_', $processingStatus);
            return in_array($normalizedStatus, ['approved', 'completed', 'success', 'confirmed']) && Carbon::parse($app['updated_at'])->gte($startOfDay);
        });
        $approvedTodayCount = $approvedToday->count();
        $approvedTodayAmount = $approvedToday->sum(function ($app) {
            return $app['total_amount'] ?? $app['payable_amount'] ?? 0;
        });

        // This Month Statistics
        $monthApplications = $applications->filter(function ($app) use ($startOfMonth) {
            return Carbon::parse($app['created_at'])->gte($startOfMonth);
        });
        $monthCount = $monthApplications->count();

        $approvedMonth = $monthApplications->filter(function ($app) {
            $primary = $app['applicants'][0] ?? null;
            $processingStatus = strtolower($primary['processing_status'] ?? $app['processing_status'] ?? 'pending');
            $normalizedStatus = str_replace(' ', '_', $processingStatus);
            return in_array($normalizedStatus, ['approved', 'completed', 'success', 'confirmed']);
        })->count();

        $rejectedMonth = $monthApplications->filter(function ($app) {
            $primary = $app['applicants'][0] ?? null;
            $processingStatus = strtolower($primary['processing_status'] ?? $app['processing_status'] ?? 'pending');
            $normalizedStatus = str_replace(' ', '_', $processingStatus);
            return in_array($normalizedStatus, ['rejected', 'cancelled']);
        })->count();

        // Calculate percentages for progress bars
        $approvedPercentage = $totalApplications > 0 ? round(($totalApproved / $totalApplications) * 100, 2) : 0;
        $inProgressPercentage = $totalApplications > 0 ? round(($inProgressCount / $totalApplications) * 100, 2) : 0;
        $pendingPercentage = $totalApplications > 0 ? round(($pendingCount / $totalApplications) * 100, 2) : 0;
        $rejectedPercentage = $totalApplications > 0 ? round(($totalRejected / $totalApplications) * 100, 2) : 0;

        return [
            // Status Counts
            'pending_count' => $pendingCount,
            'in_progress_count' => $inProgressCount,
            'total_approved' => $totalApproved,
            'total_rejected' => $totalRejected,

            // Approved Today
            'approved_today_count' => $approvedTodayCount,
            'approved_today_amount' => number_format($approvedTodayAmount, 2),

            // This Month
            'month_count' => $monthCount,
            'approved_month' => $approvedMonth,
            'rejected_month' => $rejectedMonth,

            // Percentages for charts
            'approved_percentage' => $approvedPercentage,
            'in_progress_percentage' => $inProgressPercentage,
            'pending_percentage' => $pendingPercentage,
            'rejected_percentage' => $rejectedPercentage,

            // Total
            'total_applications' => $totalApplications,
        ];
    }

    /**
     * Calculate current user's statistics
     */
    private function calculateMyStatistics($applications)
    {
        $currentUsername = auth()->user()->name;
        $startOfDay = Carbon::today();
        $startOfWeek = Carbon::now()->startOfWeek();
        $startOfMonth = Carbon::now()->startOfMonth();

        // Filter applications processed by current user
        $myProcessed = $applications->filter(function ($app) use ($currentUsername) {
            return ($app['processed_by'] ?? null) === $currentUsername;
        });

        // Processed today
        $processedToday = $myProcessed->filter(function ($app) use ($startOfDay) {
            return Carbon::parse($app['updated_at'])->gte($startOfDay);
        })->count();

        // Processed this week
        $processedWeek = $myProcessed->filter(function ($app) use ($startOfWeek) {
            return Carbon::parse($app['updated_at'])->gte($startOfWeek);
        })->count();

        // Processed this month
        $processedMonth = $myProcessed->filter(function ($app) use ($startOfMonth) {
            return Carbon::parse($app['updated_at'])->gte($startOfMonth);
        })->count();

        // My approved and rejected counts
        $myApproved = $myProcessed->filter(function ($app) {
            $primary = $app['applicants'][0] ?? null;
            $processingStatus = strtolower($primary['processing_status'] ?? $app['processing_status'] ?? 'pending');
            $normalizedStatus = str_replace(' ', '_', $processingStatus);
            return in_array($normalizedStatus, ['approved', 'completed', 'success', 'confirmed']);
        })->count();

        $myRejected = $myProcessed->filter(function ($app) {
            $primary = $app['applicants'][0] ?? null;
            $processingStatus = strtolower($primary['processing_status'] ?? $app['processing_status'] ?? 'pending');
            $normalizedStatus = str_replace(' ', '_', $processingStatus);
            return in_array($normalizedStatus, ['rejected', 'cancelled']);
        })->count();

        // Approval rate
        $totalProcessed = $myProcessed->count();
        $approvalRate = $totalProcessed > 0 ? round(($myApproved / $totalProcessed) * 100, 2) : 0;

        return [
            'processed_today' => $processedToday,
            'processed_week' => $processedWeek,
            'processed_month' => $processedMonth,
            'my_approved' => $myApproved,
            'my_rejected' => $myRejected,
            'total_processed' => $totalProcessed,
            'approval_rate' => $approvalRate,
        ];
    }

    /**
     * Get default statistics (fallback)
     */
    private function getDefaultStats()
    {
        return [
            'pending_count' => 0,
            'in_progress_count' => 0,
            'total_approved' => 0,
            'total_rejected' => 0,
            'approved_today_count' => 0,
            'approved_today_amount' => '0.00',
            'month_count' => 0,
            'approved_month' => 0,
            'rejected_month' => 0,
            'approved_percentage' => 0,
            'in_progress_percentage' => 0,
            'pending_percentage' => 0,
            'rejected_percentage' => 0,
            'total_applications' => 0,
        ];
    }

    /**
     * Get default my statistics (fallback)
     */
    private function getDefaultMyStats()
    {
        return [
            'processed_today' => 0,
            'processed_week' => 0,
            'processed_month' => 0,
            'my_approved' => 0,
            'my_rejected' => 0,
            'total_processed' => 0,
            'approval_rate' => 0,
        ];
    }

    /**
     * Calculate VFS Statistics
     */
    private function calculateVfsStats($appointments)
    {
        $total = $appointments->count();
        
        $pending = $appointments->filter(function($app) {
            $processingStatus = strtolower($app['processing_status'] ?? 'pending');
            $normalizedStatus = str_replace(' ', '_', $processingStatus);
            return $normalizedStatus === 'pending';
        })->count();

        $underReview = $appointments->filter(function($app) {
            $processingStatus = strtolower($app['processing_status'] ?? 'pending');
            $normalizedStatus = str_replace(' ', '_', $processingStatus);
            return in_array($normalizedStatus, ['under_review', 'processing']);
        })->count();

        $success = $appointments->filter(function($app) {
            $processingStatus = strtolower($app['processing_status'] ?? 'pending');
            $normalizedStatus = str_replace(' ', '_', $processingStatus);
            return in_array($normalizedStatus, ['approved', 'completed', 'success', 'confirmed']);
        })->count();

        $rejected = $appointments->filter(function($app) {
            $processingStatus = strtolower($app['processing_status'] ?? 'pending');
            $normalizedStatus = str_replace(' ', '_', $processingStatus);
            return in_array($normalizedStatus, ['rejected', 'cancelled']);
        })->count();

        return [
            'total' => $total,
            'pending' => $pending,
            'under_review' => $underReview,
            'success' => $success,
            'rejected' => $rejected,
        ];
    }

    /**
     * Calculate Holiday Statistics
     */
    private function calculateHolidayStats($packages)
    {
        $total = $packages->count();
        
        $pending = $packages->filter(function($pkg) {
            $processingStatus = strtolower($pkg['processing_status'] ?? 'pending');
            $normalizedStatus = str_replace(' ', '_', $processingStatus);
            return $normalizedStatus === 'pending';
        })->count();

        $underReview = $packages->filter(function($pkg) {
            $processingStatus = strtolower($pkg['processing_status'] ?? 'pending');
            $normalizedStatus = str_replace(' ', '_', $processingStatus);
            return in_array($normalizedStatus, ['under_review', 'processing']);
        })->count();

        $success = $packages->filter(function($pkg) {
            $processingStatus = strtolower($pkg['processing_status'] ?? 'pending');
            $normalizedStatus = str_replace(' ', '_', $processingStatus);
            return in_array($normalizedStatus, ['approved', 'completed', 'success', 'confirmed']);
        })->count();

        $rejected = $packages->filter(function($pkg) {
            $processingStatus = strtolower($pkg['processing_status'] ?? 'pending');
            $normalizedStatus = str_replace(' ', '_', $processingStatus);
            return in_array($normalizedStatus, ['rejected', 'cancelled']);
        })->count();

        return [
            'total' => $total,
            'pending' => $pending,
            'under_review' => $underReview,
            'success' => $success,
            'rejected' => $rejected,
        ];
    }

    private function getDefaultVfsStats()
    {
        return [
            'total' => 0, 'pending' => 0, 'under_review' => 0, 'success' => 0, 'rejected' => 0
        ];
    }

    private function getDefaultHolidayStats()
    {
        return [
            'total' => 0, 'pending' => 0, 'under_review' => 0, 'success' => 0, 'rejected' => 0
        ];
    }
}