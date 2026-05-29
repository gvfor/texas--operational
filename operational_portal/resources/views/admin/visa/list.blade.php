@extends('layouts.admin')

@section('title', $pageTitle)

@section('content')
<div class="container-fluid">
    
    <div class="row mb-4">
        <div class="col-12 d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h4 class="fw-bold mb-0">
                <i class="fas fa-layer-group text-{{ $statusColor }} me-2"></i> {{ $pageTitle }}
            </h4>
            <span class="badge bg-{{ $statusColor }} text-{{ $statusColor == 'warning' ? 'dark' : 'white' }} fs-6">
                {{ count($visaApplications) }} Total
            </span>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-12">
            <div class="card shadow-sm border-top-{{ $statusColor }}">
                
                {{-- Alerts handled globally by SweetAlert2 --}}

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped mb-0 text-nowrap datatable">
                            <thead class="table-light sticky-top">
                                <tr>
                                    <th class="border-0">App ID</th>
                                    <th class="border-0">Applicant</th>
                                    <th class="border-0">Visa Type</th>
                                    <th class="border-0">Passport</th>
                                    <th class="border-0">Payment</th>
                                    <th class="border-0">Status</th>
                                    <th class="border-0">Date</th>
                                    <th class="border-0 text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($visaApplications as $app)
                                    <tr>
                                        <td class="align-middle" data-order="{{ $app['application_id'] }}"><strong>#{{ $app['application_id'] }}</strong></td>
                                        <td class="align-middle">
                                            <div class="d-flex flex-column">
                                                <span class="fw-bold">{{ $app['f_name'] }} {{ $app['l_name'] }}</span>
                                                <small class="text-muted">{{ $app['nationality'] }}</small>
                                            </div>
                                        </td>
                                        <td class="align-middle">{{ $app['visa_pack'] ?? 'N/A' }}</td>
                                        <td class="align-middle"><code class="text-dark">{{ $app['passport_no'] }}</code></td>
                                        <td class="align-middle">
                                            <span class="badge badge-{{ $app['payment_status'] === 'Paid' ? 'success' : ($app['payment_status'] === 'Pending' ? 'warning' : 'danger') }}">
                                                {{ $app['payment_status'] }}
                                            </span>
                                        </td>
                                        <td class="align-middle">
                                            <span class="badge badge-{{ 
                                                $app['application_status'] === 'Approved' ? 'success' :
                                                ($app['application_status'] === 'Pending' ? 'warning' : 'danger')
                                            }}">
                                                {{ $app['application_status'] }}
                                            </span>
                                        </td>
                                        <td class="align-middle">
                                            <small>{{ \Carbon\Carbon::parse($app['created_at'])->format('d M, Y') }}</small>
                                        </td>
                                        <td class="align-middle text-center">
                                            <a href="{{ route('admin.visas.show', $app['id']) }}" class="btn btn-primary btn-sm shadow-sm">
                                                Manage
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
    </div>
    
    <div style="height: 50px;"></div>
</div>

<style>
    .border-top-warning { border-top: 3px solid #ffc107 !important; }
    .border-top-success { border-top: 3px solid #198754 !important; }
    .border-top-danger { border-top: 3px solid #dc3545 !important; }
    
    /* Improved Scrolling */
    .table-responsive { max-height: calc(100vh - 250px); overflow-y: auto; -webkit-overflow-scrolling: touch; }
    .sticky-top { position: sticky; top: 0; z-index: 10; background-color: #f8f9fa !important; }
</style>
@endsection