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
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .spinner-border-sm {
            width: 1rem;
            height: 1rem;
        }
        .loading {
            opacity: 0.6;
            pointer-events: none;
        }
        .fade-in {
            animation: fadeIn 0.3s ease-in;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .table-loading {
            position: relative;
        }
        .table-loading::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255, 255, 255, 0.8);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 10;
        }
        .empty-state {
            text-align: center;
            padding: 3rem 1rem;
            color: #6c757d;
        }
        .is-invalid {
            border-color: #dc3545;
        }
        .invalid-feedback {
            display: block;
            color: #dc3545;
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }
        .field-group {
            transition: all 0.3s ease;
        }
    </style>
</head>
<body>
    <div class="bg-light min-vh-100">
        <div class="container mt-5">
            <div class="row">
                <div class="col-12">
                    <div class="card shadow">
                        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                            <h4 class="mb-0">Payment Methods Management</h4>
                            <button type="button" class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#paymentModal">
                                <i class="fas fa-plus"></i> Add New
                            </button>
                        </div>
                        <div class="card-body">
                            <!-- Payment Methods List -->
                            <div id="paymentsList">
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>Type</th>
                                                <th>Details</th>
                                                <th>Created</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody id="paymentsTableBody">
                                            <!-- Data will be loaded here -->
                                        </tbody>
                                    </table>
                                    <div id="loadingIndicator" class="text-center py-4" style="display: none;">
                                        <div class="spinner-border text-primary" role="status">
                                            <span class="visually-hidden">Loading...</span>
                                        </div>
                                        <p class="mt-2">Loading payment methods...</p>
                                    </div>
                                    <div id="emptyState" class="empty-state" style="display: none;">
                                        <i class="fas fa-credit-card fa-3x mb-3"></i>
                                        <h5>No Payment Methods Found</h5>
                                        <p>Add your first payment method to get started.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Payment Method Modal -->
        <div class="modal fade" id="paymentModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalTitle">Add Payment Method</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <form id="paymentForm">
                        <div class="modal-body">
                            <input type="hidden" id="paymentId" name="payment_id">

                            <!-- Payment Type Selection -->
                            <div class="mb-3">
                                <label for="paymentType" class="form-label">Payment Type <span class="text-danger">*</span></label>
                                <select class="form-select" id="paymentType" name="payment_type" required>
                                    <option value="">Select Payment Type</option>
                                    <option value="bank">Bank Account</option>
                                    <option value="wallet">Wallet</option>
                                </select>
                                <div class="invalid-feedback"></div>
                            </div>

                            <!-- Bank Fields -->
                            <div id="bankFields" class="field-group" style="display: none;">
                                <div class="mb-3">
                                    <label for="accountName" class="form-label">Account Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="accountName" name="account_name" placeholder="Enter account holder name">
                                    <div class="invalid-feedback"></div>
                                </div>
                                <div class="mb-3">
                                    <label for="bankName" class="form-label">Bank Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="bankName" name="bank_name" placeholder="Enter bank name">
                                    <div class="invalid-feedback"></div>
                                </div>
                                <div class="mb-3">
                                    <label for="accountNumber" class="form-label">Account Number <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="accountNumber" name="account_number" placeholder="Enter account number">
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>

                            <!-- Wallet Fields -->
                            <div id="walletFields" class="field-group" style="display: none;">
                                <div class="mb-3">
                                    <label for="walletName" class="form-label">Wallet Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="walletName" name="wallet_name" placeholder="e.g., MetaMask, Trust Wallet">
                                    <div class="invalid-feedback"></div>
                                </div>
                                <div class="mb-3">
                                    <label for="walletAddress" class="form-label">Wallet Address <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="walletAddress" name="wallet_address" placeholder="Enter wallet address">
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary" id="submitBtn">
                                <span class="spinner-border spinner-border-sm d-none" id="submitSpinner"></span>
                                <span id="submitText">Save Payment Method</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Delete Confirmation Modal -->
        <div class="modal fade" id="deleteModal" tabindex="-1">
            <div class="modal-dialog modal-sm">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Confirm Delete</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <p>Are you sure you want to delete this payment method?</p>
                        <input type="hidden" id="deletePaymentId">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-danger" id="confirmDeleteBtn">
                            <span class="spinner-border spinner-border-sm d-none" id="deleteSpinner"></span>
                            <span id="deleteText">Delete</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // API Configuration
        const API_BASE_URL = '/payment-methods';
        const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        // DOM Elements
        const paymentTypeSelect = document.getElementById('paymentType');
        const bankFields = document.getElementById('bankFields');
        const walletFields = document.getElementById('walletFields');
        const paymentForm = document.getElementById('paymentForm');
        const submitBtn = document.getElementById('submitBtn');
        const submitSpinner = document.getElementById('submitSpinner');
        const submitText = document.getElementById('submitText');
        const paymentsTableBody = document.getElementById('paymentsTableBody');
        const loadingIndicator = document.getElementById('loadingIndicator');
        const emptyState = document.getElementById('emptyState');
        const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
        const paymentModal = new bootstrap.Modal(document.getElementById('paymentModal'));

        // Initialize page
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Page loaded, initializing...');
            setupEventListeners();
            loadPaymentMethods();
        });

        function setupEventListeners() {
            // Payment type change event
            paymentTypeSelect.addEventListener('change', function() {
                console.log('Payment type changed to:', this.value);
                handlePaymentTypeChange(this.value);
            });

            // Form submission
            paymentForm.addEventListener('submit', handleFormSubmit);

            // Delete confirmation
            document.getElementById('confirmDeleteBtn').addEventListener('click', handleDelete);

            // Reset form when modal is closed
            document.getElementById('paymentModal').addEventListener('hidden.bs.modal', function() {
                resetForm();
            });
        }

        // Load payment methods from API
        async function loadPaymentMethods() {
            showTableLoading(true);

            try {
                const response = await fetch(API_BASE_URL, {
                    method: 'GET',
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    }
                });

                const data = await response.json();

                if (data.success) {
                    console.table('Payment methods loaded:', data.data);
                    renderPaymentMethods(data.data);
                } else {
                    showToast('Failed to load payment methods', 'error');
                    showEmptyState();
                }
            } catch (error) {
                console.error('Error loading payment methods:', error);
                showToast('Error loading payment methods', 'error');
                showEmptyState();
            } finally {
                showTableLoading(false);
            }
        }

        // Render payment methods in table
        function renderPaymentMethods(paymentMethods) {
            paymentsTableBody.innerHTML = '';

            if (paymentMethods.length === 0) {
                showEmptyState();
                return;
            }

            hideEmptyState();

            paymentMethods.forEach(method => {
                const row = createPaymentMethodRow(method);
                paymentsTableBody.appendChild(row);
            });
        }

        // Create payment method table row
        // function createPaymentMethodRow(method) {
        //     const row = document.createElement('tr');
        //     row.innerHTML = `
        //         <td>
        //             <span class="badge ${method.type === 'bank' ? 'bg-success' : 'bg-info'}">
        //                 ${method.type === 'bank' ? 'Bank' : 'Wallet'}
        //             </span>
        //         </td>
        //         <td>${method.name || 'N/A'}</td>
        //         <td>${method.details.type}</td>
        //         <td>${method.details.wallet_name}</td>
        //         <td>${method.details.created_at}</td>
        //         <td>
        //             <button class="btn btn-sm btn-outline-primary" onclick="editPayment(${method.id})" title="Edit">
        //                 <i class="fas fa-edit"></i>
        //             </button>
        //             <button class="btn btn-sm btn-outline-danger ms-1" onclick="deletePayment(${method.id})" title="Delete">
        //                 <i class="fas fa-trash"></i>
        //             </button>
        //         </td>
        //     `;
        //     return row;
        // }
function createPaymentMethodRow(method) {
    const row = document.createElement('tr');

    // Use the pre-formatted display_text from details
    let detailsText = 'N/A';
    if (method.details && method.details.display_text) {
        detailsText = method.details.display_text;
    } else if (method.details) {
        // Fallback if display_text doesn't exist
        if (method.type === 'bank') {
            detailsText = `${method.details.account_name || ''} - ${method.details.bank_name || ''} (${method.details.account_number || ''})`;
        } else if (method.type === 'wallet') {
            detailsText = method.details.wallet_address || method.name;
        }
    }

    row.innerHTML = `
        <td>
            <span class="badge ${method.type === 'bank' ? 'bg-success' : 'bg-info'}">
                ${method.type === 'bank' ? 'Bank' : 'Wallet'}
            </span>
        </td>
        <td>${detailsText}</td>
        <td>${method.created_at}</td>
        <td>
            <button class="btn btn-sm btn-outline-primary" onclick="editPayment(${method.id})" title="Edit">
                <i class="fas fa-edit"></i>
            </button>
            <button class="btn btn-sm btn-outline-danger ms-1" onclick="deletePayment(${method.id})" title="Delete">
                <i class="fas fa-trash"></i>
            </button>
        </td>
    `;
    return row;
}
        // Payment type change handler
        function handlePaymentTypeChange(selectedType) {
            console.log('Handling payment type change:', selectedType);

            // Hide all fields first
            bankFields.style.display = 'none';
            walletFields.style.display = 'none';

            // Remove animation classes
            bankFields.classList.remove('fade-in');
            walletFields.classList.remove('fade-in');

            // Clear form fields and validation
            clearFormFields();
            clearValidationErrors();

            // Show appropriate fields
            if (selectedType === 'bank') {
                showBankFields();
            } else if (selectedType === 'wallet') {
                showWalletFields();
            }
        }

        function showBankFields() {
            bankFields.style.display = 'block';
            bankFields.offsetHeight; // Force reflow
            setTimeout(() => bankFields.classList.add('fade-in'), 10);
            setRequiredFields(['account_name', 'bank_name', 'account_number']);
        }

        function showWalletFields() {
            walletFields.style.display = 'block';
            walletFields.offsetHeight; // Force reflow
            setTimeout(() => walletFields.classList.add('fade-in'), 10);
            setRequiredFields(['wallet_name', 'wallet_address']);
        }

        // Form submission handler
        async function handleFormSubmit(e) {
            e.preventDefault();

            if (!validateForm()) {
                return;
            }

            showLoading(true);
            clearValidationErrors();

            try {
                const formData = new FormData(paymentForm);
                const paymentId = document.getElementById('paymentId').value;

                // Convert FormData to regular object
                const data = {};
                for (let [key, value] of formData.entries()) {
                    if (key !== 'payment_id') {
                        data[key] = value;
                    }
                }

                const url = paymentId ? `${API_BASE_URL}/${paymentId}` : API_BASE_URL;
                const method = paymentId ? 'PUT' : 'POST';

                const response = await fetch(url, {
                    method: method,
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(data)
                });

                const result = await response.json();

                if (result.success) {
                    showToast(result.message, 'success');
                    paymentModal.hide();
                    resetForm();
                    loadPaymentMethods(); // Reload the list
                } else {
                    if (result.errors) {
                        displayValidationErrors(result.errors);
                    } else {
                        showToast(result.message || 'An error occurred', 'error');
                    }
                }
            } catch (error) {
                console.error('Error submitting form:', error);
                showToast('An error occurred while saving', 'error');
            } finally {
                showLoading(false);
            }
        }

        // Delete handler
        async function handleDelete() {
            const paymentId = document.getElementById('deletePaymentId').value;
            const deleteSpinner = document.getElementById('deleteSpinner');
            const deleteText = document.getElementById('deleteText');

            deleteSpinner.classList.remove('d-none');
            deleteText.textContent = 'Deleting...';

            try {
                const response = await fetch(`${API_BASE_URL}/${paymentId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    }
                });

                const result = await response.json();

                if (result.success) {
                    showToast(result.message, 'success');
                    deleteModal.hide();
                    loadPaymentMethods(); // Reload the list
                } else {
                    showToast(result.message || 'Failed to delete payment method', 'error');
                }
            } catch (error) {
                console.error('Error deleting payment method:', error);
                showToast('An error occurred while deleting', 'error');
            } finally {
                deleteSpinner.classList.add('d-none');
                deleteText.textContent = 'Delete';
            }
        }

        // Edit payment method
        async function editPayment(id) {
            try {
                const response = await fetch(`${API_BASE_URL}/${id}`, {
                    method: 'GET',
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN,
                        'Accept': 'application/json'
                    }
                });

                const result = await response.json();

                if (result.success) {
                    populateEditForm(result.data);
                    paymentModal.show();
                } else {
                    showToast('Failed to load payment method details', 'error');
                }
            } catch (error) {
                console.error('Error loading payment method:', error);
                showToast('Error loading payment method details', 'error');
            }
        }

        // Delete payment method
        function deletePayment(id) {
            document.getElementById('deletePaymentId').value = id;
            deleteModal.show();
        }

        // Populate form for editing
        function populateEditForm(data) {
            document.getElementById('paymentId').value = data.id;
            document.getElementById('modalTitle').textContent = 'Edit Payment Method';
            document.getElementById('paymentType').value = data.type;

            // Trigger change event to show appropriate fields
            handlePaymentTypeChange(data.type);

            // Populate fields after ensuring they're visible
            setTimeout(() => {
                if (data.type === 'bank') {
                    document.getElementById('accountName').value = data.account_name || '';
                    document.getElementById('bankName').value = data.bank_name || '';
                    document.getElementById('accountNumber').value = data.account_number || '';
                } else if (data.type === 'wallet') {
                    document.getElementById('walletName').value = data.wallet_name || '';
                    document.getElementById('walletAddress').value = data.wallet_address || '';
                }
            }, 100);
        }

        // Display validation errors
        function displayValidationErrors(errors) {
            Object.keys(errors).forEach(field => {
                const input = document.querySelector(`[name="${field}"]`);
                if (input) {
                    input.classList.add('is-invalid');
                    const feedback = input.nextElementSibling;
                    if (feedback && feedback.classList.contains('invalid-feedback')) {
                        feedback.textContent = errors[field][0];
                    }
                }
            });
        }

        // Helper functions
        function clearFormFields() {
            const inputs = paymentForm.querySelectorAll('input[type="text"]');
            inputs.forEach(input => {
                input.value = '';
                input.removeAttribute('required');
            });
        }

        function setRequiredFields(fieldNames) {
            fieldNames.forEach(name => {
                const field = document.querySelector(`[name="${name}"]`);
                if (field) {
                    field.setAttribute('required', 'required');
                }
            });
        }

        function validateForm() {
            const requiredFields = paymentForm.querySelectorAll('[required]');
            let isValid = true;

            requiredFields.forEach(field => {
                const feedback = field.nextElementSibling;
                if (!field.value.trim()) {
                    field.classList.add('is-invalid');
                    if (feedback && feedback.classList.contains('invalid-feedback')) {
                        feedback.textContent = 'This field is required.';
                    }
                    isValid = false;
                } else {
                    field.classList.remove('is-invalid');
                    if (feedback && feedback.classList.contains('invalid-feedback')) {
                        feedback.textContent = '';
                    }
                }
            });

            return isValid;
        }

        function clearValidationErrors() {
            const fields = paymentForm.querySelectorAll('.is-invalid');
            fields.forEach(field => {
                field.classList.remove('is-invalid');
                const feedback = field.nextElementSibling;
                if (feedback && feedback.classList.contains('invalid-feedback')) {
                    feedback.textContent = '';
                }
            });
        }

        function showLoading(show) {
            if (show) {
                submitSpinner.classList.remove('d-none');
                submitText.textContent = 'Saving...';
                submitBtn.disabled = true;
                paymentForm.classList.add('loading');
            } else {
                submitSpinner.classList.add('d-none');
                submitText.textContent = 'Save Payment Method';
                submitBtn.disabled = false;
                paymentForm.classList.remove('loading');
            }
        }

        function showTableLoading(show) {
            if (show) {
                loadingIndicator.style.display = 'block';
                paymentsTableBody.innerHTML = '';
                emptyState.style.display = 'none';
            } else {
                loadingIndicator.style.display = 'none';
            }
        }

        function showEmptyState() {
            emptyState.style.display = 'block';
        }

        function hideEmptyState() {
            emptyState.style.display = 'none';
        }

        function resetForm() {
            paymentForm.reset();
            document.getElementById('paymentId').value = '';
            document.getElementById('modalTitle').textContent = 'Add Payment Method';
            bankFields.style.display = 'none';
            walletFields.style.display = 'none';
            bankFields.classList.remove('fade-in');
            walletFields.classList.remove('fade-in');
            clearFormFields();
            clearValidationErrors();
        }
 
        function showToast(message, type = 'info') {
            const toastClass = type === 'success' ? 'alert-success' :
                             type === 'error' ? 'alert-danger' : 'alert-info';

            const toast = document.createElement('div');
            toast.className = `alert ${toastClass} alert-dismissible fade show position-fixed`;
            toast.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
            toast.innerHTML = `
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;
            document.body.appendChild(toast);

            setTimeout(() => {
                if (toast.parentElement) {
                    toast.remove();
                }
            }, 5000);
        }
    </script>
@endsection
