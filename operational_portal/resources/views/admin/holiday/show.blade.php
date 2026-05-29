@extends('layouts.admin')

@section('title', 'Holiday Package Details')

@push('page-styles')
<style>
    /* Reuse specific styles */
    .app-card { border: none; border-radius: 8px; box-shadow: 0 1px 8px rgba(0,0,0,0.06); height: fit-content !important; margin-bottom: 16px; }
    .app-card .card-header { background: linear-gradient(135deg, #f8f9fa 0%, #fff 100%); border-bottom: 1px solid #eee; padding: 10px 14px; }
    .status-badge { display: inline-flex; align-items: center; gap: 6px; padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; }
    .status-badge.confirmed { background: #d4edda; color: #155724; }
    .status-badge.success { background: #d4edda; color: #155724; }
    .status-badge.approved { background: #d4edda; color: #155724; }
    .status-badge.pending { background: #fff3cd; color: #856404; }
    .status-badge.cancelled { background: #f8d7da; color: #721c24; }
    .status-badge.rejected { background: #f8d7da; color: #721c24; }
    
    .action-btn { width: 100%; padding: 10px 16px; font-size: 13px; font-weight: 600; border-radius: 6px; border: none; display: flex; align-items: center; justify-content: center; gap: 8px; cursor: pointer; transition: all 0.15s; }
    .action-btn.confirm { background: linear-gradient(135deg, #28a745 0%, #20c997 100%); color: white; }
    .action-btn.cancel { background: linear-gradient(135deg, #dc3545 0%, #e83e8c 100%); color: white; }
    .action-btn.complete { background: linear-gradient(135deg, #007bff 0%, #0056b3 100%); color: white; }
    
    .info-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 8px; }
    .info-item { padding: 8px 10px; background: #f8f9fc; border-radius: 6px; border-left: 3px solid #886CC0; }
    .info-item label { font-size: 10px; color: #6c757d; text-transform: uppercase; display: block; }
    .info-item .value { font-size: 13px; font-weight: 600; color: #2d3436; margin: 0; }
</style>
@endpush

@section('content')
<div class="container-fluid">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }} <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }} <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="mb-0">
                <span class="text-muted">Holiday Booking</span> 
                <span class="text-primary">#{{ $package['booking_id'] ?? $package['id'] }}</span>
            </h4>
            @php
                $paymentStatus = strtolower($package['payment_status'] ?? 'pending');
                $processingStatus = strtolower($package['processing_status'] ?? 'pending');
                $paymentClass = in_array($paymentStatus, ['confirmed', 'paid', 'success', 'verified', 'collected']) ? 'success' : 'pending';
                $processingClass = match($processingStatus) {
                    'confirmed', 'completed', 'approved', 'success' => 'success',
                    'cancelled', 'rejected' => 'cancelled',
                    default => 'pending'
                };
            @endphp
            <div class="d-flex align-items-center gap-2 mt-2">
                <span class="status-badge {{ $paymentClass }}">
                    <i class="fas fa-credit-card" style="font-size: 10px;"></i> Payment: {{ ucfirst($paymentStatus) }}
                </span>
                <span class="status-badge {{ $processingClass }}">
                    <i class="fas fa-tasks" style="font-size: 10px;"></i> Processing: {{ ucfirst($processingStatus) }}
                </span>
                <span class="badge bg-light text-dark border">
                    <i class="fas fa-user"></i> {{ ucfirst($package['client_type'] ?? 'Customer') }}
                </span>
                @if(!empty($package['holiday_app_id']))
                <span class="status-badge bg-info text-white">
                    <i class="fas fa-id-card"></i> ID: {{ $package['holiday_app_id'] }}
                </span>
                @endif
            </div>
        </div>
        <a href="{{ route('admin.holidays.index') }}" class="btn btn-light btn-sm border">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>

    <div class="row g-3">
        <div class="col-lg-8">
            
            {{-- Passenger Details --}}
            <div class="card app-card">
                <div class="card-header">
                    <h5 class="card-title text-primary"><i class="fas fa-user-circle"></i> Passenger Details</h5>
                </div>
                <div class="card-body">
                    <div class="info-grid">
                        <div class="info-item">
                            <label>Full Name</label>
                            <p class="value">{{ $package['prefix'] ?? '' }} {{ $package['passenger_name'] ?? 'N/A' }}</p>
                        </div>
                        <div class="info-item">
                            <label>Agent (If Applicable)</label>
                            <p class="value">{{ $package['agent'] ?? '-' }}</p>
                        </div>
                        <div class="info-item">
                            <label>Destination Country</label>
                            <p class="value"><i class="fas fa-globe-americas text-muted"></i> {{ $package['country'] ?? 'N/A' }}</p>
                        </div>
                        @if(!empty($package['holiday_app_id']))
                        <div class="info-item">
                            <label>Holiday App ID</label>
                            <p class="value text-primary font-w600">{{ $package['holiday_app_id'] }}</p>
                        </div>
                        @endif
                        <div class="info-item">
                            <label>Duration</label>
                            <p class="value">{{ $package['days'] ?? 0 }} Days</p>
                        </div>
                        <div class="info-item">
                            <label>Created At</label>
                            <p class="value">{{ isset($package['created_at']) ? \Carbon\Carbon::parse($package['created_at'])->format('d M Y, h:i A') : '-' }}</p>
                        </div>
                        @if(!empty($package['govt_fees']))
                            @foreach($package['govt_fees'] as $index => $fee)
                                <div class="info-item" style="border-left-color: #007bff;">
                                    <label>Govt Fee #{{ $index + 1 }}</label>
                                    <p class="value">{{ number_format((float)$fee['amount'], 3) }} BHD</p>
                                </div>
                                <div class="info-item" style="border-left-color: #007bff;">
                                    <label>Govt Txn #{{ $index + 1 }}</label>
                                    <p class="value">{{ $fee['transaction_no'] ?? 'N/A' }}</p>
                                </div>
                                @if(!empty($fee['govt_fee_description']))
                                    <div class="info-item" style="border-left-color: #007bff; grid-column: span 2;">
                                        <label>Description #{{ $index + 1 }}</label>
                                        <p class="value">{{ $fee['govt_fee_description'] }}</p>
                                    </div>
                                @endif
                            @endforeach
                        @endif
                    </div>
                </div>
            </div>


            
            {{-- Linked Head User --}}
            @if(isset($package['head']))
            <div class="card app-card">
                <div class="card-header">
                    <h5 class="card-title text-dark"><i class="fas fa-link"></i> Linked Account (Head)</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3">
                        <div class="avatar-circle bg-light text-primary fw-bold d-flex align-items-center justify-content-center" style="width:40px; height:40px; border-radius:50%;">
                            {{ strtoupper(substr($package['head']['name'] ?? 'U', 0, 1)) }}
                        </div>
                        <div>
                            <h6 class="mb-0">{{ $package['head']['name'] ?? 'N/A' }}</h6>
                            <small class="text-muted">{{ $package['head']['email'] ?? '' }} &bull; {{ $package['head']['mobile_no'] ?? '' }}</small>
                            <div class="mt-1">
                                <span class="badge bg-light text-dark border">{{ $package['head']['user_id'] ?? '' }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            {{-- Documents Card --}}
            <div class="card app-card mt-3">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title text-success"><i class="fas fa-file-invoice"></i> Service Documents</h5>
                    @if(in_array($processingStatus, ['under review', 'completed']))
                    <button type="button" class="btn btn-primary btn-xs" data-bs-toggle="modal" data-bs-target="#uploadDocsModal">
                        <i class="fas fa-upload"></i> Upload
                    </button>
                    @endif
                </div>
                <div class="card-body">
                    @php
                        $hasGovtProofs = !empty($package['govt_fees']) && collect($package['govt_fees'])->contains(function($f) { return !empty($f['payment_proof']); });
                        $hasDocs = !empty($package['documents']) && count($package['documents']) > 0;
                    @endphp
                    @if($hasDocs || $hasGovtProofs)
                        <div class="table-responsive">
                            <table class="table table-sm table-hover mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th style="font-size: 11px;">Service</th>
                                        <th style="font-size: 11px;">File</th>
                                        <th style="font-size: 11px;" class="text-end">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if($hasDocs)
                                        @foreach($package['documents'] as $doc)
                                            <tr>
                                                <td class="align-middle"><strong>{{ $doc['service_name'] }}</strong></td>
                                                <td class="align-middle small">{{ basename($doc['document_path']) }}</td>
                                                <td class="text-end">
                                                    <a href="{{ $doc['document_url'] }}" target="_blank" class="btn btn-info btn-xs">
                                                        <i class="fas fa-eye"></i> View
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    @endif
                                    @if(!empty($package['govt_fees']))
                                        @foreach($package['govt_fees'] as $index => $fee)
                                            @if(!empty($fee['payment_proof']))
                                                <tr>
                                                    <td class="align-middle"><strong class="text-info"><i class="fas fa-file-invoice text-info me-1"></i> Govt Proof #{{ $index + 1 }}</strong></td>
                                                    <td class="align-middle small">{{ basename($fee['payment_proof']) }}</td>
                                                    <td class="text-end">
                                                        <a href="{{ rtrim(str_replace('/api', '', env('SALES_PORTAL_URL')), '/') . '/storage/app/public/' . $fee['payment_proof'] }}" target="_blank" class="btn btn-info btn-xs">
                                                            <i class="fas fa-eye"></i> View
                                                        </a>
                                                    </td>
                                                </tr>
                                            @endif
                                        @endforeach
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4 text-muted">
                            <i class="fas fa-file-alt fa-3x mb-3 opacity-25"></i>
                            <p class="mb-0">No documents uploaded yet.</p>
                            @if(in_array($processingStatus, ['under review', 'completed']))
                                <button type="button" class="btn btn-link btn-sm text-primary p-0" data-bs-toggle="modal" data-bs-target="#uploadDocsModal">
                                    Click here to upload
                                </button>
                            @endif
                        </div>
                    @endif
                </div>
            </div>

        </div>

        <div class="col-lg-4">
             {{-- Creator Card --}}
             @if(isset($package['creator']))
             <div class="card app-card">
                 <div class="card-header">
                     <h5 class="card-title text-info"><i class="fas fa-user-edit"></i> Created By</h5>
                 </div>
                 <div class="card-body">
                     <div class="d-flex align-items-center gap-3">
                         @if(!empty($package['creator']['avatar']))
                             {{-- Assuming avatar path logic --}}
                             <img src="{{ rtrim(config('services.visa_api.base_url'), '/') . '/storage/app/public/avatars/' . $package['creator']['avatar'] }}" 
                                  class="rounded-circle" width="40" height="40" alt="Avatar"
                                  onerror="this.src='{{ asset('admin/images/user.jpg') }}'">
                         @else
                             <div class="rounded-circle bg-info text-white d-flex align-items-center justify-content-center" style="width:40px; height:40px;">
                                 {{ strtoupper(substr($package['creator']['name'] ?? 'S', 0, 1)) }}
                             </div>
                         @endif
                         <div>
                             <h6 class="mb-0 font-w600">{{ $package['creator']['name'] ?? 'N/A' }}</h6>
                             <small class="text-muted d-block" style="font-size:11px;">{{ $package['creator']['email'] ?? '' }}</small>
                             <span class="badge badge-xs badge-primary mt-1">{{ $package['creator']['user_type'] ?? 'Staff' }}</span>
                         </div>
                     </div>
                 </div>
             </div>
             @endif

            {{-- Actions Card --}}
            @if(in_array($paymentStatus, ['confirmed', 'paid', 'success', 'verified', 'collected']))
                @if(in_array($processingStatus, ['completed', 'cancelled']))
                {{-- Show final status when processing is done --}}
                <div class="card app-card {{ $processingStatus === 'completed' ? 'border-success' : 'border-danger' }}">
                    <div class="card-header {{ $processingStatus === 'completed' ? 'bg-success' : 'bg-danger' }} text-white">
                        <h5 class="card-title text-white">
                            <i class="fas {{ $processingStatus === 'completed' ? 'fa-check-circle' : 'fa-times-circle' }}"></i> 
                            {{ ucfirst($processingStatus) }}
                        </h5>
                    </div>
                    <div class="card-body">
                        <p class="mb-0">
                            @if($processingStatus === 'completed')
                                <i class="fas fa-flag-checkered text-success me-2"></i>
                                This holiday package has been successfully completed.
                            @else
                                <i class="fas fa-ban text-danger me-2"></i>
                                This holiday package has been cancelled.
                            @endif
                        </p>
                    </div>
                </div>
                @else
                {{-- Show action buttons when still pending --}}
                <div class="card app-card">
                    <div class="card-header bg-dark text-white">
                        <h5 class="card-title text-white"><i class="fas fa-cog"></i> Actions</h5>
                    </div>
                    <div class="card-body">
                        @if($processingStatus === 'pending')
                            <div class="text-center py-2">
                                <i class="fas fa-umbrella-beach fa-2x text-primary mb-3 opacity-50"></i>
                                <h6 class="fw-bold">Ready for Processing</h6>
                                <p class="small text-muted mb-3">Payment verified. Click below to enter the Holiday App ID and start processing.</p>
                                <button type="button" class="action-btn complete" data-bs-toggle="modal" data-bs-target="#processingModal">
                                    <i class="fas fa-sync-alt"></i> Start Processing
                                </button>
                            </div>
                        @elseif($processingStatus === 'under review')
                            <div class="alert alert-info py-2 px-3 mb-3 small d-flex justify-content-between align-items-center">
                                <div><strong>Status:</strong> Under Review</div>
                                <div class="text-end">
                                    <span class="d-block text-muted" style="font-size:9px;">APP ID</span>
                                    <strong>
                                        {{ $package['holiday_app_id'] ?? 'N/A' }}
                                        <button type="button" class="btn btn-link btn-sm p-0 ms-1 text-primary" data-bs-toggle="modal" data-bs-target="#editAppIdModal" title="Edit App ID">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                    </strong>
                                </div>
                            </div>
                            
                            <p class="small text-muted mb-3">Update the final processing status of this holiday package.</p>
                            
                            <form action="{{ route('admin.holidays.status.update', $package['id']) }}" method="POST">
                                @csrf
                                <div class="d-grid gap-2">
                                    <button type="submit" name="processing_status" value="completed" class="action-btn complete">
                                        <i class="fas fa-check-double"></i> Mark Completed
                                    </button>
                                    <button type="submit" name="processing_status" value="cancelled" class="action-btn cancel">
                                        <i class="fas fa-times"></i> Mark Cancelled
                                    </button>
                                    <button type="button" class="btn btn-outline-primary btn-sm mt-1" data-bs-toggle="modal" data-bs-target="#manageGovtPaymentsModal">
                                        <i class="fas fa-money-check-alt"></i> Manage Govt Payments
                                    </button>
                                </div>
                            </form>
                        @endif
                    </div>
                </div>
                @endif
            @else
            <div class="card app-card border-warning">
                <div class="card-header bg-warning text-dark">
                    <h5 class="card-title text-dark"><i class="fas fa-exclamation-triangle"></i> Payment Pending</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted mb-0">
                        <i class="fas fa-lock me-2"></i>
                        Actions are locked until payment is confirmed by the Accounts Portal.
                    </p>
                </div>
            </div>
            @endif

            {{-- New Card for Upload Documents Button --}}
            @if(in_array($processingStatus, ['under review', 'completed']))
            <div class="card app-card mt-3">
                <div class="card-body p-2">
                    <button type="button" class="action-btn complete w-100" data-bs-toggle="modal" data-bs-target="#uploadDocsModal" style="background: linear-gradient(135deg, #6c5ce7 0%, #a29bfe 100%);">
                        <i class="fas fa-cloud-upload-alt"></i> Upload Documents
                    </button>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('page-scripts')
{{-- Processing Modal --}}
<div class="modal fade" id="processingModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title text-white">Start Processing</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.holidays.process', $package['id']) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Holiday Application ID <span class="text-danger">*</span></label>
                        <input type="text" name="holiday_app_id" class="form-control" required placeholder="e.g. HP-12345" maxlength="50">
                        <div class="form-text">Enter the internal or supplier reference number for this booking.</div>
                    </div>
                    
                    <div id="govt-payments-container">
                        {{-- First Payment --}}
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
                                    <input type="text" name="govt_fees[0][govt_fee_description]" class="form-control" placeholder="e.g. Booking Fee, Agent Commission...">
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

{{-- Manage Govt Payments Modal --}}
<div class="modal fade" id="manageGovtPaymentsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title text-white">Manage Government Payments</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.holidays.process', $package['id']) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    {{-- Pre-filled Holiday App ID --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">Holiday Application ID <span class="text-danger">*</span></label>
                        <input type="text" name="holiday_app_id" class="form-control" required value="{{ $package['holiday_app_id'] ?? '' }}" maxlength="50">
                        <div class="form-text">Reference number obtained from supplier.</div>
                    </div>
                    
                    <div id="manage-govt-payments-container">
                        @if(!empty($package['govt_fees']))
                            @foreach($package['govt_fees'] as $index => $fee)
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
                                            <input type="text" name="govt_fees[{{ $index }}][govt_fee_description]" class="form-control" placeholder="e.g. Booking Fee, Agent Commission..." value="{{ $fee['govt_fee_description'] ?? '' }}">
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
                                        <input type="number" step="0.001" name="govt_fees[0][amount]" class="form-control" placeholder="e.g. 15.000" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold">Transaction No <span class="text-danger">*</span></label>
                                        <input type="text" name="govt_fees[0][transaction_no]" class="form-control" placeholder="Optional transaction ref" required>
                                    </div>
                                    <div class="col-12 mb-3">
                                        <label class="form-label fw-bold">Description / Note</label>
                                        <input type="text" name="govt_fees[0][govt_fee_description]" class="form-control" placeholder="e.g. Booking Fee, Agent Commission..." value="">
                                    </div>
                                    <div class="col-12 mb-3">
                                        <label class="form-label fw-bold">Payment Proof (Govt Fee)</label>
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
 
 {{-- Upload Documents Modal --}}
 <div class="modal fade" id="uploadDocsModal" tabindex="-1" aria-hidden="true">
     <div class="modal-dialog modal-lg modal-dialog-centered">
         <div class="modal-content">
             <div class="modal-header bg-success text-white">
                 <h5 class="modal-title text-white">Upload Service Documents</h5>
                 <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
             </div>
             <form action="{{ route('admin.holidays.upload-documents', $package['id']) }}" method="POST" enctype="multipart/form-data">
                 @csrf
                 <div class="modal-body">
                     <div id="doc-rows">
                         <div class="row g-2 mb-3 doc-row">
                             <div class="col-md-5">
                                 <label class="form-label small fw-bold">Service Name <span class="text-danger">*</span></label>
                                 <input type="text" name="docs[0][service_name]" class="form-control form-control-sm" required placeholder="e.g. Flight, Visa, Hotel">
                             </div>
                             <div class="col-md-6">
                                 <label class="form-label small fw-bold">File <span class="text-danger">*</span></label>
                                 <input type="file" name="docs[0][file]" class="form-control form-control-sm" required>
                             </div>
                             <div class="col-md-1 d-flex align-items-end">
                                 <button type="button" class="btn btn-danger btn-sm w-100 remove-row" disabled>
                                     <i class="fas fa-trash-alt"></i>
                                 </button>
                             </div>
                         </div>
                     </div>
                     
                     <div class="text-end mt-2">
                         <button type="button" class="btn btn-outline-primary btn-sm" id="add-row">
                             <i class="fas fa-plus"></i> Add Another Row
                         </button>
                     </div>
 
                     <div class="alert alert-light border small mt-3 mb-0">
                         <i class="fas fa-info-circle text-info me-1"></i> 
                         Allowed files: PDF, Images (JPG, PNG). Max 10MB per file.
                     </div>
                 </div>
                 <div class="modal-footer">
                     <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                     <button type="submit" class="btn btn-success">
                         <i class="fas fa-cloud-upload-alt"></i> Final Upload
                     </button>
                 </div>
             </form>
         </div>
     </div>
 </div>
 @endpush
 
 @push('page-scripts')
 <script>
     $(document).ready(function() {
         let rowIdx = 1;
 
         $('#add-row').click(function() {
             const row = `
                 <div class="row g-2 mb-3 doc-row">
                     <div class="col-md-5">
                         <input type="text" name="docs[${rowIdx}][service_name]" class="form-control form-control-sm" required placeholder="e.g. Flight, Visa, Hotel">
                     </div>
                     <div class="col-md-6">
                         <input type="file" name="docs[${rowIdx}][file]" class="form-control form-control-sm" required>
                     </div>
                     <div class="col-md-1">
                         <button type="button" class="btn btn-danger btn-sm w-100 remove-row">
                             <i class="fas fa-trash-alt"></i>
                         </button>
                     </div>
                 </div>
             `;
             $('#doc-rows').append(row);
             rowIdx++;
         });
 
         $(document).on('click', '.remove-row', function() {
            $(this).closest('.doc-row').remove();
        });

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
                            <input type="text" name="govt_fees[${index}][govt_fee_description]" class="form-control" placeholder="e.g. Booking Fee, Agent Commission...">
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
                            <input type="text" name="govt_fees[${index}][govt_fee_description]" class="form-control" placeholder="e.g. Booking Fee, Agent Commission...">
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

{{-- Edit App ID Modal --}}
<div class="modal fade" id="editAppIdModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title text-white">Edit Holiday App ID</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.holidays.update-app-id', $package['id']) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Holiday Application ID <span class="text-danger">*</span></label>
                        <input type="text" name="holiday_app_id" class="form-control" required value="{{ $package['holiday_app_id'] ?? '' }}" maxlength="50">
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
@endpush
