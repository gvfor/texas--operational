@extends('layouts.admin')

@section('title', 'VFS Appointments')

@push('page-styles')
<style>
    .visa-page .content-body { overflow-y: auto !important; }

    /* ─── Header ─── */
    .page-header-box { display: flex; justify-content: space-between; align-items: center; padding: 16px 20px; background: #fff; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.04); margin-bottom: 16px; }
    .page-header-box .page-title { font-size: 18px; font-weight: 700; color: #1a1f36; margin: 0; display: flex; align-items: center; gap: 10px; }
    .page-header-box .page-title i { color: #886CC0; font-size: 20px; }
    .page-header-box .page-subtitle { font-size: 12px; color: #6b7280; margin: 2px 0 0 0; }

    /* ─── Stats ─── */
    .stats-row { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; margin-bottom: 16px; }
    .stat-card { background: #fff; border-radius: 10px; padding: 14px 16px; box-shadow: 0 2px 8px rgba(0,0,0,0.04); display: flex; align-items: center; gap: 12px; }
    .stat-card .stat-icon { width: 42px; height: 42px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0; }
    .stat-card .stat-icon.total     { background: #e0e7ff; color: #4f46e5; }
    .stat-card .stat-icon.pending   { background: #fef3c7; color: #d97706; }
    .stat-card .stat-icon.confirmed { background: #d1fae5; color: #059669; }
    .stat-card .stat-info .stat-value { font-size: 20px; font-weight: 700; color: #1a1f36; line-height: 1.2; }
    .stat-card .stat-info .stat-label { font-size: 11px; color: #6b7280; text-transform: uppercase; letter-spacing: 0.3px; }

    /* ─── Table card ─── */
    .table-card { background: #fff; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.04); overflow: hidden; }
    .table-card .card-header { padding: 12px 16px; background: #fafbfc; border-bottom: 1px solid #eee; display: flex; justify-content: space-between; align-items: center; }
    .table-card .card-header h5 { font-size: 14px; font-weight: 600; margin: 0; color: #374151; }

    /* ─── Desktop table ─── */
    .visa-table { width: 100%; margin: 0; border-collapse: collapse; }
    .visa-table thead { background: #f9fafb; }
    .visa-table thead th { padding: 10px 14px; font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; color: #6b7280; border-bottom: 1px solid #e5e7eb; white-space: nowrap; }
    .visa-table tbody tr { border-bottom: 1px solid #f3f4f6; transition: background 0.15s; }
    .visa-table tbody tr:last-child { border-bottom: none; }
    .visa-table tbody tr:hover { background: #f9fafb; }
    .visa-table tbody td { padding: 12px 14px; font-size: 13px; color: #374151; vertical-align: middle; }

    /* ─── Status pills ─── */
    .status-pill { display: inline-flex; align-items: center; gap: 4px; padding: 4px 10px; border-radius: 12px; font-size: 11px; font-weight: 600; }
    .status-pill.success  { background: #d1fae5; color: #065f46; }
    .status-pill.pending  { background: #fef3c7; color: #92400e; }
    .status-pill.cancelled{ background: #fee2e2; color: #991b1b; }

    /* ─── Action button ─── */
    .action-btn { display: inline-flex; align-items: center; gap: 6px; padding: 6px 12px; background: linear-gradient(135deg, #886CC0 0%, #a78bfa 100%); color: #fff; border-radius: 6px; font-size: 12px; font-weight: 500; text-decoration: none; transition: all 0.2s; }
    .action-btn:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(136,108,192,0.35); color: #fff; text-decoration: none; }

    /* ─── Mobile cards ─── */
    .mobile-appointment-cards { display: none; padding: 12px; }
    .appt-card { background: #fff; border: 1px solid #f0f0f0; border-radius: 10px; padding: 14px; margin-bottom: 10px; }
    .appt-card:last-child { margin-bottom: 0; }
    .appt-card-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px; }
    .appt-card-header .vfs-id { font-size: 15px; font-weight: 700; color: #886CC0; }
    .appt-card-header .appt-date { font-size: 11px; color: #9ca3af; }
    .appt-card-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 8px 12px; margin-bottom: 12px; }
    .appt-field label { display: block; font-size: 10px; text-transform: uppercase; letter-spacing: 0.4px; color: #9ca3af; margin-bottom: 2px; }
    .appt-field span { font-size: 12px; color: #374151; font-weight: 500; }
    .appt-card-footer { display: flex; justify-content: space-between; align-items: center; padding-top: 10px; border-top: 1px solid #f3f4f6; }
    .appt-card-footer .pills { display: flex; gap: 6px; flex-wrap: wrap; }
    .appt-card-footer .action-btn { padding: 6px 14px; }

    .empty-state { text-align: center; padding: 50px 20px; color: #9ca3af; }
    .empty-state i { font-size: 40px; margin-bottom: 12px; color: #d1d5db; }

    /* ─── Responsive breakpoints ─── */
    @media (max-width: 991px) {
        .stats-row { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 767px) {
        .stats-row { grid-template-columns: repeat(2, 1fr); gap: 8px; margin-bottom: 12px; }
        .stat-card { padding: 10px 12px; }
        .stat-card .stat-icon { width: 36px; height: 36px; font-size: 15px; }
        .stat-card .stat-info .stat-value { font-size: 17px; }

        /* Hide table, show cards */
        .desktop-table-wrapper { display: none; }
        .mobile-appointment-cards { display: block; }

        .page-header-box { padding: 12px 14px; }
        .page-header-box .page-title { font-size: 15px; }
    }
    @media (max-width: 480px) {
        .stats-row { grid-template-columns: repeat(2, 1fr); }
        .appt-card-grid { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')
<div class="container-fluid visa-page">

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="page-header-box">
        <div>
            <h1 class="page-title"><i class="fas fa-calendar-check"></i> VFS Appointments</h1>
            <p class="page-subtitle">Manage appointments from Sales Portal</p>
        </div>
    </div>

    @php
        $baseStats = $allAppointments ?? $appointments;
        $total              = count($baseStats);
        $paymentPending     = collect($baseStats)->where('payment_status', 'pending')->count();
        $paymentConfirmed   = collect($baseStats)->where('payment_status', 'confirmed')->count();
        $processingCompleted = collect($baseStats)->where('processing_status', 'completed')->count();
    @endphp

    <div class="stats-row">
        <div class="stat-card">
            <div class="stat-icon total"><i class="fas fa-folder-open"></i></div>
            <div class="stat-info"><div class="stat-value">{{ $total }}</div><div class="stat-label">Total</div></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon pending"><i class="fas fa-clock"></i></div>
            <div class="stat-info"><div class="stat-value">{{ $paymentPending }}</div><div class="stat-label">Payment Pending</div></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon confirmed"><i class="fas fa-check-circle"></i></div>
            <div class="stat-info"><div class="stat-value">{{ $paymentConfirmed }}</div><div class="stat-label">Confirmed</div></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon confirmed"><i class="fas fa-flag-checkered"></i></div>
            <div class="stat-info"><div class="stat-value">{{ $processingCompleted }}</div><div class="stat-label">Completed</div></div>
        </div>
    </div>

    <div class="table-card">
        <div class="card-header" style="background: #fff; padding: 16px 20px; border-bottom: 1px solid #eee;">
            <div class="d-flex align-items-center" style="gap: 20px; font-size: 14px; font-weight: 600;">
                <a href="{{ route('admin.vfs.index', ['status' => 'all']) }}" style="text-decoration: none; display: flex; align-items: center; gap: 6px; color: {{ $status === 'all' ? '#1a1f36' : '#6b7280' }}; border-bottom: {{ $status === 'all' ? '2px solid #1a1f36' : '2px solid transparent' }}; padding-bottom: 4px;">
                    <i class="fas fa-list"></i> All
                </a>
                <a href="{{ route('admin.vfs.index', ['status' => 'pending']) }}" style="text-decoration: none; display: flex; align-items: center; gap: 6px; color: {{ $status === 'pending' ? '#d97706' : '#6b7280' }}; border-bottom: {{ $status === 'pending' ? '2px solid #d97706' : '2px solid transparent' }}; padding-bottom: 4px;">
                    <i class="far fa-clock"></i> Pending
                </a>
                <a href="{{ route('admin.vfs.index', ['status' => 'under_review']) }}" style="text-decoration: none; display: flex; align-items: center; gap: 6px; color: {{ $status === 'under_review' ? '#0284c7' : '#6b7280' }}; border-bottom: {{ $status === 'under_review' ? '2px solid #0284c7' : '2px solid transparent' }}; padding-bottom: 4px;">
                    <i class="fas fa-search"></i> Under Review
                </a>
                <a href="{{ route('admin.vfs.index', ['status' => 'success']) }}" style="text-decoration: none; display: flex; align-items: center; gap: 6px; color: {{ $status === 'success' ? '#059669' : '#6b7280' }}; border-bottom: {{ $status === 'success' ? '2px solid #059669' : '2px solid transparent' }}; padding-bottom: 4px;">
                    <i class="far fa-check-circle"></i> Success
                </a>
                <a href="{{ route('admin.vfs.index', ['status' => 'rejected']) }}" style="text-decoration: none; display: flex; align-items: center; gap: 6px; color: {{ $status === 'rejected' ? '#dc2626' : '#6b7280' }}; border-bottom: {{ $status === 'rejected' ? '2px solid #dc2626' : '2px solid transparent' }}; padding-bottom: 4px;">
                    <i class="far fa-times-circle"></i> Rejected
                </a>
            </div>
        </div>

        {{-- ═══════════════════════════════════
             DESKTOP TABLE  (hidden on mobile)
        ════════════════════════════════════ --}}
        <div class="desktop-table-wrapper">
            <div class="table-responsive">
                <table class="visa-table datatable">
                    <thead>
                        <tr>
                            <th>VFS ID</th>
                            <th>Client</th>
                            <th>Applicant</th>
                            <th>Supplier</th>
                            <th>Payment Status</th>
                            <th>Processing Status</th>
                            <th>Created</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($appointments as $app)
                            @php
                                $paymentStatus    = strtolower($app['payment_status'] ?? 'pending');
                                $processingStatus = strtolower($app['processing_status'] ?? 'pending');
                                $paymentClass = in_array($paymentStatus, ['confirmed','paid','success','verified','collected']) ? 'success' : 'pending';
                                $processingClass = match($processingStatus) {
                                    'confirmed','completed','approved','success' => 'success',
                                    'cancelled','rejected'                       => 'cancelled',
                                    default                                      => 'pending'
                                };
                            @endphp
                            <tr>
                                <td data-order="{{ $app['id'] ?? 0 }}">
                                    <span class="fw-bold text-primary">{{ $app['vfs_id'] ?? '-' }}</span>
                                </td>
                                <td>
                                    <div class="d-flex flex-column">
                                        <span class="badge bg-light text-dark mb-1" style="width:fit-content;">
                                            {{ ucfirst($app['client_type'] ?? 'Customer') }}
                                        </span>
                                        @if(($app['client_type'] ?? '') === 'agent')
                                            <small class="text-muted"><i class="fas fa-user-tie"></i> {{ $app['agent'] }}</small>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex flex-column">
                                        <span class="fw-bold">{{ $app['prefix'] ?? '' }} {{ $app['name'] }}</span>
                                        <small class="text-muted">
                                            <i class="fas fa-flag"></i> {{ $app['country'] ?? 'N/A' }}
                                            &bull; {{ ucfirst($app['visa_type'] ?? '') }}
                                        </small>
                                    </div>
                                </td>
                                <td>{{ $app['supplier'] ?? '-' }}</td>
                                <td>
                                    <span class="status-pill {{ $paymentClass }}">
                                        <i class="fas fa-circle" style="font-size:6px;"></i> {{ ucfirst($paymentStatus) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="status-pill {{ $processingClass }}">
                                        <i class="fas fa-circle" style="font-size:6px;"></i> {{ ucfirst($processingStatus) }}
                                    </span>
                                </td>
                                <td>
                                    <small class="text-muted">
                                        {{ isset($app['created_at']) ? \Carbon\Carbon::parse($app['created_at'])->format('d M Y') : '-' }}
                                    </small>
                                </td>
                                <td>
                                    <a href="{{ route('admin.vfs.show', $app['id']) }}" class="action-btn">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8">
                                    <div class="empty-state">
                                        <i class="fas fa-calendar-times d-block"></i>
                                        No appointments found.
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- ═══════════════════════════════════
             MOBILE CARDS  (hidden on desktop)
        ════════════════════════════════════ --}}
        <div class="mobile-appointment-cards">
            @forelse($appointments as $app)
                @php
                    $paymentStatus    = strtolower($app['payment_status'] ?? 'pending');
                    $processingStatus = strtolower($app['processing_status'] ?? 'pending');
                    $paymentClass = in_array($paymentStatus, ['confirmed','paid','success','verified','collected']) ? 'success' : 'pending';
                    $processingClass = match($processingStatus) {
                        'confirmed','completed','approved','success' => 'success',
                        'cancelled','rejected'                       => 'cancelled',
                        default                                      => 'pending'
                    };
                @endphp
                <div class="appt-card">
                    <div class="appt-card-header">
                        <span class="vfs-id">{{ $app['vfs_id'] ?? '-' }}</span>
                        <span class="appt-date">
                            <i class="fas fa-calendar-alt me-1"></i>
                            {{ isset($app['created_at']) ? \Carbon\Carbon::parse($app['created_at'])->format('d M Y') : '-' }}
                        </span>
                    </div>

                    <div class="appt-card-grid">
                        <div class="appt-field">
                            <label>Applicant</label>
                            <span>{{ $app['prefix'] ?? '' }} {{ $app['name'] }}</span>
                        </div>
                        <div class="appt-field">
                            <label>Country / Type</label>
                            <span>{{ $app['country'] ?? 'N/A' }} &bull; {{ ucfirst($app['visa_type'] ?? '') }}</span>
                        </div>
                        <div class="appt-field">
                            <label>Client</label>
                            <span>
                                {{ ucfirst($app['client_type'] ?? 'Customer') }}
                                @if(($app['client_type'] ?? '') === 'agent')
                                    — {{ $app['agent'] }}
                                @endif
                            </span>
                        </div>
                        <div class="appt-field">
                            <label>Supplier</label>
                            <span>{{ $app['supplier'] ?? '-' }}</span>
                        </div>
                    </div>

                    <div class="appt-card-footer">
                        <div class="pills">
                            <span class="status-pill {{ $paymentClass }}">
                                <i class="fas fa-circle" style="font-size:6px;"></i> {{ ucfirst($paymentStatus) }}
                            </span>
                            <span class="status-pill {{ $processingClass }}">
                                <i class="fas fa-circle" style="font-size:6px;"></i> {{ ucfirst($processingStatus) }}
                            </span>
                        </div>
                        <a href="{{ route('admin.vfs.show', $app['id']) }}" class="action-btn">
                            <i class="fas fa-eye"></i> View
                        </a>
                    </div>
                </div>
            @empty
                <div class="empty-state">
                    <i class="fas fa-calendar-times d-block"></i>
                    No appointments found.
                </div>
            @endforelse
        </div>

    </div>
</div>
@endsection