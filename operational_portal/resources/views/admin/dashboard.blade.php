@extends('layouts.admin')

@section('title', 'Dashboard')

@push('page-styles')
<style>
    /* Dashboard Container */
    .dashboard-page {
        padding-bottom: 40px;
    }

    /* Welcome Header */
    .welcome-header {
        background: linear-gradient(135deg, #886CC0 0%, #a78bfa 50%, #c4b5fd 100%);
        border-radius: 14px;
        padding: 24px 28px;
        margin-bottom: 20px;
        color: #fff;
        position: relative;
        overflow: hidden;
    }

    .welcome-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 300px;
        height: 300px;
        background: rgba(255,255,255,0.1);
        border-radius: 50%;
    }

    .welcome-header::after {
        content: '';
        position: absolute;
        bottom: -60%;
        right: 20%;
        width: 200px;
        height: 200px;
        background: rgba(255,255,255,0.08);
        border-radius: 50%;
    }

    .welcome-header .greeting {
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 1px;
        opacity: 0.85;
        margin-bottom: 4px;
    }

    .welcome-header h1 {
        font-size: 22px;
        font-weight: 700;
        margin: 0 0 4px 0;
    }

    .welcome-header .subtitle {
        font-size: 13px;
        opacity: 0.9;
        margin: 0;
    }

    .welcome-header .date-box {
        position: relative;
        z-index: 1;
        text-align: right;
    }

    .welcome-header .date-box .label {
        font-size: 10px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        opacity: 0.8;
    }

    .welcome-header .date-box .value {
        font-size: 14px;
        font-weight: 600;
    }

    /* Stats Grid */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 14px;
        margin-bottom: 20px;
    }

    .stat-card {
        background: #fff;
        border-radius: 12px;
        padding: 18px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.04);
        position: relative;
        overflow: hidden;
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 4px;
        height: 100%;
    }

    .stat-card.pending::before { background: linear-gradient(180deg, #f59e0b, #fbbf24); }
    .stat-card.inprogress::before { background: linear-gradient(180deg, #886CC0, #a78bfa); }
    .stat-card.approved::before { background: linear-gradient(180deg, #10b981, #34d399); }
    .stat-card.rejected::before { background: linear-gradient(180deg, #ef4444, #f87171); }
    .stat-card.monthly::before { background: linear-gradient(180deg, #3b82f6, #60a5fa); }

    .stat-card .stat-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 12px;
    }

    .stat-card .stat-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
    }

    .stat-card.pending .stat-icon { background: #fef3c7; color: #d97706; }
    .stat-card.inprogress .stat-icon { background: #ede9fe; color: #886CC0; }
    .stat-card.approved .stat-icon { background: #d1fae5; color: #059669; }
    .stat-card.rejected .stat-icon { background: #fee2e2; color: #dc2626; }
    .stat-card.monthly .stat-icon { background: #dbeafe; color: #2563eb; }

    .stat-card .stat-label {
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #6b7280;
        margin-bottom: 4px;
    }

    .stat-card .stat-value {
        font-size: 26px;
        font-weight: 700;
        color: #1f2937;
        line-height: 1;
    }

    .stat-card .stat-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 12px;
        padding-top: 12px;
        border-top: 1px solid #f3f4f6;
    }

    .stat-card .stat-footer .hint {
        font-size: 11px;
        color: #9ca3af;
    }

    .stat-card .view-link {
        font-size: 11px;
        color: #886CC0;
        text-decoration: none;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .stat-card .view-link:hover {
        text-decoration: underline;
    }

    /* Main Content Grid */
    .content-grid {
        display: grid;
        grid-template-columns: 1fr 360px;
        gap: 16px;
    }

    /* Cards */
    .dash-card {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.04);
        overflow: hidden;
    }

    .dash-card .card-header {
        padding: 14px 18px;
        background: #fafbfc;
        border-bottom: 1px solid #f0f0f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .dash-card .card-header h3 {
        font-size: 14px;
        font-weight: 600;
        margin: 0;
        color: #374151;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .dash-card .card-header h3 i {
        color: #886CC0;
    }

    .dash-card .card-body {
        padding: 0;
    }

    /* Table */
    .pending-table {
        width: 100%;
        border-collapse: collapse;
    }

    .pending-table thead {
        background: #f9fafb;
    }

    .pending-table thead th {
        padding: 10px 16px;
        font-size: 10px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #6b7280;
        border-bottom: 1px solid #e5e7eb;
        text-align: left;
    }

    .pending-table tbody tr {
        border-bottom: 1px solid #f3f4f6;
        transition: background 0.15s;
    }

    .pending-table tbody tr:hover {
        background: #fafbfc;
    }

    .pending-table tbody td {
        padding: 12px 16px;
        font-size: 13px;
        color: #374151;
        vertical-align: middle;
    }

    .pending-table .app-link {
        font-family: 'Monaco', 'Menlo', monospace;
        font-size: 12px;
        color: #886CC0;
        text-decoration: none;
        font-weight: 600;
    }

    .pending-table .app-link:hover {
        text-decoration: underline;
    }

    .pending-table .applicant-info .name {
        font-weight: 600;
        color: #1f2937;
    }

    .pending-table .applicant-info .passport {
        font-size: 11px;
        color: #9ca3af;
    }

    .pending-table .visa-type {
        font-size: 12px;
        color: #6b7280;
    }

    .pending-table .status-pill {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 4px 10px;
        border-radius: 12px;
        font-size: 11px;
        font-weight: 600;
    }

    .pending-table .status-pill.paid { background: #d1fae5; color: #065f46; }
    .pending-table .status-pill.pending { background: #fef3c7; color: #92400e; }

    .pending-table .status-pill i { font-size: 6px; }

    .pending-table .time-ago {
        font-size: 11px;
        color: #9ca3af;
    }

    .pending-table .action-btn {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 6px 12px;
        background: linear-gradient(135deg, #886CC0, #a78bfa);
        color: #fff;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 500;
        text-decoration: none;
    }

    .pending-table .action-btn:hover {
        opacity: 0.9;
        color: #fff;
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 40px 20px;
        color: #9ca3af;
    }

    .empty-state i {
        font-size: 36px;
        color: #10b981;
        margin-bottom: 10px;
    }

    .empty-state p {
        margin: 0;
        font-size: 13px;
    }

    /* Overview Card */
    .overview-section {
        padding: 16px;
    }

    .overview-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 0;
        border-bottom: 1px solid #f3f4f6;
    }

    .overview-item:last-child {
        border-bottom: none;
    }

    .overview-item .label {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        color: #6b7280;
    }

    .overview-item .label .dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
    }

    .overview-item .label .dot.green { background: #10b981; }
    .overview-item .label .dot.purple { background: #886CC0; }
    .overview-item .label .dot.yellow { background: #f59e0b; }
    .overview-item .label .dot.red { background: #ef4444; }

    .overview-item .value {
        font-size: 14px;
        font-weight: 700;
        color: #1f2937;
    }

    .progress-bar-container {
        margin-top: 6px;
        height: 6px;
        background: #f3f4f6;
        border-radius: 3px;
        overflow: hidden;
    }

    .progress-bar-container .bar { height: 100%; border-radius: 3px; }
    .progress-bar-container .bar.green { background: linear-gradient(90deg, #10b981, #34d399); }
    .progress-bar-container .bar.purple { background: linear-gradient(90deg, #886CC0, #a78bfa); }
    .progress-bar-container .bar.yellow { background: linear-gradient(90deg, #f59e0b, #fbbf24); }
    .progress-bar-container .bar.red { background: linear-gradient(90deg, #ef4444, #f87171); }

    /* Activity Card */
    .activity-section {
        padding: 16px;
    }

    .activity-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 8px 0;
    }

    .activity-row .label {
        font-size: 13px;
        color: #6b7280;
    }

    .activity-row .badge {
        padding: 4px 10px;
        border-radius: 10px;
        font-size: 12px;
        font-weight: 600;
    }

    .activity-row .badge.primary { background: #ede9fe; color: #886CC0; }
    .activity-row .badge.info { background: #dbeafe; color: #2563eb; }
    .activity-row .badge.success { background: #d1fae5; color: #059669; }

    .activity-divider {
        border: none;
        border-top: 1px dashed #e5e7eb;
        margin: 12px 0;
    }

    .activity-stat {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 6px 0;
    }

    .activity-stat .label {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 13px;
    }

    .activity-stat .label.success { color: #059669; }
    .activity-stat .label.danger { color: #dc2626; }

    .activity-stat .value {
        font-size: 16px;
        font-weight: 700;
    }

    .activity-stat .value.success { color: #059669; }
    .activity-stat .value.danger { color: #dc2626; }

    /* Responsive */
    @media (max-width: 1200px) {
        .content-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 992px) {
        .stats-grid {
            grid-template-columns: repeat(3, 1fr);
        }
    }

    @media (max-width: 768px) {
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 576px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }

        .welcome-header {
            text-align: center;
        }

        .welcome-header .date-box {
            text-align: center;
            margin-top: 12px;
        }
    }
</style>
@endpush

@section('content')
<div class="container-fluid dashboard-page">

    @php
        $authUser   = auth()->user();
        $authRole   = $authUser->user_type;
        $authPerms  = $authUser->permissions ?? [];
        $isAdmin    = $authRole === 'Admin';
        $isOps      = $authRole === 'Operations';
        $canVisas    = $isAdmin || ($isOps && in_array('visas',    $authPerms));
        $canVfs      = $isAdmin || ($isOps && in_array('vfs',      $authPerms));
        $canHolidays = $isAdmin || ($isOps && in_array('holidays', $authPerms));
    @endphp

    {{-- Welcome Header --}}
    <div class="welcome-header">
        <div class="d-flex justify-content-between align-items-center flex-wrap">
            <div>
                <p class="greeting">Welcome back</p>
                <h1>Operations Dashboard</h1>
                <p class="subtitle">Platform processing overview</p>
            </div>
            <div class="date-box">
                <p class="label">Last Updated</p>
                <p class="value">{{ now()->format('M d, Y h:i A') }}</p>
            </div>
        </div>
    </div>

    {{-- Visa Stats Cards --}}
    @if($canVisas)
    <h5 class="mb-3 mt-4" style="font-weight: 600; color: #374151;">
        <i class="fas fa-passport" style="color: #886CC0; width: 24px;"></i> Visa Applications
    </h5>
    <div class="stats-grid">
        <div class="stat-card pending">
            <div class="stat-header">
                <div>
                    <p class="stat-label">Pending</p>
                    <p class="stat-value">{{ $stats['pending_count'] ?? 0 }}</p>
                </div>
                <div class="stat-icon"><i class="fas fa-clock"></i></div>
            </div>
            <div class="stat-footer">
                <span class="hint">Requires action</span>
                <a href="{{ route('admin.sales-visas.index', ['status' => 'pending']) }}" class="view-link">View <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>

        <div class="stat-card inprogress">
            <div class="stat-header">
                <div>
                    <p class="stat-label">Under Review</p>
                    <p class="stat-value">{{ $stats['in_progress_count'] ?? 0 }}</p>
                </div>
                <div class="stat-icon"><i class="fas fa-search"></i></div>
            </div>
            <div class="stat-footer">
                <span class="hint">Being processed</span>
                <a href="{{ route('admin.sales-visas.index', ['status' => 'under_review']) }}" class="view-link">View <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>

        <div class="stat-card approved">
            <div class="stat-header">
                <div>
                    <p class="stat-label">Success</p>
                    <p class="stat-value">{{ $stats['total_approved'] ?? 0 }}</p>
                </div>
                <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
            </div>
            <div class="stat-footer">
                <span class="hint">Successfully processed</span>
                <a href="{{ route('admin.sales-visas.index', ['status' => 'success']) }}" class="view-link">View <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>

        <div class="stat-card rejected">
            <div class="stat-header">
                <div>
                    <p class="stat-label">Rejected</p>
                    <p class="stat-value">{{ $stats['total_rejected'] ?? 0 }}</p>
                </div>
                <div class="stat-icon"><i class="fas fa-times-circle"></i></div>
            </div>
            <div class="stat-footer">
                <span class="hint">Declined / Cancelled</span>
                <a href="{{ route('admin.sales-visas.index', ['status' => 'rejected']) }}" class="view-link">View <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>

        <div class="stat-card monthly">
            <div class="stat-header">
                <div>
                    <p class="stat-label">Total</p>
                    <p class="stat-value">{{ $stats['total_applications'] ?? 0 }}</p>
                </div>
                <div class="stat-icon"><i class="fas fa-folder-open"></i></div>
            </div>
            <div class="stat-footer">
                <span class="hint">All time records</span>
                <a href="{{ route('admin.sales-visas.index', ['status' => 'all']) }}" class="view-link">View <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
    @endif

    {{-- VFS Appointments Stats Cards --}}
    @if($canVfs)
    <h5 class="mb-3 mt-4" style="font-weight: 600; color: #374151;">
        <i class="fas fa-calendar-check" style="color: #886CC0; width: 24px;"></i> VFS Appointments
    </h5>
    <div class="stats-grid">
        <div class="stat-card pending">
            <div class="stat-header">
                <div>
                    <p class="stat-label">Pending</p>
                    <p class="stat-value">{{ $vfs_stats['pending'] ?? 0 }}</p>
                </div>
                <div class="stat-icon"><i class="fas fa-clock"></i></div>
            </div>
            <div class="stat-footer">
                <span class="hint">Requires action</span>
                <a href="{{ route('admin.vfs.index', ['status' => 'pending']) }}" class="view-link">View <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>

        <div class="stat-card inprogress">
            <div class="stat-header">
                <div>
                    <p class="stat-label">Under Review</p>
                    <p class="stat-value">{{ $vfs_stats['under_review'] ?? 0 }}</p>
                </div>
                <div class="stat-icon"><i class="fas fa-search"></i></div>
            </div>
            <div class="stat-footer">
                <span class="hint">Being processed</span>
                <a href="{{ route('admin.vfs.index', ['status' => 'under_review']) }}" class="view-link">View <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>

        <div class="stat-card approved">
            <div class="stat-header">
                <div>
                    <p class="stat-label">Success</p>
                    <p class="stat-value">{{ $vfs_stats['success'] ?? 0 }}</p>
                </div>
                <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
            </div>
            <div class="stat-footer">
                <span class="hint">Successfully processed</span>
                <a href="{{ route('admin.vfs.index', ['status' => 'success']) }}" class="view-link">View <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>

        <div class="stat-card rejected">
            <div class="stat-header">
                <div>
                    <p class="stat-label">Rejected</p>
                    <p class="stat-value">{{ $vfs_stats['rejected'] ?? 0 }}</p>
                </div>
                <div class="stat-icon"><i class="fas fa-times-circle"></i></div>
            </div>
            <div class="stat-footer">
                <span class="hint">Declined / Cancelled</span>
                <a href="{{ route('admin.vfs.index', ['status' => 'rejected']) }}" class="view-link">View <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>

        <div class="stat-card monthly">
            <div class="stat-header">
                <div>
                    <p class="stat-label">Total</p>
                    <p class="stat-value">{{ $vfs_stats['total'] ?? 0 }}</p>
                </div>
                <div class="stat-icon"><i class="fas fa-folder-open"></i></div>
            </div>
            <div class="stat-footer">
                <span class="hint">All time records</span>
                <a href="{{ route('admin.vfs.index', ['status' => 'all']) }}" class="view-link">View <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
    @endif

    {{-- Holiday Packages Stats Cards --}}
    @if($canHolidays)
    <h5 class="mb-3 mt-4" style="font-weight: 600; color: #374151;">
        <i class="fas fa-umbrella-beach" style="color: #886CC0; width: 24px;"></i> Holiday Packages
    </h5>
    <div class="stats-grid">
        <div class="stat-card pending">
            <div class="stat-header">
                <div>
                    <p class="stat-label">Pending</p>
                    <p class="stat-value">{{ $holiday_stats['pending'] ?? 0 }}</p>
                </div>
                <div class="stat-icon"><i class="fas fa-clock"></i></div>
            </div>
            <div class="stat-footer">
                <span class="hint">Requires action</span>
                <a href="{{ route('admin.holidays.index', ['status' => 'pending']) }}" class="view-link">View <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>

        <div class="stat-card inprogress">
            <div class="stat-header">
                <div>
                    <p class="stat-label">Under Review</p>
                    <p class="stat-value">{{ $holiday_stats['under_review'] ?? 0 }}</p>
                </div>
                <div class="stat-icon"><i class="fas fa-search"></i></div>
            </div>
            <div class="stat-footer">
                <span class="hint">Being processed</span>
                <a href="{{ route('admin.holidays.index', ['status' => 'under_review']) }}" class="view-link">View <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>

        <div class="stat-card approved">
            <div class="stat-header">
                <div>
                    <p class="stat-label">Success</p>
                    <p class="stat-value">{{ $holiday_stats['success'] ?? 0 }}</p>
                </div>
                <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
            </div>
            <div class="stat-footer">
                <span class="hint">Successfully processed</span>
                <a href="{{ route('admin.holidays.index', ['status' => 'success']) }}" class="view-link">View <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>

        <div class="stat-card rejected">
            <div class="stat-header">
                <div>
                    <p class="stat-label">Rejected</p>
                    <p class="stat-value">{{ $holiday_stats['rejected'] ?? 0 }}</p>
                </div>
                <div class="stat-icon"><i class="fas fa-times-circle"></i></div>
            </div>
            <div class="stat-footer">
                <span class="hint">Declined / Cancelled</span>
                <a href="{{ route('admin.holidays.index', ['status' => 'rejected']) }}" class="view-link">View <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>

        <div class="stat-card monthly">
            <div class="stat-header">
                <div>
                    <p class="stat-label">Total</p>
                    <p class="stat-value">{{ $holiday_stats['total'] ?? 0 }}</p>
                </div>
                <div class="stat-icon"><i class="fas fa-folder-open"></i></div>
            </div>
            <div class="stat-footer">
                <span class="hint">All time records</span>
                <a href="{{ route('admin.holidays.index', ['status' => 'all']) }}" class="view-link">View <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
    @endif

</div>
@endsection