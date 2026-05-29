@extends('layouts.admin')

@section('title', 'Sales Visa Applications')

@push('page-styles')
<style>
    .visa-page .content-body { overflow-y: auto !important; }

    /* Page Header */
    .page-header-box {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 16px 20px;
        background: #fff;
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
    .page-header-box .page-title i { color: #886CC0; font-size: 20px; }
    .page-header-box .page-subtitle { font-size: 12px; color: #6b7280; margin: 2px 0 0 0; }

    /* Stats */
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
        flex-shrink: 0;
    }
    .stat-card .stat-icon.total    { background: #e0e7ff; color: #4f46e5; }
    .stat-card .stat-icon.pending  { background: #fef3c7; color: #d97706; }
    .stat-card .stat-icon.approved { background: #d1fae5; color: #059669; }
    .stat-card .stat-icon.flag     { background: #e0f2fe; color: #0284c7; }
    .stat-card .stat-info .stat-value { font-size: 20px; font-weight: 700; color: #1a1f36; line-height: 1.2; }
    .stat-card .stat-info .stat-label { font-size: 11px; color: #6b7280; text-transform: uppercase; letter-spacing: 0.3px; }

    /* Table Card */
    .table-card { background: #fff; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.04); overflow: hidden; }
    .table-card .card-header {
        padding: 12px 16px;
        background: #fafbfc;
        border-bottom: 1px solid #eee;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .table-card .card-header h5 { font-size: 14px; font-weight: 600; margin: 0; color: #374151; }

    /* Desktop Table */
    .visa-table { width: 100%; margin: 0; border-collapse: collapse; }
    .visa-table thead { background: #f9fafb; }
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
    .visa-table tbody tr { border-bottom: 1px solid #f3f4f6; transition: background 0.15s; }
    .visa-table tbody tr:hover { background: #f9fafb; }
    .visa-table tbody tr:last-child { border-bottom: none; }
    .visa-table tbody td { padding: 12px 14px; font-size: 13px; color: #374151; vertical-align: middle; }

    /* Applicant Cell */
    .applicant-cell { display: flex; align-items: center; gap: 10px; }
    .applicant-cell .avatar {
        width: 32px; height: 32px; border-radius: 8px;
        background: linear-gradient(135deg, #886CC0, #a78bfa);
        display: flex; align-items: center; justify-content: center;
        color: #fff; font-size: 12px; font-weight: 600; flex-shrink: 0;
    }
    .applicant-cell .name { font-weight: 600; color: #1f2937; }
    .applicant-cell .passport { font-size: 11px; color: #9ca3af; }

    .app-id {
        font-family: 'Monaco', 'Menlo', monospace;
        font-size: 12px;
        background: #f3f4f6;
        padding: 4px 8px;
        border-radius: 4px;
        color: #4b5563;
    }
    .visa-type { font-size: 12px; color: #6b7280; }
    .date-cell { font-size: 12px; color: #6b7280; }

    /* Status Pills */
    .status-pill {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 4px 10px;
        border-radius: 12px;
        font-size: 11px;
        font-weight: 600;
    }
    .status-pill.paid      { background: #d1fae5; color: #065f46; }
    .status-pill.pending   { background: #fef3c7; color: #92400e; }
    .status-pill.failed    { background: #fee2e2; color: #991b1b; }
    .status-pill.approved  { background: #d1fae5; color: #065f46; }
    .status-pill.rejected  { background: #fee2e2; color: #991b1b; }
    .status-pill.under_review { background: #e0f2fe; color: #075985; }
    .status-pill.unknown   { background: #f3f4f6; color: #6b7280; }
    .status-pill i { font-size: 8px; }

    /* Action Button */
    .action-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        background: linear-gradient(135deg, #886CC0, #a78bfa);
        color: #fff;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 500;
        text-decoration: none;
        transition: all 0.2s;
    }
    .action-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(136,108,192,0.35);
        color: #fff;
        text-decoration: none;
    }

    /* ─── Mobile Card List ─────────────────────────── */
    .mobile-cards-list { display: none; flex-direction: column; }

    .app-card {
        padding: 14px 16px;
        border-bottom: 1px solid #f3f4f6;
    }
    .app-card:last-child { border-bottom: none; }

    .app-card-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 10px;
    }
    .app-card-left { display: flex; align-items: center; gap: 10px; }
    .app-card-left .avatar {
        width: 36px; height: 36px; border-radius: 9px;
        background: linear-gradient(135deg, #886CC0, #a78bfa);
        display: flex; align-items: center; justify-content: center;
        color: #fff; font-size: 13px; font-weight: 600; flex-shrink: 0;
    }
    .app-card-left .name  { font-size: 14px; font-weight: 600; color: #1f2937; }
    .app-card-left .passport { font-size: 11px; color: #9ca3af; }

    .app-card-pills { display: flex; flex-wrap: wrap; gap: 6px; margin-bottom: 10px; }

    .app-card-meta {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 6px 12px;
        margin-bottom: 12px;
    }
    .app-card-meta .meta-item .meta-label {
        font-size: 10px;
        color: #9ca3af;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }
    .app-card-meta .meta-item .meta-val {
        font-size: 12px;
        font-weight: 600;
        color: #374151;
    }

    .app-card-action { display: flex; justify-content: flex-end; }
    .action-btn-full {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 16px;
        background: linear-gradient(135deg, #886CC0, #a78bfa);
        color: #fff;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 500;
        text-decoration: none;
        transition: all 0.2s;
    }
    .action-btn-full:hover { color: #fff; text-decoration: none; opacity: 0.9; }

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
    .alert-box.success { background: #d1fae5; color: #065f46; }
    .alert-box.error   { background: #fee2e2; color: #991b1b; }

    /* ─── Responsive Breakpoints ───────────────────── */
    @media (max-width: 992px) {
        .stats-row { grid-template-columns: repeat(2, 1fr); }
    }

    @media (max-width: 768px) {
        /* Hide table, show cards */
        .desktop-table   { display: none !important; }
        .mobile-cards-list { display: flex !important; }

        .stats-row { grid-template-columns: repeat(2, 1fr); gap: 8px; }

        .page-header-box {
            flex-direction: column;
            gap: 8px;
            text-align: center;
            padding: 14px 16px;
        }

        .table-card .card-header { padding: 10px 14px; }
    }

    @media (max-width: 480px) {
        .stats-row { grid-template-columns: repeat(2, 1fr); }
        .stat-card { padding: 10px 12px; gap: 8px; }
        .stat-card .stat-icon { width: 36px; height: 36px; font-size: 15px; }
        .stat-card .stat-info .stat-value { font-size: 18px; }
    }
</style>
@endpush

@section('content')
<div class="container-fluid visa-page">

    {{-- Alerts --}}
    @if(session('success'))
        <div class="alert-box success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert-box error"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</div>
    @endif

    {{-- Page Header --}}
    <div class="page-header-box">
        <div>
            <h1 class="page-title"><i class="fas fa-passport"></i> Sales Visa Applications</h1>
            <p class="page-subtitle">Applications received from Sales Portal</p>
        </div>
    </div>

    {{-- Stats --}}
    @php
        $baseStats = $allApplications ?? $applications;
        $total            = count($baseStats);
        $paymentPending   = collect($baseStats)->where('payment_status', 'pending')->count();
        $paymentConfirmed = collect($baseStats)->filter(fn($a) =>
            in_array(strtolower($a['payment_status'] ?? ''), ['confirmed','paid','success','verified'])
        )->count();
        $processingApproved = collect($baseStats)->where('processing_status', 'approved')->count();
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
                <div class="stat-value">{{ $paymentPending }}</div>
                <div class="stat-label">Payment Pending</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon approved"><i class="fas fa-check-circle"></i></div>
            <div class="stat-info">
                <div class="stat-value">{{ $paymentConfirmed }}</div>
                <div class="stat-label">Payment Confirmed</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon flag"><i class="fas fa-flag-checkered"></i></div>
            <div class="stat-info">
                <div class="stat-value">{{ $processingApproved }}</div>
                <div class="stat-label">Approved</div>
            </div>
        </div>
    </div>

    {{-- Table / Card Container --}}
    <div class="table-card">
        <div class="card-header" style="background: #fff; padding: 16px 20px; border-bottom: 1px solid #eee;">
            <div class="d-flex align-items-center" style="gap: 20px; font-size: 14px; font-weight: 600;">
                <a href="{{ route('admin.sales-visas.index', ['status' => 'all']) }}" style="text-decoration: none; display: flex; align-items: center; gap: 6px; color: {{ $status === 'all' ? '#1a1f36' : '#6b7280' }}; border-bottom: {{ $status === 'all' ? '2px solid #1a1f36' : '2px solid transparent' }}; padding-bottom: 4px;">
                    <i class="fas fa-list"></i> All
                </a>
                <a href="{{ route('admin.sales-visas.index', ['status' => 'pending']) }}" style="text-decoration: none; display: flex; align-items: center; gap: 6px; color: {{ $status === 'pending' ? '#d97706' : '#6b7280' }}; border-bottom: {{ $status === 'pending' ? '2px solid #d97706' : '2px solid transparent' }}; padding-bottom: 4px;">
                    <i class="far fa-clock"></i> Pending
                </a>
                <a href="{{ route('admin.sales-visas.index', ['status' => 'under_review']) }}" style="text-decoration: none; display: flex; align-items: center; gap: 6px; color: {{ $status === 'under_review' ? '#0284c7' : '#6b7280' }}; border-bottom: {{ $status === 'under_review' ? '2px solid #0284c7' : '2px solid transparent' }}; padding-bottom: 4px;">
                    <i class="fas fa-search"></i> Under Review
                </a>
                <a href="{{ route('admin.sales-visas.index', ['status' => 'success']) }}" style="text-decoration: none; display: flex; align-items: center; gap: 6px; color: {{ $status === 'success' ? '#059669' : '#6b7280' }}; border-bottom: {{ $status === 'success' ? '2px solid #059669' : '2px solid transparent' }}; padding-bottom: 4px;">
                    <i class="far fa-check-circle"></i> Success
                </a>
                <a href="{{ route('admin.sales-visas.index', ['status' => 'rejected']) }}" style="text-decoration: none; display: flex; align-items: center; gap: 6px; color: {{ $status === 'rejected' ? '#dc2626' : '#6b7280' }}; border-bottom: {{ $status === 'rejected' ? '2px solid #dc2626' : '2px solid transparent' }}; padding-bottom: 4px;">
                    <i class="far fa-times-circle"></i> Rejected
                </a>
            </div>
        </div>

        {{-- ── Desktop Table ── --}}
        <div class="table-responsive desktop-table">
            <table class="visa-table datatable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Applicant</th>
                        <th>Visa Pack</th>
                        <th>Sales Person</th>
                        <th>Payment Status</th>
                        <th>Processing Status</th>
                        <th>Submitted</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($applications as $app)
                        @php
                            $primary         = $app['applicants'][0] ?? null;
                            $paymentStatus   = strtolower($primary['payment_status']    ?? $app['payment_status']    ?? 'pending');
                            $processingStatus= strtolower($primary['processing_status'] ?? $app['processing_status'] ?? 'pending');
                            $paymentClass    = in_array($paymentStatus, ['confirmed','paid','success','verified','collected']) ? 'paid' : 'pending';
                            $processingClass = match($processingStatus) {
                                'approved'                  => 'approved',
                                'rejected'                  => 'rejected',
                                'under_review','processing' => 'under_review',
                                default                     => 'pending'
                            };
                            $displayProcessing = $processingStatus === 'processing'
                                ? 'under review'
                                : str_replace('_', ' ', $processingStatus);
                        @endphp
                        <tr>
                            <td data-order="{{ $app['id'] ?? 0 }}">
                                <span class="app-id">TXNVIS{{ $app['id'] ?? 'N/A' }}</span>
                            </td>
                            <td>
                                @if($primary)
                                    <div class="applicant-cell">
                                        <div class="avatar">
                                            {{ strtoupper(substr($primary['f_name'] ?? '?', 0, 1)) }}{{ strtoupper(substr($primary['l_name'] ?? '?', 0, 1)) }}
                                        </div>
                                        <div>
                                            <div class="name">{{ $primary['f_name'] }} {{ $primary['l_name'] }}</div>
                                            <div class="passport">{{ $primary['passport_no'] ?? 'N/A' }}</div>
                                        </div>
                                    </div>
                                @else
                                    <span class="text-muted">No Applicant</span>
                                @endif
                            </td>
                            <td>
                                <span class="visa-type">{{ $app['visa_pack_name'] ?? 'Pack #'.($app['visa_pack_id'] ?? '?') }}</span>
                                @if(isset($app['country_name']))
                                    <br><small class="text-muted" style="font-size:10px;">{{ $app['country_name'] }}</small>
                                @endif
                            </td>
                            <td style="font-size:13px;font-weight:600;">{{ $app['user']['name'] ?? 'System' }}</td>
                            <td>
                                <span class="status-pill {{ $paymentClass }}">
                                    <i class="fas fa-circle"></i> {{ ucfirst($paymentStatus) }}
                                </span>
                            </td>
                            <td>
                                <span class="status-pill {{ $processingClass }}">
                                    <i class="fas fa-circle"></i> {{ ucfirst($displayProcessing) }}
                                </span>
                            </td>
                            <td>
                                <span class="date-cell">
                                    {{ isset($app['created_at']) ? \Carbon\Carbon::parse($app['created_at'])->format('d M Y') : 'N/A' }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('admin.sales-visas.show', $app['id']) }}" class="action-btn">
                                    <i class="fas fa-external-link-alt"></i> View
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- ── Mobile Cards ── --}}
        <div class="mobile-cards-list">
            @foreach($applications as $app)
                @php
                    $primary          = $app['applicants'][0] ?? null;
                    $paymentStatus    = strtolower($primary['payment_status']    ?? $app['payment_status']    ?? 'pending');
                    $processingStatus = strtolower($primary['processing_status'] ?? $app['processing_status'] ?? 'pending');
                    $paymentClass     = in_array($paymentStatus, ['confirmed','paid','success','verified','collected']) ? 'paid' : 'pending';
                    $processingClass  = match($processingStatus) {
                        'approved'                  => 'approved',
                        'rejected'                  => 'rejected',
                        'under_review','processing' => 'under_review',
                        default                     => 'pending'
                    };
                    $displayProcessing = $processingStatus === 'processing'
                        ? 'under review'
                        : str_replace('_', ' ', $processingStatus);
                    $initials = $primary
                        ? strtoupper(substr($primary['f_name'] ?? '?', 0, 1)).strtoupper(substr($primary['l_name'] ?? '?', 0, 1))
                        : '??';
                @endphp
                <div class="app-card">
                    <div class="app-card-top">
                        <div class="app-card-left">
                            <div class="avatar">{{ $initials }}</div>
                            <div>
                                @if($primary)
                                    <div class="name">{{ $primary['f_name'] }} {{ $primary['l_name'] }}</div>
                                    <div class="passport">{{ $primary['passport_no'] ?? 'N/A' }}</div>
                                @else
                                    <div class="name text-muted">No Applicant</div>
                                @endif
                            </div>
                        </div>
                        <span class="app-id">TXNVIS{{ $app['id'] ?? 'N/A' }}</span>
                    </div>

                    <div class="app-card-pills">
                        <span class="status-pill {{ $paymentClass }}">
                            <i class="fas fa-circle"></i> {{ ucfirst($paymentStatus) }}
                        </span>
                        <span class="status-pill {{ $processingClass }}">
                            <i class="fas fa-circle"></i> {{ ucfirst($displayProcessing) }}
                        </span>
                    </div>

                    <div class="app-card-meta">
                        <div class="meta-item">
                            <div class="meta-label">Visa Pack</div>
                            <div class="meta-val">{{ $app['visa_pack_name'] ?? 'Pack #'.($app['visa_pack_id'] ?? '?') }}</div>
                        </div>
                        <div class="meta-item">
                            <div class="meta-label">Sales Person</div>
                            <div class="meta-val">{{ $app['user']['name'] ?? 'System' }}</div>
                        </div>
                        <div class="meta-item">
                            <div class="meta-label">Submitted</div>
                            <div class="meta-val">{{ isset($app['created_at']) ? \Carbon\Carbon::parse($app['created_at'])->format('d M Y') : 'N/A' }}</div>
                        </div>
                        @if(isset($app['country_name']))
                        <div class="meta-item">
                            <div class="meta-label">Country</div>
                            <div class="meta-val">{{ $app['country_name'] }}</div>
                        </div>
                        @endif
                    </div>

                    <div class="app-card-action">
                        <a href="{{ route('admin.sales-visas.show', $app['id']) }}" class="action-btn-full">
                            <i class="fas fa-external-link-alt"></i> View Application
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

    </div>{{-- end .table-card --}}

</div>
@endsection