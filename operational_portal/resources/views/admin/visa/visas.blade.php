@extends('layouts.admin')

@section('title', 'Visa Applications')

@push('page-styles')
<style>
    /* Page Container */
    .visa-page .content-body {
        overflow-y: auto !important;
    }

    /* Page Header */
    .page-header-box {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 16px 20px;
        background: linear-gradient(135deg, #fff 0%, #f8f9fc 100%);
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        margin-bottom: 16px;
    }

    .page-header-box .page-title {
        font-size: 18px;
        font-weight: 700;
        color: #1a1f36;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .page-header-box .page-title i {
        color: #886CC0;
        font-size: 20px;
    }

    .page-header-box .page-subtitle {
        font-size: 12px;
        color: #6b7280;
        margin: 2px 0 0 0;
    }

    /* Stats Cards */
    .stats-row {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 12px;
        margin-bottom: 16px;
    }

    .stat-card {
        background: #fff;
        border-radius: 10px;
        padding: 14px 16px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .stat-card .stat-icon {
        width: 42px;
        height: 42px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
    }

    .stat-card .stat-icon.total { background: #e0e7ff; color: #4f46e5; }
    .stat-card .stat-icon.pending { background: #fef3c7; color: #d97706; }
    .stat-card .stat-icon.approved { background: #d1fae5; color: #059669; }
    .stat-card .stat-icon.rejected { background: #fee2e2; color: #dc2626; }

    .stat-card .stat-info .stat-value {
        font-size: 20px;
        font-weight: 700;
        color: #1a1f36;
        line-height: 1.2;
    }

    .stat-card .stat-info .stat-label {
        font-size: 11px;
        color: #6b7280;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    /* Table Card */
    .table-card {
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        overflow: hidden;
    }

    .table-card .card-header {
        padding: 12px 16px;
        background: #fafbfc;
        border-bottom: 1px solid #eee;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .table-card .card-header h5 {
        font-size: 14px;
        font-weight: 600;
        margin: 0;
        color: #374151;
    }

    .table-card .card-body {
        padding: 0;
    }

    /* Table Styles */
    .visa-table {
        width: 100%;
        margin: 0;
        border-collapse: collapse;
    }

    .visa-table thead {
        background: #f9fafb;
    }

    .visa-table thead th {
        padding: 10px 14px;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #6b7280;
        border-bottom: 1px solid #e5e7eb;
        white-space: nowrap;
    }

    .visa-table tbody tr {
        border-bottom: 1px solid #f3f4f6;
        transition: background 0.15s;
    }

    .visa-table tbody tr:hover {
        background: #f9fafb;
    }

    .visa-table tbody tr:last-child {
        border-bottom: none;
    }

    .visa-table tbody td {
        padding: 12px 14px;
        font-size: 13px;
        color: #374151;
        vertical-align: middle;
    }

    /* Applicant Cell */
    .applicant-cell {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .applicant-cell .avatar {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        background: linear-gradient(135deg, #886CC0 0%, #a78bfa 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 12px;
        font-weight: 600;
    }

    .applicant-cell .name {
        font-weight: 600;
        color: #1f2937;
    }

    .applicant-cell .passport {
        font-size: 11px;
        color: #9ca3af;
    }

    /* ID Cell */
    .app-id {
        font-family: 'Monaco', 'Menlo', monospace;
        font-size: 12px;
        background: #f3f4f6;
        padding: 4px 8px;
        border-radius: 4px;
        color: #4b5563;
    }

    /* Visa Type */
    .visa-type {
        font-size: 12px;
        color: #6b7280;
    }

    /* Status Badge */
    .status-pill {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 4px 10px;
        border-radius: 12px;
        font-size: 11px;
        font-weight: 600;
    }

    .status-pill.paid { background: #d1fae5; color: #065f46; }
    .status-pill.pending { background: #fef3c7; color: #92400e; }
    .status-pill.failed { background: #fee2e2; color: #991b1b; }
    .status-pill.approved { background: #d1fae5; color: #065f46; }
    .status-pill.rejected { background: #fee2e2; color: #991b1b; }

    .status-pill i {
        font-size: 8px;
    }

    /* Date */
    .date-cell {
        font-size: 12px;
        color: #6b7280;
    }

    /* Action Button */
    .action-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        background: linear-gradient(135deg, #886CC0 0%, #a78bfa 100%);
        color: #fff;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 500;
        text-decoration: none;
        transition: all 0.2s;
    }

    .action-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(136, 108, 192, 0.35);
        color: #fff;
        text-decoration: none;
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 50px 20px;
        color: #9ca3af;
    }

    .empty-state i {
        font-size: 40px;
        margin-bottom: 12px;
        color: #d1d5db;
    }

    .empty-state p {
        margin: 0;
        font-size: 14px;
    }

    /* Alerts */
    .alert-box {
        padding: 10px 14px;
        border-radius: 8px;
        margin-bottom: 12px;
        font-size: 13px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .alert-box.success {
        background: #d1fae5;
        color: #065f46;
    }

    .alert-box.error {
        background: #fee2e2;
        color: #991b1b;
    }

    /* Responsive */
    @media (max-width: 992px) {
        .stats-row {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 576px) {
        .stats-row {
            grid-template-columns: 1fr;
        }

        .page-header-box {
            flex-direction: column;
            gap: 10px;
            text-align: center;
        }
    }
</style>
@endpush

@section('content')
<div class="container-fluid visa-page">

    {{-- Alerts --}}
    {{-- Alerts handled globally by SweetAlert2 --}}

    {{-- Page Header --}}
    <div class="page-header-box">
        <div>
            <h1 class="page-title"><i class="fas fa-passport"></i> Visa Applications</h1>
            <p class="page-subtitle">Manage and process visa applications</p>
        </div>
    </div>

    {{-- Stats Row --}}
    @php
        $total = count($visaApplications);
        $pending = collect($visaApplications)->where('application_status', 'Pending')->count();
        $approved = collect($visaApplications)->where('application_status', 'Approved')->count();
        $rejected = collect($visaApplications)->whereIn('application_status', ['Failed', 'Rejected'])->count();
    @endphp
    <div class="stats-row">
        <div class="stat-card">
            <div class="stat-icon total"><i class="fas fa-folder-open"></i></div>
            <div class="stat-info">
                <div class="stat-value">{{ $total }}</div>
                <div class="stat-label">Total Applications</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon pending"><i class="fas fa-clock"></i></div>
            <div class="stat-info">
                <div class="stat-value">{{ $pending }}</div>
                <div class="stat-label">Pending Review</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon approved"><i class="fas fa-check-circle"></i></div>
            <div class="stat-info">
                <div class="stat-value">{{ $approved }}</div>
                <div class="stat-label">Approved</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon rejected"><i class="fas fa-times-circle"></i></div>
            <div class="stat-info">
                <div class="stat-value">{{ $rejected }}</div>
                <div class="stat-label">Rejected</div>
            </div>
        </div>
    </div>

    {{-- Table Card --}}
    <div class="table-card">
        <div class="card-header">
            <h5><i class="fas fa-list me-2"></i>All Applications</h5>
            <span class="text-muted" style="font-size: 12px;">{{ $total }} records</span>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="visa-table datatable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Applicant</th>
                            <th>Visa Type</th>
                            <th>Payment</th>
                            <th>Status</th>
                            <th>Submitted</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($visaApplications as $app)
                            <tr>
                                <td data-order="{{ $app['application_id'] }}"><span class="app-id">{{ $app['application_id'] }}</span></td>
                                <td>
                                    <div class="applicant-cell">
                                        <div class="avatar">{{ strtoupper(substr($app['f_name'], 0, 1)) }}{{ strtoupper(substr($app['l_name'], 0, 1)) }}</div>
                                        <div>
                                            <div class="name">{{ $app['f_name'] }} {{ $app['l_name'] }}</div>
                                            <div class="passport">{{ $app['passport_no'] }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="visa-type">{{ $app['visa_pack'] ?? 'N/A' }}</span></td>
                                <td>
                                    @php
                                        $payClass = strtolower($app['payment_status']);
                                        if($payClass === 'pending') $payClass = 'pending';
                                        elseif($payClass === 'paid') $payClass = 'paid';
                                        else $payClass = 'failed';
                                    @endphp
                                    <span class="status-pill {{ $payClass }}">
                                        <i class="fas fa-circle"></i> {{ $app['payment_status'] }}
                                    </span>
                                </td>
                                <td>
                                    @php
                                        $statusClass = strtolower($app['application_status']);
                                        if($statusClass === 'approved') $statusClass = 'approved';
                                        elseif($statusClass === 'pending') $statusClass = 'pending';
                                        else $statusClass = 'rejected';
                                    @endphp
                                    <span class="status-pill {{ $statusClass }}">
                                        <i class="fas fa-circle"></i> {{ $app['application_status'] }}
                                    </span>
                                </td>
                                <td>
                                    <span class="date-cell">{{ \Carbon\Carbon::parse($app['created_at'])->format('d M Y') }}</span>
                                </td>
                                <td>
                                    <a href="{{ route('admin.visas.show', $app['id']) }}" class="action-btn">
                                        <i class="fas fa-external-link-alt"></i> Manage
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection