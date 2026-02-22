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
            <!-- Wallet Update Form -->
            <div class="col-lg-8 col-md-10 mx-auto">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h3 class="card-title mb-0">
                            <i class="fas fa-wallet me-2"></i>Update User Wallet
                        </h3>
                    </div>
                    <div class="card-body">
                        <form id="walletUpdateForm">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="email" class="form-label fw-bold">
                                            <i class="fas fa-envelope me-1"></i>User Email
                                        </label>
                                        <input type="email" 
                                               class="form-control" 
                                               id="email" 
                                               name="email" 
                                               placeholder="Enter user email"
                                               required>
                                        <div class="invalid-feedback" id="emailError"></div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="amount" class="form-label fw-bold">
                                            <i class="fas fa-dollar-sign me-1"></i>Amount
                                        </label>
                                        <input type="number" 
                                               step="0.01" 
                                               class="form-control" 
                                               id="amount" 
                                               name="amount" 
                                               placeholder="Enter amount"
                                               required>
                                        <div class="invalid-feedback" id="amountError"></div>
                                        <div class="form-text">
                                            Use positive values to add funds, negative values to deduct funds
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                  <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="TransactionId" class="form-label fw-bold">
                                            <i class="fas fa-envelope me-1"></i>Transaction ID
                                        </label>
                                        <input type="text" 
                                               class="form-control" 
                                               id="TransactionId" 
                                               name="text" 
                                               placeholder="Enter  Transaction ID"
                                               required>
                                        <div class="invalid-feedback" id="TransactionId"></div>
                                    </div>
                                </div>
                                 <div class="mb-3">
                                <label for="description" class="form-label fw-bold">
                                    <i class="fas fa-comment me-1"></i>Description (Optional)
                                </label>
                                <textarea class="form-control" 
                                          id="description" 
                                          name="description" 
                                          rows="3" 
                                          placeholder="Enter description for this transaction"></textarea>
                            </div>
                            </div>
                           

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary btn-lg" id="updateWalletBtn">
                                    <span id="buttonText">
                                        <i class="fas fa-plus me-2"></i>Update Wallet
                                    </span>
                                    <span id="buttonSpinner" class="d-none">
                                        <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                                        Updating Wallet...
                                    </span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Transactions -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-header bg-light">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-history me-2"></i>Recent Wallet Updates
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover" id="recentTransactions">
                                <thead class="table-dark">
                                    <tr>
                                        <th>User</th>
                                        <th>Email</th>
                                        <th>Amount</th>
                                        <th>Description</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody id="transactionTableBody">
                                    <!-- Dynamic content will be added here -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Custom Styles -->
    <style>
        .card {
            border: 1px solid rgba(0,0,0,.125);
            border-radius: 0.5rem;
        }

        .card-header {
            border-bottom: 1px solid rgba(0,0,0,.125);
            border-radius: calc(0.5rem - 1px) calc(0.5rem - 1px) 0 0;
        }

        .form-control:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
        }

        .btn-primary {
            background-color: #0d6efd;
            border-color: #0d6efd;
        }

        .btn-primary:hover {
            background-color: #0b5ed7;
            border-color: #0a58ca;
        }

        .amount-positive {
            color: #198754;
            font-weight: bold;
        }

        .amount-negative {
            color: #dc3545;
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
        $(document).ready(function() {
            // Get CSRF token
            function getCSRFToken() {
                return '{{ csrf_token() }}';
            }

            // Clear validation errors
            function clearValidationErrors() {
                const inputs = ['email', 'amount', 'TransactionId'];
                inputs.forEach(input => {
                    const element = document.getElementById(input);
                    const errorElement = document.getElementById(input + 'Error');
                    element.classList.remove('is-invalid');
                    if (errorElement) {
                        errorElement.textContent = '';
                    }
                });
            }

            // Show validation errors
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

            // Show button loading state
            function showButtonLoading(show) {
                const buttonText = document.getElementById('buttonText');
                const buttonSpinner = document.getElementById('buttonSpinner');
                const updateBtn = document.getElementById('updateWalletBtn');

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

            // Show toast notification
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

            // Add transaction to table
            function addTransactionToTable(transaction) {
                const tableBody = document.getElementById('transactionTableBody');
                const amountClass = parseFloat(transaction.amount) >= 0 ? 'amount-positive' : 'amount-negative';
                const amountPrefix = parseFloat(transaction.amount) >= 0 ? '+' : '';
                
                const row = `
                    <tr>
                        <td><strong>${transaction.user_name}</strong></td>
                        <td>${transaction.email}</td>
                        <td class="${amountClass}">${amountPrefix}$${parseFloat(transaction.amount).toFixed(2)}</td>
                        <td>${transaction.description || 'No description'}</td>
                        <td>${new Date(transaction.created_at).toLocaleString()}</td>
                    </tr>
                `;
                
                tableBody.insertAdjacentHTML('afterbegin', row);
            }

            // Form submission handler
            $('#walletUpdateForm').on('submit', function(e) {
                e.preventDefault();

                const formData = {
                    email: $('#email').val(),
                    amount: $('#amount').val(),
                    reference:$('#TransactionId').val(),
                    description: $('#description').val(),
                    _token: getCSRFToken()
                };

                console.log('Form data:', formData);

                // Basic validation
                if (!formData.email || !formData.amount || !formData.reference) {
                    showToast('Please fill in all required fields', 'error');
                    return;
                }

                showButtonLoading(true);
                clearValidationErrors();

                $.ajax({
                    url: '{{ route("admin.wallet.update") }}',
                    type: 'POST',
                    data: formData,
                    headers: {
                        'X-CSRF-TOKEN': getCSRFToken(),
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    success: function(response) {
                        console.log('Response:', response);
                        showButtonLoading(false);

                        if (response.success) {
                            showToast(response.message, 'success');
                            
                            // Add transaction to table
                            addTransactionToTable(response.transaction);
                            
                            // Reset form
                            $('#walletUpdateForm')[0].reset();
                        } else {
                            if (response.errors) {
                                showValidationErrors(response.errors);
                            }
                            showToast(response.message || 'An error occurred', 'error');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('AJAX error:', xhr.responseText);
                        showButtonLoading(false);

                        if (xhr.status === 422) {
                            const response = JSON.parse(xhr.responseText);
                            if (response.errors) {
                                showValidationErrors(response.errors);
                            }
                            showToast(response.message || 'Validation failed', 'error');
                        } else if (xhr.status === 419) {
                            showToast('CSRF token mismatch. Please refresh the page.', 'error');
                        } else if (xhr.status === 404) {
                            showToast('User not found with this email address', 'error');
                        } else {
                            showToast('Network error occurred', 'error');
                        }
                    }
                });
            });

            // Load recent transactions on page load
            function loadRecentTransactions() {
                $.ajax({
                    url: '{{ route("admin.wallet.transactions") }}',
                    type: 'GET',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    success: function(response) {
                        if (response.success && response.transactions) {
                            const tableBody = document.getElementById('transactionTableBody');
                            tableBody.innerHTML = '';
                            
                            response.transactions.forEach(transaction => {
                                addTransactionToTable(transaction);
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error loading transactions:', error);
                    }
                });
            }

            // Load transactions on page load
            loadRecentTransactions();
        });
    </script>
@endsection
