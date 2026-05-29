@extends('layouts.admin')

@section('title', 'Manage Application')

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
    }
    
    .app-card .card-header {
        background: linear-gradient(135deg, #f8f9fa 0%, #fff 100%);
        border-bottom: 1px solid #eee;
        padding: 10px 14px;
    }
    
    .app-card .card-header.bg-success {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%) !important;
    }
    
    .app-card .card-header.bg-warning {
        background: linear-gradient(135deg, #ffc107 0%, #fd7e14 100%) !important;
    }
    
    .app-card .card-header.bg-danger {
        background: linear-gradient(135deg, #dc3545 0%, #e83e8c 100%) !important;
    }
    
    .app-card .card-header.bg-dark {
        background: linear-gradient(135deg, #343a40 0%, #495057 100%) !important;
    }
    
    .app-card .card-header.bg-secondary {
        background: linear-gradient(135deg, #6c757d 0%, #868e96 100%) !important;
    }

    .app-card .card-header.bg-primary {
        background: linear-gradient(135deg, #007bff 0%, #0056b3 100%) !important;
    }
    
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
    
    .status-badge.success {
        background: #d4edda;
        color: #155724;
    }
    
    .status-badge.warning {
        background: #fff3cd;
        color: #856404;
    }
    
    .status-badge.danger {
        background: #f8d7da;
        color: #721c24;
    }

    .status-badge.info {
        background: #cff4fc;
        color: #055160;
    }
    
    /* Payment Info */
    .payment-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 6px 0;
        border-bottom: 1px dashed #eee;
    }
    
    .payment-row:last-child {
        border-bottom: none;
    }
    
    .payment-row .label {
        color: #6c757d;
        font-size: 12px;
    }
    
    .payment-row .value {
        font-weight: 700;
        font-size: 14px;
        color: #2d3436;
    }
    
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
    }
    
    .action-btn.approve {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        color: white;
    }
    
    .action-btn.approve:hover {
        opacity: 0.9;
    }
    
    .action-btn.reject {
        background: linear-gradient(135deg, #dc3545 0%, #e83e8c 100%);
        color: white;
    }
    
    .action-btn.reject:hover {
        opacity: 0.9;
    }

    .action-btn.process {
        background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
        color: white;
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
    
    /* Verification Note */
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
    
    /* Spacing Utilities */
    .gap-12 { gap: 12px; }
    .mb-12 { margin-bottom: 12px; }
    
    /* Submitted By Section */
    .submitter-info {
        display: flex;
        gap: 8px;
    }
    
    .submitter-info .info-item {
        flex: 1;
    }
    
    /* Make all row gaps tighter */
    .row.g-3 {
        --bs-gutter-y: 0.75rem;
        --bs-gutter-x: 0.75rem;
    }
    
    .mb-3 {
        margin-bottom: 0.75rem !important;
    }
    
    @media (max-width: 768px) {
        .info-grid {
            grid-template-columns: 1fr;
        }
        
        .doc-gallery {
            grid-template-columns: repeat(3, 1fr); /* Keep 3 cols for docs but smaller */
        }

        .page-header {
            flex-direction: column;
            gap: 12px;
            align-items: flex-start;
        }

        .page-header > div {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
        }
        
        .submitter-info {
            flex-direction: column;
            gap: 12px;
        }

        .payment-row {
            flex-direction: column;
            align-items: flex-start;
            gap: 4px;
        }
        
        .payment-row .value {
            align-self: flex-end;
        }
    }

    @media (max-width: 576px) {
        .doc-gallery {
            grid-template-columns: repeat(2, 1fr);
        }
        
        .action-flex {
            flex-direction: column;
        }
        
        .app-card .card-body {
            padding: 10px; /* Tighter padding on mobile */
        }
    }
</style>
@endpush

@section('content')
<div class="container-fluid">

    {{-- Alert Messages --}}
    {{-- Alerts handled globally by SweetAlert2 --}}
    
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Page Header --}}
    <div class="page-header">
        <div>
            <h4 class="app-id">Application #{{ $application['application_id'] ?? 'N/A' }}</h4>
            @php
                $statusClass = 'warning';
                if($application['application_status'] == 'Approved') $statusClass = 'success';
                elseif($application['application_status'] == 'Failed' || $application['application_status'] == 'Rejected') $statusClass = 'danger';
                elseif($application['application_status'] == 'Under Review') $statusClass = 'info';
            @endphp
            <span class="status-badge {{ $statusClass }}">
                <i class="fas fa-circle" style="font-size: 6px;"></i>
                {{ $application['application_status'] ?? 'Unknown' }}
            </span>
        </div>
        <a href="{{ route('admin.visas.index') }}" class="back-btn">
            <i class="fas fa-arrow-left"></i> Back to List
        </a>
    </div>

    <div class="row g-3">
        
        {{-- Left Column --}}
        <div class="col-lg-8">
            
            {{-- Applicant Details Card --}}
            <div class="card app-card mb-3">
                <div class="card-header">
                    <h5 class="card-title"><i class="fas fa-user-circle text-primary"></i> Applicant Details</h5>
                </div>
                <div class="card-body">
                    <div class="info-grid">
                        <div class="info-item">
                            <label>Full Name</label>
                            <p class="value">{{ $application['f_name'] ?? '' }} {{ $application['l_name'] ?? '' }}</p>
                        </div>
                        <div class="info-item">
                            <label>Passport Number</label>
                            <p class="value">{{ $application['passport_no'] ?? 'N/A' }}</p>
                        </div>
                        <div class="info-item">
                            <label>Nationality</label>
                            <p class="value">{{ $application['nationality'] ?? 'N/A' }}</p>
                        </div>
                        <div class="info-item">
                            <label>Date of Birth</label>
                            <p class="value">{{ $application['dob'] ?? 'N/A' }}</p>
                        </div>
                        <div class="info-item">
                            <label>Contact</label>
                            <p class="value">{{ $application['contact_no'] ?? 'N/A' }}</p>
                        </div>
                        <div class="info-item">
                            <label>Email</label>
                            <p class="value">{{ $application['email_id'] ?? 'N/A' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Documents Card --}}
            <div class="card app-card mb-3">
                <div class="card-header">
                    <h5 class="card-title"><i class="fas fa-folder-open text-warning"></i> Documents</h5>
                </div>
                <div class="card-body">
                    @php 
                        $storageUrl = rtrim(config('services.visa_api.base_url'), '/') . '/storage/app/public/'; 
                    @endphp

                    <div class="doc-gallery">
                        @if(!empty($application['passport_doc']))
                        <a href="{{ $storageUrl . $application['passport_doc'] }}" target="_blank" class="doc-item">
                            <div class="doc-label">Passport</div>
                            <img src="{{ $storageUrl . $application['passport_doc'] }}" alt="Passport" loading="lazy">
                        </a>
                        @endif

                        @if(!empty($application['photo_doc']))
                        <a href="{{ $storageUrl . $application['photo_doc'] }}" target="_blank" class="doc-item">
                            <div class="doc-label">Photo</div>
                            <img src="{{ $storageUrl . $application['photo_doc'] }}" alt="Photo" loading="lazy">
                        </a>
                        @endif

                        @if(!empty($application['bank_doc']))
                        <a href="{{ $storageUrl . $application['bank_doc'] }}" target="_blank" class="doc-item">
                            <div class="doc-label">Bank Statement</div>
                            <div class="pdf-icon">
                                <i class="fas fa-file-pdf"></i>
                                <span>View PDF</span>
                            </div>
                        </a>
                        @endif
                    </div>

                    @if(empty($application['passport_doc']) && empty($application['photo_doc']) && empty($application['bank_doc']))
                    <div class="text-center py-4 text-muted">
                        <i class="fas fa-file-alt fa-2x mb-2"></i>
                        <p class="mb-0">No documents available</p>
                    </div>
                    @endif
                </div>
            </div>

            {{-- Submitted By Card --}}
            @if(isset($application['user']))
            <div class="card app-card mb-3">
                <div class="card-header">
                    <h5 class="card-title"><i class="fas fa-user-tag text-info"></i> Submitted By</h5>
                </div>
                <div class="card-body">
                    <div class="submitter-info">
                        <div class="info-item">
                            <label>User Name</label>
                            <p class="value">{{ $application['user']['name'] ?? 'N/A' }}</p>
                        </div>
                        <div class="info-item">
                            <label>User Email</label>
                            <p class="value">{{ $application['user']['email'] ?? 'N/A' }}</p>
                        </div>
                    </div>
                </div>
            </div>
            @endif

        </div>
        
        {{-- Right Column --}}
        <div class="col-lg-4">
            
            {{-- Payment Status Card --}}
            <div class="card app-card mb-3">
                <div class="card-header {{ $application['payment_status'] == 'Paid' ? 'bg-success' : ($application['payment_status'] == 'Failed' ? 'bg-danger' : 'bg-warning') }} text-white">
                    <h5 class="card-title text-white">
                        @if($application['payment_status'] == 'Paid')
                            <i class="fas fa-check-circle"></i>
                        @elseif($application['payment_status'] == 'Failed')
                            <i class="fas fa-times-circle"></i>
                        @else
                            <i class="fas fa-hourglass-half"></i>
                        @endif
                        Payment
                        <span class="ms-auto badge bg-white text-{{ $application['payment_status'] == 'Paid' ? 'success' : ($application['payment_status'] == 'Failed' ? 'danger' : 'dark') }}">
                            {{ $application['payment_status'] }}
                        </span>
                    </h5>
                </div>
                <div class="card-body">
                    <div class="payment-row">
                        <span class="label">Amount</span>
                        <span class="value">{{ $application['amount'] }} BHD</span>
                    </div>

                    @if(isset($application['manual_payment']) && !empty($application['manual_payment']['receipt_img']))
                    <a href="{{ $storageUrl . $application['manual_payment']['receipt_img'] }}" target="_blank" class="btn btn-outline-primary btn-sm w-100 mt-2">
                        <i class="fas fa-file-invoice me-1"></i> View Receipt
                    </a>
                    @endif

                    <hr class="my-2">

                    @if($application['payment_status'] === 'Paid')
                        <div class="verify-note success">
                            <i class="fas fa-check-circle"></i>
                            <span>Verified by Accounts Dept.</span>
                        </div>
                    @elseif($application['payment_status'] === 'Failed')
                        <div class="verify-note danger">
                            <i class="fas fa-ban"></i>
                            <span>Rejected by Accounts Dept.</span>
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
            <div class="card app-card mb-3">
                <div class="card-header {{ $application['payment_status'] !== 'Paid' ? 'bg-secondary' : 'bg-dark' }} text-white">
                    <h5 class="card-title text-white">
                        <i class="fas fa-stamp"></i> Visa Decision
                        
                        @if($application['application_status'] == 'Approved')
                            <span class="ms-auto badge bg-success">Approved</span>
                        @elseif($application['application_status'] == 'Rejected' || $application['application_status'] == 'Failed')
                            <span class="ms-auto badge bg-danger">Rejected</span>
                        @elseif($application['application_status'] == 'Under Review')
                            <span class="ms-auto badge bg-info text-dark">Under Review</span>
                        @endif
                    </h5>
                </div>
                <div class="card-body">
                    
                    {{-- CASE 1: Payment Not Verified --}}
                    @if($application['payment_status'] !== 'Paid')
                        <div class="status-center text-muted">
                            <i class="fas fa-lock opacity-50"></i>
                            <h5>Actions Locked</h5>
                            <p>Waiting for payment verification</p>
                        </div>

                    {{-- CASE 2: Verified, Ready to Process (Status: In Progress) --}}
                    @elseif($application['application_status'] == 'In Progress')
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
                    @elseif($application['application_status'] == 'Under Review')
                        
                        <div class="alert alert-info py-2 px-3 mb-3 small d-flex justify-content-between align-items-center">
                            <div>
                                <strong><i class="fas fa-info-circle"></i> Status:</strong> Under Review
                            </div>
                            <div class="text-end">
                                <span class="d-block text-muted" style="font-size:9px;">GOV REF</span>
                                <strong>{{ $application['gov_application_no'] ?? 'N/A' }}</strong>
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
                        </div>

                    {{-- CASE 4: Final Decisions --}}
                    @elseif($application['application_status'] == 'Approved')
                        <div class="status-center text-success">
                            <i class="fas fa-check-circle"></i>
                            <h5>Visa Approved</h5>
                            <p class="small text-muted">Ref: {{ $application['gov_application_no'] ?? 'N/A' }}</p>
                            <a href="{{ $storageUrl . ($application['visa_document'] ?? '#') }}" target="_blank" class="btn btn-outline-success btn-sm mt-2">
                                <i class="fas fa-download me-1"></i> Download Visa
                            </a>
                        </div>

                    @elseif($application['application_status'] == 'Failed' || $application['application_status'] == 'Rejected')
                        <div class="status-center text-danger">
                            <i class="fas fa-times-circle"></i>
                            <h5>Visa Rejected</h5>
                            <button type="button" class="btn btn-outline-danger btn-sm mt-2" data-bs-toggle="modal" data-bs-target="#rejectionDetailsModal">
                                View Details
                            </button>
                        </div>
                    @endif

                </div>
            </div>

        </div>
    </div>
    
</div>

{{-- Processing Modal (New) --}}
<div class="modal fade" id="processingModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title text-white">Start Processing</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.visas.process') }}" method="POST">
                @csrf
                <input type="hidden" name="application_id" value="{{ $application['id'] }}">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Government Application No / Ref No <span class="text-danger">*</span></label>
                        <input type="text" name="gov_application_no" class="form-control" required placeholder="e.g. OMAN-VISA-2024-999" maxlength="50">
                        <div class="form-text">Enter the reference number obtained from the official government portal.</div>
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

{{-- Approve Modal --}}
<div class="modal fade" id="approveModal" tabindex="-1" aria-labelledby="approveModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title text-white" id="approveModalLabel">Approve Application</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.visas.approve') }}" method="POST" enctype="multipart/form-data" id="approveForm">
                @csrf
                <input type="hidden" name="application_id" value="{{ $application['id'] }}">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="visa_document" class="form-label fw-bold">
                            Upload Visa Document <span class="text-danger">*</span>
                        </label>
                        <input type="file" name="visa_document" id="visa_document" class="form-control @error('visa_document') is-invalid @enderror" accept=".pdf,.jpg,.jpeg,.png" required>
                        <small class="text-muted">PDF or Image, max 10MB</small>
                        @error('visa_document')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="desc_note_approve" class="form-label fw-bold">Note to Applicant</label>
                        <textarea name="desc_note" id="desc_note_approve" class="form-control @error('desc_note') is-invalid @enderror" rows="2" maxlength="1000" placeholder="Optional notes..."></textarea>
                        @error('desc_note')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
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
<div class="modal fade" id="rejectModal" tabindex="-1" aria-labelledby="rejectModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title text-white" id="rejectModalLabel">Reject Application</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.visas.reject') }}" method="POST" enctype="multipart/form-data" id="rejectForm">
                @csrf
                <input type="hidden" name="application_id" value="{{ $application['id'] }}">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="desc_note_reject" class="form-label fw-bold">
                            Rejection Reason <span class="text-danger">*</span>
                        </label>
                        <textarea name="desc_note" id="desc_note_reject" class="form-control @error('desc_note') is-invalid @enderror" rows="2" maxlength="1000" required placeholder="Explain why..."></textarea>
                        @error('desc_note')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="rejection_document" class="form-label fw-bold">
                            Supporting Document <span class="text-danger">*</span>
                        </label>
                        <input type="file" name="rejection_document" id="rejection_document" class="form-control @error('rejection_document') is-invalid @enderror" accept=".pdf,.jpg,.jpeg,.png" required>
                        <small class="text-muted">Rejection letter (max 10MB)</small>
                        @error('rejection_document')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="refund_note" class="form-label fw-bold">Refund Note</label>
                        <textarea name="refund_note" id="refund_note" class="form-control @error('refund_note') is-invalid @enderror" rows="2" maxlength="500" placeholder="Optional refund details..."></textarea>
                        @error('refund_note')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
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

@push('page-scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Bootstrap 5 compatibility check
        if (typeof bootstrap === 'undefined') {
            var buttons = document.querySelectorAll('[data-bs-toggle="modal"]');
            buttons.forEach(function(btn) {
                btn.setAttribute('data-toggle', 'modal');
                btn.setAttribute('data-target', btn.getAttribute('data-bs-target'));
            });
        }

        // File upload validation
        const fileInputs = document.querySelectorAll('input[type="file"]');
        fileInputs.forEach(function(input) {
            input.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    const maxSize = 10 * 1024 * 1024;
                    if (file.size > maxSize) {
                        alert('File size must not exceed 10MB');
                        e.target.value = '';
                        return;
                    }
                    
                    const allowedTypes = ['application/pdf', 'image/jpeg', 'image/jpg', 'image/png'];
                    if (!allowedTypes.includes(file.type)) {
                        alert('Only PDF, JPG, JPEG, and PNG files are allowed');
                        e.target.value = '';
                        return;
                    }
                }
            });
        });

        // Form submission confirmation
        const approveForm = document.getElementById('approveForm');
        if (approveForm) {
            approveForm.addEventListener('submit', function(e) {
                if (!confirm('Are you sure you want to approve this visa application?')) {
                    e.preventDefault();
                }
            });
        }

        const rejectForm = document.getElementById('rejectForm');
        if (rejectForm) {
            rejectForm.addEventListener('submit', function(e) {
                if (!confirm('Are you sure you want to reject this visa application? This action cannot be undone.')) {
                    e.preventDefault();
                }
            });
        }
    });
</script>
@endpush

@endsection