@extends('layouts.admin')

@section('title', 'Application Details')

@push('page-styles')
<style>
    /* Page Scrolling Fix */
    .content-body {
        overflow-y: auto !important;
        overflow-x: hidden !important;
    }
    
    .content-body > .container-fluid {
        padding-bottom: 60px !important;
    }

    /* Professional Card Styling */
    .app-card {
        border: none;
        border-radius: 8px;
        box-shadow: 0 1px 8px rgba(0,0,0,0.06);
        overflow: hidden;
        height: fit-content !important;
        margin-bottom: 16px;
    }
    
    .app-card .card-header {
        background: linear-gradient(135deg, #f8f9fa 0%, #fff 100%);
        border-bottom: 1px solid #eee;
        padding: 10px 14px;
    }

    .app-card .card-header.bg-warning { background: linear-gradient(135deg, #ffc107 0%, #fd7e14 100%) !important; }
    .app-card .card-header.bg-success { background: linear-gradient(135deg, #28a745 0%, #20c997 100%) !important; }
    .app-card .card-header.bg-danger { background: linear-gradient(135deg, #dc3545 0%, #e83e8c 100%) !important; }
    .app-card .card-header.bg-info { background: linear-gradient(135deg, #17a2b8 0%, #138496 100%) !important; }
    .app-card .card-header.bg-secondary { background: linear-gradient(135deg, #6c757d 0%, #868e96 100%) !important; }
    .app-card .card-header.bg-dark { background: linear-gradient(135deg, #343a40 0%, #495057 100%) !important; }
    .app-card .card-header.bg-primary { background: linear-gradient(135deg, #007bff 0%, #0056b3 100%) !important; }
    
    .app-card .card-title {
        font-size: 13px;
        font-weight: 600;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    
    .app-card .card-body {
        padding: 12px 14px;
    }
    
    /* Compact Info Grid */
    .info-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 8px;
    }
    
    .info-item {
        padding: 8px 10px;
        background: #f8f9fc;
        border-radius: 6px;
        border-left: 3px solid var(--primary, #886CC0);
    }
    
    .info-item label {
        font-size: 10px;
        color: #6c757d;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        margin-bottom: 1px;
        display: block;
    }
    
    .info-item .value {
        font-size: 13px;
        font-weight: 600;
        color: #2d3436;
        margin: 0;
        line-height: 1.3;
    }
    
    /* Document Gallery */
    .doc-gallery {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 8px;
    }
    
    .doc-item {
        text-align: center;
        padding: 8px;
        background: #f8f9fc;
        border-radius: 6px;
        text-decoration: none;
    }
    
    .doc-item:hover {
        background: #eef0f5;
    }
    
    .doc-item .doc-label {
        font-size: 9px;
        font-weight: 600;
        color: #6c757d;
        text-transform: uppercase;
        margin-bottom: 6px;
    }
    
    .doc-item img {
        width: 100%;
        height: 60px;
        object-fit: cover;
        border-radius: 4px;
        border: 1px solid #e9ecef;
    }
    
    .doc-item .pdf-icon {
        width: 100%;
        height: 60px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        background: #fff;
        border-radius: 4px;
        border: 1px solid #e9ecef;
    }
    
    .doc-item .pdf-icon i {
        font-size: 20px;
        color: #dc3545;
    }
    
    .doc-item .pdf-icon span {
        font-size: 9px;
        color: #6c757d;
        margin-top: 2px;
    }
    
    /* Status Badge */
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }
    
    .status-badge.approved { background: #d4edda; color: #155724; }
    .status-badge.pending { background: #fff3cd; color: #856404; }
    .status-badge.rejected { background: #f8d7da; color: #721c24; }
    .status-badge.under_review { background: #cff4fc; color: #055160; }
    
    /* Action Buttons */
    .action-btn {
        width: 100%;
        padding: 10px 16px;
        font-size: 13px;
        font-weight: 600;
        border-radius: 6px;
        border: none;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        cursor: pointer;
        transition: all 0.15s;
    }
    
    .action-btn.approve {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        color: white;
    }

    .action-btn.approve:hover { opacity: 0.9; }
    
    .action-btn.reject {
        background: linear-gradient(135deg, #dc3545 0%, #e83e8c 100%);
        color: white;
    }

    .action-btn.reject:hover { opacity: 0.9; }

    .action-btn.process {
        background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
        color: white;
    }

    /* Page Header */
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 16px;
        padding: 12px 16px;
        background: linear-gradient(135deg, #fff 0%, #f8f9fc 100%);
        border-radius: 8px;
        box-shadow: 0 1px 8px rgba(0,0,0,0.05);
    }
    
    .page-header .app-id {
        font-size: 16px;
        font-weight: 700;
        color: #2d3436;
        margin: 0 0 2px 0;
    }
    
    .back-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 12px;
        background: #f8f9fc;
        border: 1px solid #ddd;
        border-radius: 6px;
        color: #495057;
        font-weight: 500;
        font-size: 13px;
        text-decoration: none;
    }
    
    .back-btn:hover {
        background: #e9ecef;
        color: #2d3436;
        text-decoration: none;
    }

    /* Submitter Info */
    .submitter-info {
        display: flex;
        gap: 8px;
    }
    
    .submitter-info .info-item {
        flex: 1;
    }

    /* Status Center */
    .status-center {
        text-align: center;
        padding: 12px 8px;
    }
    
    .status-center i {
        font-size: 28px;
        margin-bottom: 6px;
    }
    
    .status-center h5 {
        font-size: 14px;
        margin-bottom: 4px;
    }
    
    .status-center p {
        font-size: 11px;
        color: #6c757d;
        margin: 0;
    }

    /* Verify Note */
    .verify-note {
        display: flex;
        align-items: center;
        gap: 6px;
        padding: 8px 10px;
        border-radius: 6px;
        font-size: 11px;
    }
    
    .verify-note.success {
        background: #d4edda;
        color: #155724;
    }
    
    .verify-note.danger {
        background: #f8d7da;
        color: #721c24;
    }
    
    .verify-note.warning {
        background: #fff3cd;
        color: #856404;
    }

    @media (max-width: 768px) {
        .info-grid { grid-template-columns: 1fr; }
        .submitter-info { flex-direction: column; gap: 8px; }
    }
</style>
@endpush

@section('content')
<div class="container-fluid">

    {{-- Alert Messages --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }} 
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }} 
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Page Header --}}
    <div class="page-header">
        <div>
            <h4 class="app-id">Application TXNVIS{{ $application['id'] ?? 'N/A' }}</h4>
            @php
                $primaryUser = $application['applicants'][0] ?? null;
                $paymentStatus = strtolower($primaryUser['payment_status'] ?? $application['payment_status'] ?? 'pending');
                $processingStatus = str_replace(' ', '_', strtolower($primaryUser['processing_status'] ?? $application['processing_status'] ?? 'pending'));
                $paymentClass = in_array($paymentStatus, ['confirmed', 'paid', 'success', 'verified', 'collected']) ? 'approved' : 'pending';
                $processingClass = match($processingStatus) {
                    'approved' => 'approved',
                    'rejected' => 'rejected',
                    'under_review', 'processing' => 'under_review',
                    default => 'pending'
                };
            @endphp
            <div class="d-flex align-items-center gap-2 mt-2">
                <span class="status-badge {{ $paymentClass }}">
                    <i class="fas fa-credit-card" style="font-size: 10px;"></i> Payment: {{ ucfirst($paymentStatus) }}
                </span>
                @php $displayProcessing = $processingStatus === 'processing' ? 'under review' : str_replace('_', ' ', $processingStatus); @endphp
                <span class="status-badge {{ $processingClass }}">
                    <i class="fas fa-tasks" style="font-size: 10px;"></i> Processing: {{ ucfirst($displayProcessing) }}
                </span>
            </div>
        </div>
        <a href="{{ route('admin.sales-visas.index') }}" class="back-btn">
            <i class="fas fa-arrow-left"></i> Back to List
        </a>
    </div>
    
    <div class="row g-3">
        
        {{-- Left Column: Applicants --}}
        <div class="col-lg-8">
            
            @if(isset($application['applicants']) && is_array($application['applicants']))
                @foreach($application['applicants'] as $index => $applicant)
                    <div class="card app-card">
                        <div class="card-header">
                            <h5 class="card-title text-primary"><i class="fas fa-user-circle"></i> Applicant #{{ $index + 1 }}</h5>
                        </div>
                        <div class="card-body">
                            {{-- Info Grid --}}
                            <div class="info-grid mb-3">
                                <div class="info-item">
                                    <label>Full Name</label>
                                    <p class="value">{{ $applicant['f_name'] }} {{ $applicant['l_name'] }}</p>
                                </div>
                                <div class="info-item">
                                    <label>Passport Number</label>
                                    <p class="value">{{ $applicant['passport_no'] ?? 'N/A' }}</p>
                                </div>
                                <div class="info-item">
                                    <label>Nationality</label>
                                    <p class="value">{{ $applicant['nationality'] ?? 'N/A' }}</p>
                                </div>
                                <div class="info-item">
                                    <label>Date of Birth</label>
                                    <p class="value">{{ isset($applicant['dob']) ? \Carbon\Carbon::parse($applicant['dob'])->format('d M Y') : 'N/A' }}</p>
                                </div>
                                <div class="info-item">
                                    <label>Visa Pack</label>
                                    <p class="value">{{ $application['visa_pack_name'] ?? 'N/A' }}</p>
                                </div>
                                <div class="info-item">
                                    <label>Amount</label>
                                    <p class="value">{{ $applicant['payable_amount'] ?? '0' }}</p>
                                </div>
                                @if(!empty($applicant['govt_fees']))
                                    @foreach($applicant['govt_fees'] as $index => $fee)
                                        <div class="info-item">
                                            <label>Govt Fee #{{ $index + 1 }}</label>
                                            <p class="value">{{ number_format((float)$fee['amount'], 3) }} BHD</p>
                                        </div>
                                        <div class="info-item">
                                            <label>Govt Txn #{{ $index + 1 }}</label>
                                            <p class="value">{{ $fee['transaction_no'] ?? 'N/A' }}</p>
                                        </div>
                                        @if(!empty($fee['govt_fee_description']))
                                            <div class="info-item">
                                                <label>Description #{{ $index + 1 }}</label>
                                                <p class="value">{{ $fee['govt_fee_description'] }}</p>
                                            </div>
                                        @endif
                                    @endforeach
                                @else
                                    <div class="info-item">
                                        <label>Govt Fee</label>
                                        <p class="value">{{ !empty($applicant['govt_fee_amount']) ? number_format((float)$applicant['govt_fee_amount'], 3) . ' BHD' : 'N/A' }}</p>
                                    </div>
                                    <div class="info-item">
                                        <label>Govt Txn No</label>
                                        <p class="value">{{ $applicant['govt_fee_transaction_no'] ?? 'N/A' }}</p>
                                    </div>
                                 @endif
                            </div>
                            
                            {{-- Documents --}}
                            <h6 class="text-muted small font-weight-bold mb-2 text-uppercase">Documents</h6>
                            
                            @php
    // Correct base URL (must be clean in .env)
    $portalBase = rtrim(env('SALES_PORTAL_URL'), '/');

    $docs = [
        'Passport Front' => $applicant['passport_front'] ?? null,
        'Passport Back'  => $applicant['passport_back'] ?? null,
        'Bank Statement' => $applicant['bank_doc'] ?? null,
        'Payment Proof'  => $applicant['payment_proof'] ?? null,
    ];

    if (!empty($applicant['govt_fees'])) {
        foreach ($applicant['govt_fees'] as $index => $fee) {
            if (!empty($fee['payment_proof'])) {
                $label = 'Govt Fee Proof #' . ($index + 1);
                if (!empty($fee['govt_fee_description'])) {
                    $label .= ' (' . $fee['govt_fee_description'] . ')';
                }
                $docs[$label] = $fee['payment_proof'];
            }
        }
    } else {
        $docs['Govt Fee Proof'] = $applicant['govt_fee_payment_proof'] ?? null;
    }
@endphp

                            <div class="doc-gallery">
                                @foreach($docs as $label => $docPath)
                                    @if($docPath)
                                        @php
    $cleanPath = ltrim($docPath, '/');

    // Ensure correct storage path
    if (!Str::startsWith($cleanPath, 'storage/app/public/') && !Str::startsWith($docPath, ['http://', 'https://'])) {
        $cleanPath = 'storage/app/public/' . $cleanPath;
    }

    // FINAL URL (safe)
    $fullUrl = Str::startsWith($docPath, ['http://', 'https://'])
        ? $docPath
        : $portalBase . '/' . ltrim($cleanPath, '/');

    $isPdf = Str::endsWith(strtolower($docPath), '.pdf');
@endphp
                                        
                                        <a href="{{ $fullUrl }}" target="_blank" class="doc-item">
                                            <div class="doc-label">{{ $label }}</div>
                                            @if($isPdf)
                                                <div class="pdf-icon">
                                                    <i class="fas fa-file-pdf"></i>
                                                    <span>View PDF</span>
                                                </div>
                                            @else
                                                <img src="{{ $fullUrl }}" alt="{{ $label }}" loading="lazy">
                                            @endif
                                        </a>
                                    @endif
                                @endforeach
                            </div>
                            
                            @if(!array_filter($docs))
                                <div class="text-center py-2 text-muted small">No documents uploaded</div>
                            @endif

                        </div>
                    </div>
                @endforeach
            @else
                <div class="alert alert-warning">No applicant data found.</div>
            @endif

            {{-- Submitted By Card --}}
            @if(isset($application['user']))
            <div class="card app-card mb-3">
                <div class="card-header">
                    <h5 class="card-title text-info"><i class="fas fa-user-tag"></i> Sales Person</h5>
                </div>
                <div class="card-body">
                    <div class="submitter-info">
                        <div class="info-item">
                            <label>Name</label>
                            <p class="value">{{ $application['user']['name'] ?? 'N/A' }}</p>
                        </div>
                        <div class="info-item">
                            <label>Email</label>
                            <p class="value">{{ $application['user']['email'] ?? 'N/A' }}</p>
                        </div>
                        <div class="info-item">
                            <label>Client Type</label>
                            <p class="value">{{ ucfirst($application['client_type'] ?? 'N/A') }}</p>
                        </div>
                    </div>
                </div>
            </div>
            @endif

        </div>

        {{-- Right Column: Payment & Actions --}}
        <div class="col-lg-4">
            
            {{-- Payment Status Card --}}
            @php
                $primary = $application['applicants'][0] ?? null;
                // Use applicant-level payment_status instead of application-level if moved
                $appPaymentStatus = $primary['payment_status'] ?? $application['payment_status'] ?? 'pending';
                $isPaid = in_array(strtolower($appPaymentStatus), ['paid', 'verified', 'confirmed', 'success', 'collected']);
            @endphp
            <div class="card app-card mb-3">
                <div class="card-header {{ $isPaid ? 'bg-success' : 'bg-warning' }} text-white">
                    <h5 class="card-title text-white">
                        <i class="fas {{ $isPaid ? 'fa-check-circle' : 'fa-hourglass-half' }}"></i> Payment
                        <span class="ms-auto badge {{ $isPaid ? 'bg-white text-success' : 'bg-white text-dark' }}">
                            {{ ucfirst($appPaymentStatus) }}
                        </span>
                    </h5>
                </div>
                <div class="card-body">
                    <div class="payment-row" style="display: flex; justify-content: space-between; padding: 6px 0; border-bottom: 1px dashed #eee;">
                        <span class="label" style="color: #6c757d; font-size: 12px;">Amount</span>
                        <span class="value" style="font-weight: 700; font-size: 14px;">{{ $primary['payable_amount'] ?? '0' }}</span>
                    </div>

                    <hr class="my-2">

                    @if($isPaid)
                        <div class="verify-note success">
                            <i class="fas fa-check-circle"></i>
                            <span>Verified by Accounts Dept.</span>
                        </div>
                    @else
                        <div class="verify-note warning">
                            <i class="fas fa-clock"></i>
                            <span>Awaiting payment verification</span>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Visa Decision Card --}}
            <div class="card app-card">
                <div class="card-header {{ !$isPaid ? 'bg-secondary' : 'bg-dark' }} text-white">
                    <h5 class="card-title text-white">
                        <i class="fas fa-stamp"></i> Visa Decision
                        
                        @if($processingStatus == 'approved')
                            <span class="ms-auto badge bg-success">Approved</span>
                        @elseif($processingStatus == 'rejected')
                            <span class="ms-auto badge bg-danger">Rejected</span>
                        @elseif($processingStatus == 'under_review' || $processingStatus == 'processing' || $processingStatus == 'in_progress')
                            <span class="ms-auto badge bg-info text-dark">Under Review</span>
                        @endif
                    </h5>
                </div>
                <div class="card-body">
                    
                    {{-- CASE 1: Payment Not Verified --}}
                    @if(!$isPaid)
                        <div class="status-center text-muted">
                            <i class="fas fa-lock opacity-50"></i>
                            <h5>Actions Locked</h5>
                            <p>Waiting for payment verification</p>
                        </div>

                    {{-- CASE 2: Verified, Ready to Process (Status: pending) --}}
                    @elseif($processingStatus == 'pending')
                        <div class="text-center py-3">
                            <i class="fas fa-passport fa-2x text-primary mb-3"></i>
                            <h6 class="fw-bold">Ready for Processing</h6>
                            <p class="small text-muted mb-3">
                                Payment verified. Submit application to the government portal and enter the ref number.
                            </p>
                            
                            <button type="button" class="action-btn process" data-bs-toggle="modal" data-bs-target="#processingModal">
                                <i class="fas fa-sync-alt"></i> Update as Processing
                            </button>
                        </div>

                    {{-- CASE 3: Under Review (Processing Started) --}}
                    @elseif($processingStatus == 'under_review' || $processingStatus == 'processing' || $processingStatus == 'in_progress')
                        
                        <div class="alert alert-info py-2 px-3 mb-3 small d-flex justify-content-between align-items-center">
                            <div>
                                <strong><i class="fas fa-info-circle"></i> Status:</strong> Under Review
                            </div>
                            <div class="text-end">
                                <span class="d-block text-muted" style="font-size:9px;">GOV REF</span>
                                <strong>
                                    {{ $primary['visa_app_id'] ?? 'N/A' }}
                                    <button type="button" class="btn btn-link btn-sm p-0 ms-1 text-primary" data-bs-toggle="modal" data-bs-target="#editGovRefModal" title="Edit Government Reference">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                </strong>
                            </div>
                        </div>

                        <p class="small text-muted mb-3">Application is currently under review. Finalize the decision:</p>
                        
                        <div class="d-grid gap-2">
                            <button type="button" class="action-btn approve" data-bs-toggle="modal" data-bs-target="#approveModal">
                                <i class="fas fa-check-circle"></i> Approve Visa
                            </button>

                            <button type="button" class="action-btn reject" data-bs-toggle="modal" data-bs-target="#rejectModal">
                                <i class="fas fa-times-circle"></i> Reject Visa
                            </button>
                            
                            <button type="button" class="btn btn-outline-primary btn-sm mt-1" data-bs-toggle="modal" data-bs-target="#manageGovtPaymentsModal">
                                <i class="fas fa-money-check-alt"></i> Manage Govt Payments
                            </button>
                        </div>

                    {{-- CASE 4: Final Decisions --}}
                    @elseif($processingStatus == 'approved')
                        <div class="status-center text-success">
                            <i class="fas fa-check-circle"></i>
                            <h5>Visa Approved</h5>
                            <p class="small text-muted mb-2">Application ID: {{ $primary['visa_app_id'] ?? 'N/A' }}</p>
                            @php
                                $docPath = $application['visa_document'] ?? null;
                                if ($docPath) {
                                    $apiBase = env('SALES_PORTAL_URL'); 
                                    $portalBase = rtrim(str_replace('/api', '', $apiBase), '/');
                                    $cleanPath = ltrim($docPath, '/');
                                    if (!Str::startsWith($cleanPath, 'storage/app/public/') && !Str::startsWith($docPath, ['http', 'https'])) {
                                        $cleanPath = 'storage/app/public/' . $cleanPath;
                                    }
                                    $docUrl = Str::startsWith($docPath, ['http', 'https']) ? $docPath : $portalBase . '/' . $cleanPath;
                                }
                            @endphp
                            @if(isset($docUrl))
                                <a href="{{ $docUrl }}" target="_blank" download class="btn btn-sm btn-outline-success mt-2">
                                    <i class="fas fa-download"></i> Download Visa
                                </a>
                            @endif
                        </div>

                    @elseif($processingStatus == 'rejected')
                        <div class="status-center text-danger">
                            <i class="fas fa-times-circle"></i>
                            <h5>Visa Rejected</h5>
                            @php
                                $docPath = $application['rejection_document'] ?? null;
                                if ($docPath) {
                                    $apiBase = env('SALES_PORTAL_URL'); 
                                    $portalBase = rtrim(str_replace('/api', '', $apiBase), '/');
                                    $cleanPath = ltrim($docPath, '/');
                                    if (!Str::startsWith($cleanPath, 'storage/app/public/') && !Str::startsWith($docPath, ['http', 'https'])) {
                                        $cleanPath = 'storage/app/public/' . $cleanPath;
                                    }
                                    $docUrl = Str::startsWith($docPath, ['http', 'https']) ? $docPath : $portalBase . '/' . $cleanPath;
                                }
                            @endphp
                            @if(isset($docUrl))
                                <a href="{{ $docUrl }}" target="_blank" download class="btn btn-sm btn-outline-danger mt-2">
                                    <i class="fas fa-download"></i> Download Document
                                </a>
                            @endif
                        </div>
                    @endif

                </div>
            </div>

        </div>

    </div>

</div>

{{-- Processing Modal --}}
<div class="modal fade" id="processingModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title text-white">Start Processing</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.sales-visas.process', $application['id']) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Government Application No / Ref No <span class="text-danger">*</span></label>
                        <input type="text" name="gov_application_no" class="form-control" required placeholder="e.g. OMAN-VISA-2024-999" maxlength="50">
                        <div class="form-text">Enter the reference number obtained from the official government portal.</div>
                    </div>
                    
                    <div id="govt-payments-container">
                        {{-- First Payment (uses the exact old modal design layout) --}}
                        <div class="payment-row position-relative" id="govt-payment-row-0">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Amount (Govt Fee) <span class="text-danger">*</span></label>
                                    <input type="number" step="0.001" name="govt_fees[0][amount]" class="form-control" placeholder="e.g. 15.000" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Transaction No <span class="text-danger">*</span></label>
                                    <input type="text" name="govt_fees[0][transaction_no]" class="form-control" placeholder="Optional transaction ref" required>
                                </div>
                                <div class="col-12 mb-3">
                                    <label class="form-label fw-bold">Description / Note</label>
                                    <input type="text" name="govt_fees[0][govt_fee_description]" class="form-control" placeholder="e.g. Visa Fee, Biometrics, Courier...">
                                </div>
                                <div class="col-12 mb-3">
                                    <label class="form-label fw-bold">Payment Proof (Govt Fee)</label>
                                    <input type="file" name="govt_fees[0][payment_proof]" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                                    <div class="form-text">Upload receipt or proof of government payment.</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="text-end mb-3">
                        <button type="button" class="btn btn-sm btn-outline-primary" id="add-payment-row">
                            <i class="fas fa-plus me-1"></i>Add More Payment
                        </button>
                    </div>
                    <div class="alert alert-light border small">
                        <i class="fas fa-info-circle text-primary me-1"></i> 
                        This will change the status to <strong>"Under Review"</strong>.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update Status
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Edit Gov Ref Modal --}}
<div class="modal fade" id="editGovRefModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title text-white">Edit Government Reference</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.sales-visas.update-gov-ref', $application['id']) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Government Application No / Ref No <span class="text-danger">*</span></label>
                        <input type="text" name="gov_application_no" class="form-control" required value="{{ $primary['visa_app_id'] ?? '' }}" maxlength="50">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Manage Govt Payments Modal --}}
<div class="modal fade" id="manageGovtPaymentsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title text-white">Manage Government Payments</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.sales-visas.process', $application['id']) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    {{-- Pre-filled Gov Application No --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">Government Application No / Ref No <span class="text-danger">*</span></label>
                        <input type="text" name="gov_application_no" class="form-control" required value="{{ $primary['visa_app_id'] ?? '' }}" maxlength="50">
                        <div class="form-text">Reference number obtained from the official government portal.</div>
                    </div>
                    
                    <div id="manage-govt-payments-container">
                        @if(!empty($primary['govt_fees']))
                            @foreach($primary['govt_fees'] as $index => $fee)
                                <div class="payment-row position-relative {{ $index > 0 ? 'mt-4 pt-3 border-top' : '' }}" id="manage-govt-payment-row-{{ $index }}">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <span class="fw-bold text-secondary">Payment #{{ $index + 1 }}</span>
                                        @if($index > 0)
                                            <button type="button" class="btn btn-sm btn-outline-danger remove-manage-payment-row" data-index="{{ $index }}">
                                                <i class="fas fa-trash me-1"></i>Remove
                                            </button>
                                        @endif
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label fw-bold">Amount (Govt Fee) <span class="text-danger">*</span></label>
                                            <input type="number" step="0.001" name="govt_fees[{{ $index }}][amount]" class="form-control" placeholder="e.g. 15.000" required value="{{ $fee['amount'] }}">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label fw-bold">Transaction No <span class="text-danger">*</span></label>
                                            <input type="text" name="govt_fees[{{ $index }}][transaction_no]" class="form-control" placeholder="Optional transaction ref" required value="{{ $fee['transaction_no'] }}">
                                        </div>
                                        <div class="col-12 mb-3">
                                            <label class="form-label fw-bold">Description / Note</label>
                                            <input type="text" name="govt_fees[{{ $index }}][govt_fee_description]" class="form-control" placeholder="e.g. Visa Fee, Biometrics, Courier..." value="{{ $fee['govt_fee_description'] ?? '' }}">
                                        </div>
                                        <div class="col-12 mb-3">
                                            <label class="form-label fw-bold">Payment Proof (Govt Fee)</label>
                                            @if(!empty($fee['payment_proof']))
                                                <div class="mb-2 text-muted small">
                                                    <i class="fas fa-file-invoice text-success me-1"></i> Existing Proof Loaded
                                                </div>
                                                <input type="hidden" name="govt_fees[{{ $index }}][existing_payment_proof]" value="{{ $fee['payment_proof'] }}">
                                            @endif
                                            <input type="file" name="govt_fees[{{ $index }}][payment_proof]" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                                            <div class="form-text">Upload a new receipt/proof to replace the existing one.</div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            {{-- Fallback if no govt fees exist --}}
                            <div class="payment-row position-relative" id="manage-govt-payment-row-0">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold">Amount (Govt Fee) <span class="text-danger">*</span></label>
                                        <input type="number" step="0.001" name="govt_fees[0][amount]" class="form-control" placeholder="e.g. 15.000" required value="{{ $primary['govt_fee_amount'] ?? '' }}">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold">Transaction No <span class="text-danger">*</span></label>
                                        <input type="text" name="govt_fees[0][transaction_no]" class="form-control" placeholder="Optional transaction ref" required value="{{ $primary['govt_fee_transaction_no'] ?? '' }}">
                                    </div>
                                    <div class="col-12 mb-3">
                                        <label class="form-label fw-bold">Description / Note</label>
                                        <input type="text" name="govt_fees[0][govt_fee_description]" class="form-control" placeholder="e.g. Visa Fee, Biometrics, Courier..." value="">
                                    </div>
                                    <div class="col-12 mb-3">
                                        <label class="form-label fw-bold">Payment Proof (Govt Fee)</label>
                                        @if(!empty($primary['govt_fee_payment_proof']))
                                            <div class="mb-2 text-muted small">
                                                <i class="fas fa-file-invoice text-success me-1"></i> Existing Proof Loaded
                                            </div>
                                            <input type="hidden" name="govt_fees[0][existing_payment_proof]" value="{{ $primary['govt_fee_payment_proof'] }}">
                                        @endif
                                        <input type="file" name="govt_fees[0][payment_proof]" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                                        <div class="form-text">Upload receipt or proof of government payment.</div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                    
                    <div class="text-end mb-3">
                        <button type="button" class="btn btn-sm btn-outline-primary" id="add-manage-payment-row">
                            <i class="fas fa-plus me-1"></i>Add More Payment
                        </button>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Save Payments
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Approve Modal --}}
<div class="modal fade" id="approveModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title text-white">Approve Application</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.sales-visas.approve', $application['id']) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="visa_document" class="form-label fw-bold">
                            Upload Visa Document <span class="text-danger">*</span>
                        </label>
                        <input type="file" name="visa_document" id="visa_document" class="form-control" accept=".pdf,.jpg,.jpeg,.png" required>
                        <small class="text-muted">PDF or Image, max 10MB</small>
                    </div>
                    <div class="mb-3">
                        <label for="desc_note_approve" class="form-label fw-bold">Note to Applicant</label>
                        <textarea name="desc_note" id="desc_note_approve" class="form-control" rows="2" maxlength="1000" placeholder="Optional notes..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-check"></i> Confirm Approval
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Reject Modal --}}
<div class="modal fade" id="rejectModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title text-white">Reject Application</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.sales-visas.reject', $application['id']) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="rejection_document" class="form-label fw-bold">
                            Upload Rejection Document <span class="text-danger">*</span>
                        </label>
                        <input type="file" name="rejection_document" id="rejection_document" class="form-control" accept=".pdf,.jpg,.jpeg,.png" required>
                        <small class="text-muted">PDF or Image, max 10MB</small>
                    </div>
                    <div class="mb-3">
                        <label for="desc_note_reject" class="form-label fw-bold">Reason for Rejection <span class="text-danger">*</span></label>
                        <textarea name="desc_note" id="desc_note_reject" class="form-control" rows="3" maxlength="1000" required placeholder="Explain why the application is being rejected..."></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="refund_note" class="form-label fw-bold">Refund Note</label>
                        <textarea name="refund_note" id="refund_note" class="form-control" rows="2" maxlength="500" placeholder="Optional refund instructions..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-times"></i> Confirm Rejection
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // 1. Initial Processing Modal
    const container = document.getElementById('govt-payments-container');
    const addButton = document.getElementById('add-payment-row');
    if (container && addButton) {
        let rowIndex = 1; // Since row 0 is statically defined

        function createPaymentRow(index) {
            const div = document.createElement('div');
            div.className = 'payment-row position-relative mt-4 pt-3 border-top';
            div.id = `govt-payment-row-${index}`;
            div.innerHTML = `
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="fw-bold text-secondary">Additional Payment #${index + 1}</span>
                    <button type="button" class="btn btn-sm btn-outline-danger remove-payment-row" data-index="${index}">
                        <i class="fas fa-trash me-1"></i>Remove
                    </button>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Amount (Govt Fee) <span class="text-danger">*</span></label>
                        <input type="number" step="0.001" name="govt_fees[${index}][amount]" class="form-control" placeholder="e.g. 15.000" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Transaction No <span class="text-danger">*</span></label>
                        <input type="text" name="govt_fees[${index}][transaction_no]" class="form-control" placeholder="Optional transaction ref" required>
                    </div>
                    <div class="col-12 mb-3">
                        <label class="form-label fw-bold">Description / Note</label>
                        <input type="text" name="govt_fees[${index}][govt_fee_description]" class="form-control" placeholder="e.g. Visa Fee, Biometrics, Courier...">
                    </div>
                    <div class="col-12 mb-3">
                        <label class="form-label fw-bold">Payment Proof (Govt Fee)</label>
                        <input type="file" name="govt_fees[${index}][payment_proof]" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                        <div class="form-text">Upload receipt or proof of government payment.</div>
                    </div>
                </div>
            `;
            return div;
        }

        addButton.addEventListener('click', function() {
            container.appendChild(createPaymentRow(rowIndex++));
        });

        container.addEventListener('click', function(e) {
            const removeBtn = e.target.closest('.remove-payment-row');
            if (removeBtn) {
                const index = removeBtn.getAttribute('data-index');
                const row = document.getElementById(`govt-payment-row-${index}`);
                if (row) {
                    row.remove();
                    const rows = container.getElementsByClassName('payment-row');
                    Array.from(rows).forEach((rowEl, idx) => {
                        if (idx > 0) { // Skip the first static payment row
                            const header = rowEl.querySelector('.fw-bold.text-secondary');
                            if (header) {
                                header.textContent = `Additional Payment #${idx + 1}`;
                            }
                        }
                    });
                }
            }
        });
    }

    // 2. Manage Payments Modal (for adding payments AFTER starting processing)
    const manageContainer = document.getElementById('manage-govt-payments-container');
    const manageAddButton = document.getElementById('add-manage-payment-row');
    if (manageContainer && manageAddButton) {
        // Count existing rows
        const existingRows = manageContainer.getElementsByClassName('payment-row');
        let manageRowIndex = existingRows.length;

        function createManagePaymentRow(index) {
            const div = document.createElement('div');
            div.className = 'payment-row position-relative mt-4 pt-3 border-top';
            div.id = `manage-govt-payment-row-${index}`;
            div.innerHTML = `
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="fw-bold text-secondary">Additional Payment #${index + 1}</span>
                    <button type="button" class="btn btn-sm btn-outline-danger remove-manage-payment-row" data-index="${index}">
                        <i class="fas fa-trash me-1"></i>Remove
                    </button>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Amount (Govt Fee) <span class="text-danger">*</span></label>
                        <input type="number" step="0.001" name="govt_fees[${index}][amount]" class="form-control" placeholder="e.g. 15.000" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Transaction No <span class="text-danger">*</span></label>
                        <input type="text" name="govt_fees[${index}][transaction_no]" class="form-control" placeholder="Optional transaction ref" required>
                    </div>
                    <div class="col-12 mb-3">
                        <label class="form-label fw-bold">Description / Note</label>
                        <input type="text" name="govt_fees[${index}][govt_fee_description]" class="form-control" placeholder="e.g. Visa Fee, Biometrics, Courier...">
                    </div>
                    <div class="col-12 mb-3">
                        <label class="form-label fw-bold">Payment Proof (Govt Fee)</label>
                        <input type="file" name="govt_fees[${index}][payment_proof]" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                        <div class="form-text">Upload receipt or proof of government payment.</div>
                    </div>
                </div>
            `;
            return div;
        }

        manageAddButton.addEventListener('click', function() {
            manageContainer.appendChild(createManagePaymentRow(manageRowIndex++));
        });

        manageContainer.addEventListener('click', function(e) {
            const removeBtn = e.target.closest('.remove-manage-payment-row');
            if (removeBtn) {
                const index = removeBtn.getAttribute('data-index');
                const row = document.getElementById(`manage-govt-payment-row-${index}`);
                if (row) {
                    row.remove();
                    const rows = manageContainer.getElementsByClassName('payment-row');
                    Array.from(rows).forEach((rowEl, idx) => {
                        if (idx > 0) { // Skip the first static payment row
                            const header = rowEl.querySelector('.fw-bold.text-secondary');
                            if (header) {
                                header.textContent = `Payment #${idx + 1}`;
                            }
                        }
                    });
                }
            }
        });
    }
});
</script>

@endsection
