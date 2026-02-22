@extends('dashboard.layout.admin.dashboard.app')

@push('styles')
<meta name="csrf-token" content="{{ csrf_token() }}">
@endpush

@section('admin_dash')
    <!-- Add meta tag dynamically via JavaScript -->
    <script>
        // Add meta tag dynamically if not present
        document.addEventListener('DOMContentLoaded', function() {
            if (!document.querySelector('meta[name="csrf-token"]')) {
                const meta = document.createElement('meta');
                meta.name = 'csrf-token';
                meta.content = '{{ csrf_token() }}';
                document.getElementsByTagName('head')[0].appendChild(meta);
            }
        });
    </script>

    <div class="container-fluid">
        <div class="row">
            <!--begin::All Trades-->
            <div class="col-12">
                <div class="card mb-4 shadow-sm">
                    <div class="card-header bg-light d-flex justify-content-between align-items-center">
                        <h3 class="card-title fw-bold mb-0">
                            <i class="fas fa-chart-line text-success me-2"></i>All Trades
                        </h3>
                        <span class="badge bg-primary">Total: {{ $trades->total() }}</span>
                    </div>
                    <div class="card-body">
                        @if ($trades->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Trade ID</th>
                                            <th>User</th>
                                            <th>Pair</th>
                                            <th>Type</th>
                                            <th>Amount</th>
                                            <th>Take Profit</th>
                                            <th>Stop Loss</th>
                                            <th>Leverage</th>
                                            <th>Profit</th>
                                            <th>Loss</th>
                                            <th>Status</th>
                                            <th>Entry Time</th>
                                            <th class="text-center">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($trades as $trade)
                                            <tr class="align-middle" id="trade-row-{{ $trade->id }}">
                                                <td class="fw-bold text-primary">{{ $trade->trade_id }}</td>
                                                <td>
                                                    <div>
                                                        <strong>{{ $trade->user->first_name }} {{ $trade->user->last_name }}</strong>
                                                        <br>
                                                        <small class="text-muted">{{ $trade->user->email }}</small>
                                                    </div>
                                                </td>
                                                <td><span class="badge bg-info">{{ $trade->trade_pair }}</span></td>
                                                <td>
                                                    <span class="badge {{ $trade->trade_type == 'Buy' ? 'bg-success' : 'bg-danger' }}">
                                                        {{ $trade->trade_type }}
                                                    </span>
                                                </td>
                                                <td>${{ number_format($trade->amount, 2) }}</td>
                                                <td>${{ number_format($trade->trade_profit, 2) }}</td>
                                                   <td>${{ number_format($trade->stop_loss, 2) }}</td>
                                                <td>{{ $trade->trade_leverage }}</td>
                                            
                                                <td id="profit-{{ $trade->id }}">
                                                    @if($trade->profit)
                                                        <span class="badge {{ $trade->profit >= 0 ? 'bg-success' : 'bg-danger' }}">
                                                            ${{ number_format($trade->profit, 2) }}
                                                        </span>
                                                    @else
                                                        <span class="text-muted">$0</span>
                                                    @endif
                                                </td>
                                                    <td>
    <span class="badge bg-danger">
        ${{ number_format($trade->profit_loss ?? 0, 2) }}
    </span>
</td>
                                                <td id="status-{{ $trade->id }}">
                                                    @php
                                                       $statusColors = [
        'pending' => 'bg-warning',
        'completed' => 'bg-success',
        'cancelled' => 'bg-danger',
        'expired' => 'bg-secondary',
        'closed' => 'bg-success'
    ];
                                                    @endphp
                                                   <span class="badge {{ $statusColors[$trade->status] ?? 'bg-secondary' }}">
    {{ ucfirst($trade->status) }}
</span>
                                                </td>
                                                <td>
                                                    {{ $trade->entry_time ? $trade->entry_time->format('M d, Y H:i') : 'N/A' }}
                                                </td>
                                                <td>
                                                    <div class="d-flex justify-content-center gap-2">
                                                        <button class="btn btn-primary btn-sm"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#profitModal"
                                                                onclick="openProfitModal({{ $trade->id }}, '{{ $trade->trade_id }}', {{ $trade->profit ?? 0 }}, '{{ $trade->status }}')"
                                                                title="Add/Update Profit">
                                                            <i class="fas fa-dollar-sign me-1"></i>Add Profit
                                                        </button>
                                                        {{-- <button class="btn btn-info btn-sm"
                                                                title="View Details">
                                                            <i class="fas fa-eye me-1"></i>View
                                                        </button> --}}
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <!-- Pagination -->
                            <div class="d-flex justify-content-center mt-3">
                                <nav aria-label="Trades pagination">
                                    {{ $trades->links('pagination::bootstrap-4') }}
                                </nav>
                            </div>
                        @else
                            <div class="alert alert-info text-center mb-0">
                                <i class="fas fa-info-circle me-2"></i>No Trades Found
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            <!--end::All Trades-->
        </div>
    </div>

    <!-- Profit Modal -->
    <div class="modal fade" id="profitModal" tabindex="-1" aria-labelledby="profitModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="profitModalLabel">
                        <i class="fas fa-dollar-sign me-2"></i>Update Trade Profit
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="profitForm">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Trade ID</label>
                            <input type="text" class="form-control" id="modalTradeId" readonly>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="profit" class="form-label fw-bold">Profit Amount ($)</label>
                                    <input type="number"
                                           step="0.01"
                                           class="form-control"
                                           id="profit"
                                           name="profit"
                                           placeholder="Enter profit amount"
                                           required>
                                    <div class="invalid-feedback" id="profitError"></div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="status" class="form-label fw-bold">Trade Status</label>
                                    <select class="form-select" id="status" name="status" required>
                                        <option value="">Select Status</option>
                                        <option value="pending">Pending</option>
                                        <!--<option value="completed">Completed</option>-->
                                         <option value="closed">closed</option>
                                        <option value="cancelled">Cancelled</option>
                                        <option value="expired">Expired</option>
                                    </select>
                                    <div class="invalid-feedback" id="statusError"></div>
                                </div>
                            </div>
                        </div>
                        <div class="alert alert-info mb-0">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>Note:</strong> Use negative values for losses and positive values for profits.
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="fas fa-times me-1"></i>Cancel
                        </button>
                        <button type="submit" class="btn btn-primary" id="updateProfitBtn">
                            <span id="buttonText">
                                <i class="fas fa-save me-1"></i>Update Profit
                            </span>
                            <span id="buttonSpinner" class="d-none">
                                <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                                Updating...
                            </span>
                        </button>
                    </div>
                </form>
            </div>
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

    .btn-sm {
        padding: 0.25rem 0.5rem;
        font-size: 0.875rem;
        line-height: 1.5;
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

    .modal-content {
        border-radius: 0.5rem;
        border: none;
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
    }

    .modal-header {
        border-bottom: 1px solid rgba(255,255,255,0.2);
        border-radius: 0.5rem 0.5rem 0 0;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #0d6efd;
        box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
    }

    .badge {
        font-size: 0.75em;
    }

    .btn-group .btn {
        border-radius: 0.375rem !important;
        margin: 0 1px;
    }

    .profit-positive {
        color: #198754 !important;
        font-weight: bold;
    }

    .profit-negative {
        color: #dc3545 !important;
        font-weight: bold;
    }

    .loading-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 9999;
    }

    .loading-spinner {
        background: white;
        padding: 2rem;
        border-radius: 0.5rem;
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        text-align: center;
    }
    </style>

    <!-- Include jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
    let currentTradeId = null;

    function openProfitModal(tradeId, tradeIdText, currentProfit, currentStatus) {
        console.log('Opening modal for trade:', tradeId, tradeIdText, currentProfit, currentStatus);
        currentTradeId = tradeId;

        // Set form values
        document.getElementById('modalTradeId').value = tradeIdText;
        document.getElementById('profit').value = currentProfit || '';
        document.getElementById('status').value = currentStatus || '';

        // Clear any previous validation errors
        clearValidationErrors();

        console.log('Modal form values set:', {
            tradeId: currentTradeId,
            profit: document.getElementById('profit').value,
            status: document.getElementById('status').value
        });
    }

    function clearValidationErrors() {
        const inputs = ['profit', 'status'];
        inputs.forEach(input => {
            const element = document.getElementById(input);
            const errorElement = document.getElementById(input + 'Error');
            element.classList.remove('is-invalid');
            if (errorElement) {
                errorElement.textContent = '';
            }
        });
    }

    function showValidationErrors(errors) {
        clearValidationErrors();
        Object.keys(errors).forEach(field => {
            const element = document.getElementById(field);
            const errorElement = document.getElementById(field + 'Error');
            if (element && errorElement) {
                element.classList.add('is-invalid');
                errorElement.textContent = errors[field][0];
            }
        });
    }

    function showButtonLoading(show) {
        const buttonText = document.getElementById('buttonText');
        const buttonSpinner = document.getElementById('buttonSpinner');
        const updateBtn = document.getElementById('updateProfitBtn');

        if (show) {
            buttonText.classList.add('d-none');
            buttonSpinner.classList.remove('d-none');
            updateBtn.disabled = true;
        } else {
            buttonText.classList.remove('d-none');
            buttonSpinner.classList.add('d-none');
            updateBtn.disabled = false;
        }
    }

    function showToast(message, type = 'success') {
        const toastHtml = `
            <div class="toast align-items-center text-white bg-${type === 'success' ? 'success' : 'danger'} border-0" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="d-flex">
                    <div class="toast-body">
                        <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'} me-2"></i>
                        ${message}
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            </div>
        `;

        let toastContainer = document.getElementById('toastContainer');
        if (!toastContainer) {
            toastContainer = document.createElement('div');
            toastContainer.id = 'toastContainer';
            toastContainer.className = 'toast-container position-fixed top-0 end-0 p-3';
            toastContainer.style.zIndex = '1055';
            document.body.appendChild(toastContainer);
        }

        toastContainer.insertAdjacentHTML('beforeend', toastHtml);
        const toastElement = toastContainer.lastElementChild;
        const toast = new bootstrap.Toast(toastElement);
        toast.show();

        toastElement.addEventListener('hidden.bs.toast', () => {
            toastElement.remove();
        });
    }

    function updateTradeRow(trade) {
        const profitCell = document.getElementById(`profit-${trade.id}`);
        if (profitCell) {
            const profitValue = parseFloat(trade.profit);
            const badgeClass = profitValue >= 0 ? 'bg-success' : 'bg-danger';
            profitCell.innerHTML = `<span class="badge ${badgeClass}">$${parseFloat(trade.profit).toFixed(2)}</span>`;
        }

        const statusCell = document.getElementById(`status-${trade.id}`);
        if (statusCell) {
            const statusColors = {
                'pending': 'bg-warning',
                'completed': 'bg-success',
                'cancelled': 'bg-danger',
                'expired': 'bg-secondary',
                'closed': 'bg-success'
            };
            const badgeClass = statusColors[trade.status] || 'bg-secondary';
            statusCell.innerHTML = `<span class="badge ${badgeClass}">${trade.status.charAt(0).toUpperCase() + trade.status.slice(1)}</span>`;
        }
    }

    // jQuery AJAX Form submission handler with CSRF fix
    $(document).ready(function() {
        // Get CSRF token directly from Laravel
        function getCSRFToken() {
            return '{{ csrf_token() }}';
        }

        // Debug: Check CSRF token availability
        const csrfToken = getCSRFToken();
        console.log('CSRF Token found:', !!csrfToken);
        console.log('CSRF Token value:', csrfToken);

        $('#profitForm').on('submit', function(e) {
            e.preventDefault();

            console.log('Form submitted, currentTradeId:', currentTradeId);

            if (!currentTradeId) {
                showToast('No trade selected', 'error');
                return;
            }

            // Get form values manually to ensure they're captured
            const profitValue = $('#profit').val();
            const statusValue = $('#status').val();
            const token = getCSRFToken();

            console.log('Form values:', {
                profit: profitValue,
                status: statusValue,
                token: token ? 'present' : 'missing'
            });

            // Validate required fields
            if (!profitValue || profitValue === '') {
                showToast('Please enter a profit amount', 'error');
                $('#profit').addClass('is-invalid');
                $('#profitError').text('The profit field is required.');
                return;
            }

            if (!statusValue || statusValue === '') {
                showToast('Please select a status', 'error');
                $('#status').addClass('is-invalid');
                $('#statusError').text('The status field is required.');
                return;
            }

            // Create FormData and manually add values
            const formData = new FormData();
            formData.append('profit', profitValue);
            formData.append('status', statusValue);
            formData.append('_token', token);
            formData.append('_method', 'PATCH');

            console.log('Form data entries:');
            for (let [key, value] of formData.entries()) {
                console.log(key, value);
            }

            showButtonLoading(true);
            clearValidationErrors();

            $.ajax({
                url: `{{ url('/admin/trades') }}/${currentTradeId}/profit`,
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                headers: {
                    'X-CSRF-TOKEN': token,
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                success: function(data) {
                    console.log('Response data:', data);
                    showButtonLoading(false);

                    if (data.success) {
                        showToast(data.message, 'success');
                        updateTradeRow(data.trade);

                        $('#profitModal').modal('hide');
                        $('#profitForm')[0].reset();
                        currentTradeId = null;
                    } else {
                        if (data.errors) {
                            showValidationErrors(data.errors);
                        }
                        showToast(data.message || 'An error occurred', 'error');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX error:', xhr.responseText);
                    console.error('Status:', xhr.status);
                    showButtonLoading(false);

                    if (xhr.status === 422) {
                        const response = JSON.parse(xhr.responseText);
                        if (response.errors) {
                            showValidationErrors(response.errors);
                        }
                        showToast(response.message || 'Validation failed', 'error');
                    } else if (xhr.status === 419) {
                        showToast('CSRF token mismatch. Please refresh the page.', 'error');
                    } else {
                        showToast('Network error occurred', 'error');
                    }
                }
            });
        });

        $('#profitModal').on('hidden.bs.modal', function() {
            $('#profitForm')[0].reset();
            clearValidationErrors();
            currentTradeId = null;
        });
    });
    </script>
@endsection
