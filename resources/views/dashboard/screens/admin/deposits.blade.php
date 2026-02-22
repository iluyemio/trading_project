@extends('dashboard.layout.admin.dashboard.app')

@push('styles')
<meta name="csrf-token" content="{{ csrf_token() }}">
@endpush

@section('admin_dash')
    <div class="container-fluid">
        <div class="row">
            <!--begin::All Deposits-->
            <div class="col-12">
                <div class="card mb-4 shadow-sm">
                    <div class="card-header bg-light d-flex justify-content-between align-items-center">
                        <h3 class="card-title fw-bold mb-0">
                            <i class="fas fa-wallet text-success me-2"></i>All Deposits
                        </h3>
                        <span class="badge bg-primary">Total: {{ $deposits->count() }}</span>
                    </div>
                    <div class="card-body">
                        @if ($deposits->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Deposit ID</th>
                                            <th>User Name</th>
                                            <th>Email</th>
                                            <th>Amount</th>
                                            <th>Status</th>
                                            <th>Payment Method</th>
                                            <th>Transaction Reference</th>
                                            <th>Description</th>
                                            <th>Created At</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($deposits as $deposit)
                                            <tr class="align-middle">
                                                <td class="fw-bold text-primary">#{{ $deposit->id }}</td>
                                                <td>
                                                    <div>
                                                        <strong>{{ ($deposit->user->first_name ?? '') . ' ' . ($deposit->user->last_name ?? '') }}</strong>
                                                    </div>
                                                </td>
                                                <td>
                                                    <small class="text-muted">{{ $deposit->user->email ?? 'N/A' }}</small>
                                                </td>
                                                <td>
                                                    <span class="fw-bold text-success">${{ number_format($deposit->amount, 2) }}</span>
                                                </td>
                                                <td>
                                                    @php
                                                        $statusColors = [
                                                            'pending' => 'bg-warning',
                                                            'completed' => 'bg-success',
                                                            'cancelled' => 'bg-danger',
                                                            'failed' => 'bg-danger',
                                                            'approved' => 'bg-success',
                                                            'rejected' => 'bg-danger'
                                                        ];
                                                    @endphp
                                                    <span class="badge {{ $statusColors[$deposit->status] ?? 'bg-secondary' }}">
                                                        {{ ucfirst($deposit->status) }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <span class="badge bg-info">{{ $deposit->payment_method ?? 'N/A' }}</span>
                                                </td>
                                                <td>
                                                    <code class="text-muted">{{ $deposit->reference ?? 'N/A' }}</code>
                                                </td>
                                                <td>
                                                    <small>{{ $deposit->description ?? 'N/A' }}</small>
                                                </td>
                                                <td>
                                                    <small class="text-muted">{{ $deposit->created_at->format('M d, Y H:i') }}</small>
                                                </td>
                                             
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            
                            <!-- Pagination (if using paginate instead of get) -->
                            @if(method_exists($deposits, 'links'))
                                <div class="d-flex justify-content-center mt-3">
                                    <nav aria-label="Deposits pagination">
                                        {{ $deposits->links('pagination::bootstrap-4') }}
                                    </nav>
                                </div>
                            @endif
                        @else
                            <div class="alert alert-info text-center mb-0">
                                <i class="fas fa-info-circle me-2"></i>No Deposits Found
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            <!--end::All Deposits-->
        </div>
    </div>

    <!-- Custom styles -->
    <style>
        .pagination {
            margin-bottom: 0;
        }

        .pagination .page-link {
            border-radius: 0.375rem;
            margin: 0 2px;
            padding: 0.5rem 0.75rem;
        }

        .pagination .page-item:first-child .page-link,
        .pagination .page-item:last-child .page-link {
            border-radius: 0.375rem;
        }

        .table-responsive {
            border-radius: 0.375rem;
        }

        .card {
            border: 1px solid rgba(0,0,0,.125);
            border-radius: 0.375rem;
        }

        .card-header {
            border-bottom: 1px solid rgba(0,0,0,.125);
            border-radius: calc(0.375rem - 1px) calc(0.375rem - 1px) 0 0;
        }

        .badge {
            font-size: 0.75em;
        }

        .table th {
            background-color: #f8f9fa;
            border-top: none;
            font-weight: 600;
        }

        .table td {
            vertical-align: middle;
        }

        code {
            background-color: #f8f9fa;
            padding: 0.2rem 0.4rem;
            border-radius: 0.25rem;
            font-size: 0.875em;
        }
    </style>
@endsection
