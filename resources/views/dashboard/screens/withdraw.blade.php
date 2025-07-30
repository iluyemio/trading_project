@extends('dashboard.layout.app')
@section('dashboard')
    <!-- Add Toastify CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">

    <div class="page-header">
        <h3 class="fw-bold mb-3">Welcome back, <span>{{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</span>
        </h3>
    </div>

    <!-- Preloader -->
    <div id="preloader" class="preloader" style="display: none;">
        <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
    </div>

    <!-- Success/Error Alert Container (keeping for withdrawal details) -->
    <div id="alert-container"></div>

    <!-- Current Balance Display -->
    <div class="row mb-3">
        <div class="col-md-12">
            <div class="alert alert-info">
                <i class="fas fa-wallet me-2"></i>
                <strong>Current Balance: $<span id="current-balance">{{ number_format(Auth::user()->wallet, 2) }}</span></strong>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="mb-0"><i class="fas fa-paper-plane me-2"></i>Withdraw Funds</h5>
                </div>
                <div class="card-body">
                    <form id="withdrawalForm">
                        @csrf
                        <div class="row">
                            <div class="col-12">
                                <div class="form-group mb-3">
                                    <label for="currency">Select Currency <span class="text-muted d-block" style="font-size: 12px;">Choose your preferred withdrawal method</span></label>
                                    <select class="form-control" name="currency" id="currency" required>
                                        <option value="">Select Currency</option>
                                        <option value="USDT">USDT (Tether)</option>
                                        <option value="LTC">LTC (Litecoin)</option>
                                        <option value="ETH">ETH (Ethereum)</option>
                                        <option value="Bank">Bank Wire Transfer</option>
                                    </select>
                                    <div class="invalid-feedback"></div>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="amount">Enter Amount <span class="text-muted d-block" style="font-size: 12px;">Minimum amount withdrawable: $5 (+ $1 network fee)</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text">$</span>
                                        <input type="number" class="form-control" name="amount" id="amount"
                                               placeholder="0.00" min="5" step="0.01" required />
                                    </div>
                                    <div class="invalid-feedback"></div>
                                    <small class="text-info">
                                        <strong>Total Deduction: $<span id="total-amount">0.00</span></strong> (Amount + $1.00 network fee)
                                    </small>
                                </div>

                                <!-- Crypto Wallet Address Field -->
                                <div class="form-group mb-3" id="wallet-field" style="display: none;">
                                    <label for="wallet_address">Wallet Address <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="wallet_address" id="wallet_address"
                                           placeholder="Enter your wallet address" />
                                    <div class="invalid-feedback"></div>
                                </div>

                                <!-- Bank Details Field -->
                                <div class="form-group mb-3" id="bank-field" style="display: none;">
                                    <label for="bank_details">Bank Details <span class="text-danger">*</span></label>
                                    <textarea class="form-control" name="bank_details" id="bank_details" rows="4"
                                              placeholder="Enter your bank details:&#10;Bank Name:&#10;Account Number:&#10;Account Name:&#10;Routing Number:&#10;SWIFT Code (if international):"></textarea>
                                    <div class="invalid-feedback"></div>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="additional_details">Additional Details <span class="text-muted d-block" style="font-size: 12px;">Enter any additional withdrawal information (optional)</span></label>
                                    <textarea class="form-control" name="additional_details" id="additional_details" rows="3"
                                              placeholder="Any special instructions or notes..."></textarea>
                                    <div class="invalid-feedback"></div>
                                </div>

                                <div class="alert alert-warning">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    <strong>Network Fee:</strong> All transactions are processed with a $1.00 network fee
                                </div>

                                <button type="submit" class="btn btn-primary btn-lg w-100" id="withdrawBtn">
                                    <span class="btn-text">
                                        <i class="fas fa-paper-plane me-2"></i>Submit Withdrawal Request
                                    </span>
                                    <span class="btn-loading" style="display: none;">
                                        <span class="spinner-border spinner-border-sm me-2" role="status"></span>
                                        Processing...
                                    </span>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Important Information</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-12">
                            <div class="d-flex align-items-start gap-3 mb-3">
                                <i class="fas fa-circle text-primary mt-2" style="font-size: 8px;"></i>
                                <p class="mb-0">For security reasons, Alpha Folio X processes withdrawals by review once a day. For more information on this policy, please contact us at <a href="mailto:support@alphafoliox.com" class="text-primary">support@alphafoliox.com</a></p>
                            </div>

                            <div class="d-flex align-items-start gap-3 mb-3">
                                <i class="fas fa-circle text-primary mt-2" style="font-size: 8px;"></i>
                                <p class="mb-0">Submit your withdrawals by 07:00 UTC +00 to be included in the day's batch processing.</p>
                            </div>

                            <div class="d-flex align-items-start gap-3 mb-3">
                                <i class="fas fa-circle text-primary mt-2" style="font-size: 8px;"></i>
                                <p class="mb-0">All crypto withdrawals require a valid wallet address. Bank wire transfers require complete banking information.</p>
                            </div>

                            <div class="d-flex align-items-start gap-3">
                                <i class="fas fa-circle text-primary mt-2" style="font-size: 8px;"></i>
                                <p class="mb-0">Processing time: Crypto withdrawals (2-24 hours), Bank wire transfers (3-5 business days).</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .preloader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
        }

        .preloader .spinner-border {
            width: 3rem;
            height: 3rem;
        }

        .btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .form-control.is-invalid {
            border-color: #dc3545;
        }

        .invalid-feedback {
            display: block;
            color: #dc3545;
            font-size: 0.875em;
            margin-top: 0.25rem;
        }

        .alert {
            margin-bottom: 20px;
        }

        #total-amount {
            font-weight: bold;
            color: #007bff;
        }

        /* Custom Toastify Styles */
        .toastify.success {
            background: linear-gradient(to right, #00b09b, #96c93d);
        }

        .toastify.error {
            background: linear-gradient(to right, #ff5f6d, #ffc371);
        }

        .toastify.warning {
            background: linear-gradient(to right, #f093fb, #f5576c);
        }
    </style>

    <!-- Add Toastify JS -->
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>

    <script>
        $(document).ready(function() {
            // Toastify helper functions
            function showSuccessToast(message) {
                Toastify({
                    text: message,
                    duration: 5000,
                    close: true,
                    gravity: "top",
                    position: "right",
                    className: "success",
                    stopOnFocus: true,
                    onClick: function(){}
                }).showToast();
            }

            function showErrorToast(message) {
                Toastify({
                    text: message,
                    duration: 7000,
                    close: true,
                    gravity: "top",
                    position: "right",
                    className: "error",
                    stopOnFocus: true,
                    onClick: function(){}
                }).showToast();
            }

            function showWarningToast(message) {
                Toastify({
                    text: message,
                    duration: 5000,
                    close: true,
                    gravity: "top",
                    position: "right",
                    className: "warning",
                    stopOnFocus: true,
                    onClick: function(){}
                }).showToast();
            }

            // Handle currency selection
            $('#currency').on('change', function() {
                var currency = $(this).val();

                if (currency === 'Bank') {
                    $('#wallet-field').hide();
                    $('#bank-field').show();
                    $('#wallet_address').prop('required', false);
                    $('#bank_details').prop('required', true);
                } else if (currency && currency !== 'Bank') {
                    $('#wallet-field').show();
                    $('#bank-field').hide();
                    $('#wallet_address').prop('required', true);
                    $('#bank_details').prop('required', false);
                } else {
                    $('#wallet-field').hide();
                    $('#bank-field').hide();
                    $('#wallet_address').prop('required', false);
                    $('#bank_details').prop('required', false);
                }
            });

            // Calculate total amount
            $('#amount').on('input', function() {
                var amount = parseFloat($(this).val()) || 0;
                var networkFee = 1.00;
                var total = amount + networkFee;
                $('#total-amount').text(total.toFixed(2));
            });

            // Handle form submission
            $('#withdrawalForm').on('submit', function(e) {
                e.preventDefault();

                // Clear previous errors
                $('.form-control').removeClass('is-invalid');
                $('.invalid-feedback').text('');

                // Show loading state
                $('#withdrawBtn').prop('disabled', true);
                $('.btn-text').hide();
                $('.btn-loading').show();
                $('#preloader').show();

                // Get form data
                var formData = new FormData(this);

                $.ajax({
                    url: '{{ route("withdrawal.submit") }}',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        if (response.success) {
                            // Show success toast
                            showSuccessToast('✅ ' + response.message);
 $('.btn-loading').hide();
   $('.btn-text').show();
                $('#preloader').hide();
                            // Update balance
                            $('#current-balance').text(response.new_balance);

                            // Reset form
                            $('#withdrawalForm')[0].reset();
                            $('#wallet-field, #bank-field').hide();
                            $('#total-amount').text('0.00');

                            // Show withdrawal details in alert container
                            var detailsHtml = `
                                <div class="alert alert-info mt-3">
                                    <h6><i class="fas fa-receipt me-2"></i>Withdrawal Details:</h6>
                                    <p class="mb-1"><strong>Reference:</strong> ${response.withdrawal.reference}</p>
                                    <p class="mb-1"><strong>Amount:</strong> $${response.withdrawal.amount} ${response.withdrawal.currency}</p>
                                    <p class="mb-1"><strong>Network Fee:</strong> $${response.withdrawal.network_fee}</p>
                                    <p class="mb-1"><strong>Total Deducted:</strong> $${response.withdrawal.total_amount}</p>
                                    <p class="mb-0"><strong>Status:</strong> <span class="badge bg-warning">${response.withdrawal.status}</span></p>
                                </div>
                            `;

                            $('#alert-container').html(detailsHtml);

                            // Scroll to top
                            $('html, body').animate({ scrollTop: 0 }, 500);
                        }
                    },
                    error: function(xhr) {
                        var response = xhr.responseJSON;

                        if (response && response.errors) {
                            // Display validation errors in form fields
                            var errorMessages = [];
                            $.each(response.errors, function(field, messages) {
                                var input = $('[name="' + field + '"]');
                                input.addClass('is-invalid');
                                input.siblings('.invalid-feedback').text(messages[0]);
                                errorMessages.push(messages[0]);
                            });

                            // Show error toast with first validation error
                            showErrorToast('❌ Please correct the errors in the form');

                            // Show warning toast for form validation
                            showWarningToast('⚠️ Please check the highlighted fields');
                        } else {
                            // Show general error toast
                            var message = response && response.message ? response.message : 'An error occurred while processing your withdrawal request.';
                            showErrorToast('❌ ' + message);
                        }
                    },
                    complete: function() {
                        // Hide loading state
                        $('#withdrawBtn').prop('disabled', false);
                        $('.btn-text').show();
                        $('.btn-loading').hide();
                        $('#preloader').hide();
                    }
                });
            });

            // Optional: Show info toast on page load
            setTimeout(function() {
                Toastify({
                    text: "💡 Complete the form below to submit your withdrawal request",
                    duration: 4000,
                    close: true,
                    gravity: "top",
                    position: "right",
                    style: {
                        background: "linear-gradient(to right, #667eea, #764ba2)",
                    },
                    stopOnFocus: true
                }).showToast();
            }, 1000);
        });
    </script>
@endsection
