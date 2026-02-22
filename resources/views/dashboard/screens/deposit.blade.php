@extends('dashboard.layout.app')
@section('dashboard')
    <!-- Add Toastify CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">

    <style>
        .info-section {
            display: none;
            margin-top: 20px;
            padding: 15px;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            background: #f8f9fa;
        }

        .copy-container {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 10px 0;
        }

        input[class="copy-input"] {
            flex: 1;
            padding: 10px;
            border: 1px solid #ced4da;
            border-radius: 5px;
            background: #fff;
            font-family: monospace;
            font-size: 14px;
        }

        .copy-btn {
            padding: 10px 15px;
            cursor: pointer;
            background-color: #20509e;
            border: none;
            color: #fff;
            border-radius: 5px;
            transition: background-color 0.3s;
        }

        .copy-btn:hover {
            background-color: #1a4480;
        }

        .payment-details {
            background: #fff;
            padding: 15px;
            border-radius: 5px;
            border-left: 4px solid #20509e;
        }

        .payment-details h5 {
            color: #20509e;
            margin-bottom: 15px;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #eee;
        }

        .detail-row:last-child {
            border-bottom: none;
        }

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

        .form-control.is-invalid {
            border-color: #dc3545;
        }

        .invalid-feedback {
            display: block;
            color: #dc3545;
            font-size: 0.875em;
            margin-top: 0.25rem;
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

        .toastify.info {
            background: linear-gradient(to right, #667eea, #764ba2);
        }

        .payment-method-loading {
            text-align: center;
            padding: 20px;
            color: #6c757d;
        }
    </style>

    <div class="page-header">
        <h3 class="fw-bold mb-3">Welcome back, <span>{{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</span></h3>
    </div>

    <!-- Preloader -->
    <div id="preloader" class="preloader" style="display: none;">
        <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
    </div>

    <!-- Current Balance Display -->
    <div class="row mb-3">
        <div class="col-md-12">
            <div class="alert alert-info">
                <i class="fas fa-wallet me-2"></i>
                <strong>Current Balance: $<span id="current-balance">{{ number_format($totalBal, 2) }}</span></strong>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="mb-0"><i class="fas fa-money-bill me-2"></i>Fund Account</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-12">
                            <div class="alert alert-warning">
                                <i class="fas fa-info-circle me-2"></i>
                                Select your payment method, make deposit, once your deposit is confirmed, your trading account will be credited.
                                Should you have any issues funding your account, please contact
                                <a href="mailto:support@alphafoliox.com" class="text-primary">support@alphafoliox.com</a> for assistance.
                            </div>

                            <div class="alert alert-danger">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <strong>PLEASE SPECIFY (UPGRADE FEE) IN DESCRIPTION FIELD IF THIS PAYMENT IS FOR UPGRADE</strong>
                            </div>

                            <form id="depositForm">
                                @csrf
                                <div class="form-group mb-3">
                                    <label for="amount">Enter your amount <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text">$</span>
                                        <input type="number" class="form-control" id="amount" name="amount"
                                               placeholder="0.00" min="10" step="0.01" required />
                                    </div>
                                    <div class="invalid-feedback"></div>
                                    <small class="text-muted">Minimum deposit amount: $10.00</small>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="payment_method">Choose Payment method <span class="text-danger">*</span></label>
                                    <select id="payment_method" name="payment_method" class="form-control" required>
                                        <option value="" disabled selected>Loading payment methods...</option>
                                    </select>
                                    <div class="invalid-feedback"></div>
                                </div>

                                <!-- Dynamic Payment Method Details Container -->
                                <div id="payment-details-container">
                                    <!-- Payment method details will be loaded here dynamically -->
                                </div>

                                <div class="form-group mb-3">
                                    <label for="comment">Transaction Hash / Reference (Optional)</label>
                                    <textarea class="form-control" id="comment" name="transaction_reference" rows="3"
                                              placeholder="Enter transaction hash for crypto payments or bank reference number"></textarea>
                                    <div class="invalid-feedback"></div>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="description">Description / Notes</label>
                                    <textarea class="form-control" id="description" name="description" rows="3"
                                              placeholder="Enter any additional notes or specify 'UPGRADE FEE' if applicable"></textarea>
                                    <div class="invalid-feedback"></div>
                                </div>

                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="checkbox" value="" id="terms" name="terms" required />
                                    <label class="form-check-label" for="terms">
                                        I agree with the <a href="#" class="text-primary">terms and conditions</a> <span class="text-danger">*</span>
                                    </label>
                                    <div class="invalid-feedback"></div>
                                </div>

                                <button type="submit" class="btn btn-success btn-lg w-100" id="depositBtn">
                                    <span class="btn-text">
                                        <i class="fas fa-plus-circle me-2"></i>Submit Deposit Request
                                    </span>
                                    <span class="btn-loading" style="display: none;">
                                        <span class="spinner-border spinner-border-sm me-2" role="status"></span>
                                        Processing...
                                    </span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Toastify JS -->
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>

    <script>
        $(document).ready(function() {
            
            
            $('#depositForm').on('submit', function(e) {
        e.preventDefault();
        
        console.log('Form submitted'); // Debug log
        
        // Clear previous errors
        $('.form-control').removeClass('is-invalid');
        $('.invalid-feedback').text('');
        
        // Validate form before submission
        if (!validateForm()) {
            return false;
        }
        
        // Show loading state
        $('#depositBtn').prop('disabled', true);
        $('.btn-text').hide();
        $('.btn-loading').show();
        $('#preloader').show();
        
        // Get form data
        var formData = new FormData(this);
        
        // Debug: Log form data
        console.log('Form data being sent:');
        for (let [key, value] of formData.entries()) {
            console.log(key + ': ' + value);
        }
        
        $.ajax({
            url: '{{ route("deposit.submit") }}',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                'Accept': 'application/json'
            },
            beforeSend: function() {
                console.log('AJAX request started');
            },
            success: function(response) {
                console.log('Success response:', response);
                
                if (response.success) {
                    // Show success toast
                    showSuccessToast('✅ ' + response.message);
                    
                    // Reset form
                    $('#depositForm')[0].reset();
                    $('#payment-details-container').empty();
                    $('#payment_method').val('').trigger('change');
                    
                    // Show deposit details toast
                    setTimeout(function() {
                        showInfoToast('📋 Deposit ID: ' + response.deposit.reference);
                    }, 1000);
                    
                    // Scroll to top
                    $('html, body').animate({ scrollTop: 0 }, 500);
                } else {
                    showErrorToast('❌ ' + (response.message || 'An error occurred'));
                }
            },
            error: function(xhr, status, error) {
                console.log('AJAX Error:', {
                    status: xhr.status,
                    statusText: xhr.statusText,
                    responseText: xhr.responseText,
                    error: error
                });
                
                var response = xhr.responseJSON;
                
                if (xhr.status === 422 && response && response.errors) {
                    // Display validation errors
                    $.each(response.errors, function(field, messages) {
                        var input = $('[name="' + field + '"]');
                        input.addClass('is-invalid');
                        input.siblings('.invalid-feedback').text(messages[0]);
                    });
                    
                    showErrorToast('❌ Please correct the errors in the form');
                    showWarningToast('⚠️ Please check the highlighted fields');
                } else if (xhr.status === 419) {
                    // CSRF token mismatch
                    showErrorToast('❌ Session expired. Please refresh the page and try again.');
                } else if (xhr.status === 500) {
                    showErrorToast('❌ Server error. Please try again later.');
                } else {
                    // Show general error
                    var message = response && response.message ? response.message : 'An error occurred while processing your deposit request.';
                    showErrorToast('❌ ' + message);
                }
            },
            complete: function() {
                console.log('AJAX request completed');
                
                // Hide loading state
                $('#depositBtn').prop('disabled', false);
                $('.btn-text').show();
                $('.btn-loading').hide();
                $('#preloader').hide();
            }
        });
    });
    
    // Form validation function
    function validateForm() {
        let isValid = true;
        
        // Check amount
        const amount = parseFloat($('#amount').val());
        if (!amount || amount < 10) {
            $('#amount').addClass('is-invalid');
            $('#amount').siblings('.invalid-feedback').text('Amount must be at least $10.00');
            isValid = false;
        }
        
        // Check payment method
        if (!$('#payment_method').val()) {
            $('#payment_method').addClass('is-invalid');
            $('#payment_method').siblings('.invalid-feedback').text('Please select a payment method');
            isValid = false;
        }
        
        // Check terms
        if (!$('#terms').is(':checked')) {
            $('#terms').addClass('is-invalid');
            $('#terms').siblings('.invalid-feedback').text('You must agree to the terms and conditions');
            isValid = false;
        }
        
        return isValid;
    }
    
    // Clear validation errors on input change
    $('#amount, #payment_method, #comment, #description').on('change input', function() {
        $(this).removeClass('is-invalid');
        $(this).siblings('.invalid-feedback').text('');
    });
    
    $('#terms').on('change', function() {
        $(this).removeClass('is-invalid');
        $(this).siblings('.invalid-feedback').text('');
    });
            
            let paymentMethods = [];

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

            function showInfoToast(message) {
                Toastify({
                    text: message,
                    duration: 4000,
                    close: true,
                    gravity: "top",
                    position: "right",
                    className: "info",
                    stopOnFocus: true,
                    onClick: function(){}
                }).showToast();
            }

            // Load payment methods on page load
            function loadPaymentMethods() {
                $.ajax({
                    url: '{{ route("payment-methods.get") }}', 
                    type: 'GET',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        if (response.success) {
                            paymentMethods = response.data;
                            populatePaymentMethodSelect();
                        } else {
                            showErrorToast('❌ Failed to load payment methods');
                            $('#payment_method').html('<option value="" disabled selected>Failed to load payment methods</option>');
                        }
                    },
                    error: function(xhr) {
                        console.error('Error loading payment methods:', xhr);
                        showErrorToast('❌ Error loading payment methods');
                        $('#payment_method').html('<option value="" disabled selected>Error loading payment methods</option>');
                    }
                });
            }

            // Populate payment method select dropdown
            function populatePaymentMethodSelect() {
                const select = $('#payment_method');
                select.empty();
                select.append('<option value="" disabled selected>Select payment method</option>');

                paymentMethods.forEach(function(method) {
                    // Use the name from database if available, otherwise use type
                    const optionText = method.name || getPaymentMethodDisplayName(method.type);
                    select.append(`<option value="${method.id}">${optionText}</option>`);
                });
            }

            // Get display name for payment method type
            function getPaymentMethodDisplayName(type) {
                const displayNames = {
                    'bank_transfer': 'Bank Transfer',
                    'usdt': 'USDT (ERC20)',
                    'ethereum': 'Ethereum',
                    'bitcoin': 'Bitcoin',
                    'litecoin': 'Litecoin',
                    'paypal': 'PayPal',
                    'stripe': 'Credit/Debit Card'
                };
                return displayNames[type] || type.charAt(0).toUpperCase() + type.slice(1);
            }

            // Get icon for payment method type
            function getPaymentMethodIcon(type) {
                const icons = {
                    'bank_transfer': 'fas fa-university',
                    'usdt': 'fab fa-bitcoin',
                    'ethereum': 'fab fa-ethereum',
                    'bitcoin': 'fab fa-bitcoin',
                    'litecoin': 'fab fa-bitcoin',
                    'paypal': 'fab fa-paypal',
                    'stripe': 'fas fa-credit-card'
                };
                return icons[type] || 'fas fa-money-bill';
            }

            // Handle payment method selection
            $('#payment_method').on('change', function() {
                const methodId = $(this).val();
                const method = paymentMethods.find(m => m.id == methodId);

                // Clear previous details
                $('#payment-details-container').empty();

                if (method) {
                    displayPaymentMethodDetails(method);
                    showInfoToast('💡 Payment method selected: ' + getPaymentMethodDisplayName(method.type));
                }
            });

            // Display payment method details
            function displayPaymentMethodDetails(method) {
                const container = $('#payment-details-container');
                const details = method.details;
                const type = method.type;
                const icon = getPaymentMethodIcon(type);
                const displayName = method.name || getPaymentMethodDisplayName(type);

                let detailsHtml = `
                    <div class="info-section" style="display: block;">
                        <div class="payment-details">
                            <h5><i class="${icon} me-2"></i>${displayName}</h5>
                `;

                // Handle different payment method types
                if (type === 'bank_transfer') {
                    detailsHtml += `
                        ${details.account_name ? `
                        <div class="detail-row">
                            <strong>Account Name:</strong>
                            <span>${details.account_name}</span>
                        </div>` : ''}
                        ${details.account_number ? `
                        <div class="detail-row">
                            <strong>Account Number:</strong>
                            <span>${details.account_number}</span>
                        </div>` : ''}
                        ${details.bank_name ? `
                        <div class="detail-row">
                            <strong>Bank Name:</strong>
                            <span>${details.bank_name}</span>
                        </div>` : ''}
                        ${details.routing_number ? `
                        <div class="detail-row">
                            <strong>Routing Number:</strong>
                            <span>${details.routing_number}</span>
                        </div>` : ''}
                        ${details.swift_code ? `
                        <div class="detail-row">
                            <strong>SWIFT Code:</strong>
                            <span>${details.swift_code}</span>
                        </div>` : ''}
                        ${details.iban ? `
                        <div class="detail-row">
                            <strong>IBAN:</strong>
                            <span>${details.iban}</span>
                        </div>` : ''}
                    `;
                } else if (['usdt', 'ethereum', 'bitcoin', 'litecoin', 'dogecoin', 'bnb'].includes(type)) {
                    // Crypto wallets
                    const walletAddress = details.wallet_address || details.address;
                    const network = details.network || 'N/A';

                    if (walletAddress) {
                        detailsHtml += `
                            ${network !== 'N/A' ? `
                            <div class="detail-row">
                                <strong>Network:</strong>
                                <span>${network}</span>
                            </div>` : ''}
                            <div class="detail-row">
                                <strong>Wallet Address:</strong>
                            </div>
                            <div class="copy-container">
                                <input type="text" id="cryptoAddress_${method.id}" value="${walletAddress}"
                                       class="copy-input" readonly>
                                <button type="button" onclick="copyToClipboard('cryptoAddress_${method.id}', '${displayName}')" class="copy-btn">
                                    <i class="fas fa-copy me-1"></i>Copy
                                </button>
                            </div>
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <strong>Important:</strong> Only send ${displayName.split(' ')[0]} to this address. Sending other tokens may result in permanent loss.
                            </div>
                        `;
                    }
                } else if (type === 'paypal') {
                    detailsHtml += `
                        ${details.email ? `
                        <div class="detail-row">
                            <strong>PayPal Email:</strong>
                            <span>${details.email}</span>
                        </div>` : ''}
                        ${details.merchant_id ? `
                        <div class="detail-row">
                            <strong>Merchant ID:</strong>
                            <span>${details.merchant_id}</span>
                        </div>` : ''}
                    `;
                } else {
                    // Generic details display for any other payment method
                    Object.keys(details).forEach(key => {
                        if (details[key] && key !== 'wallet_address' && key !== 'address') {
                            const displayKey = key.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase());
                            detailsHtml += `
                                <div class="detail-row">
                                    <strong>${displayKey}:</strong>
                                    <span>${details[key]}</span>
                                </div>
                            `;
                        }
                    });

                    // Handle wallet address separately for copying
                    if (details.wallet_address || details.address) {
                        const walletAddress = details.wallet_address || details.address;
                        detailsHtml += `
                            <div class="detail-row">
                                <strong>Address:</strong>
                            </div>
                            <div class="copy-container">
                                <input type="text" id="address_${method.id}" value="${walletAddress}"
                                       class="copy-input" readonly>
                                <button type="button" onclick="copyToClipboard('address_${method.id}', '${displayName}')" class="copy-btn">
                                    <i class="fas fa-copy me-1"></i>Copy
                                </button>
                            </div>
                        `;
                    }
                }

                detailsHtml += `
                        </div>
                        <div class="alert alert-info mt-3">
                            <i class="fas fa-info-circle me-2"></i>
                            Please include your username <strong>{{ Auth::user()->username }}</strong> in the transfer reference or transaction memo.
                        </div>
                    </div>
                `;

                container.html(detailsHtml);
            }

            // Handle form submission
            // $('#depositForm').on('submit', function(e) {
            //     e.preventDefault();

            //     // Clear previous errors
            //     $('.form-control').removeClass('is-invalid');
            //     $('.invalid-feedback').text('');

            //     // Show loading state
            //     $('#depositBtn').prop('disabled', true);
            //     $('.btn-text').hide();
            //     $('.btn-loading').show();
            //     $('#preloader').show();

            //     // Get form data
            //     var formData = new FormData(this);

            //     $.ajax({
            //         url: '{{ route("deposit.submit") }}',
            //         type: 'POST',
            //         data: formData,
            //         processData: false,
            //         contentType: false,
            //         headers: {
            //             'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            //         },
            //         success: function(response) {
            //             if (response.success) {
            //                 // Show success toast
            //                 showSuccessToast('✅ ' + response.message);

            //                 // Reset form
            //                 $('#depositForm')[0].reset();
            //                 $('#payment-details-container').empty();

            //                 // Show deposit details toast
            //                 setTimeout(function() {
            //                     showInfoToast('📋 Deposit ID: ' + response.deposit.reference);
            //                 }, 1000);

            //                 // Scroll to top
            //                 $('html, body').animate({ scrollTop: 0 }, 500);
            //             }
            //         },
            //         error: function(xhr) {
            //             var response = xhr.responseJSON;

            //             if (response && response.errors) {
            //                 // Display validation errors
            //                 $.each(response.errors, function(field, messages) {
            //                     var input = $('[name="' + field + '"]');
            //                     input.addClass('is-invalid');
            //                     input.siblings('.invalid-feedback').text(messages[0]);
            //                 });

            //                 showErrorToast('❌ Please correct the errors in the form');
            //                 showWarningToast('⚠️ Please check the highlighted fields');
            //             } else {
            //                 // Show general error
            //                 var message = response && response.message ? response.message : 'An error occurred while processing your deposit request.';
            //                 showErrorToast('❌ ' + message);
            //             }
            //         },
            //         complete: function() {
            //             // Hide loading state
            //             $('#depositBtn').prop('disabled', false);
            //             $('.btn-text').show();
            //             $('.btn-loading').hide();
            //             $('#preloader').hide();
            //         }
            //     });
            // });

            // Load payment methods when page loads
            loadPaymentMethods();

            // Welcome toast
            setTimeout(function() {
                showInfoToast("💰 Ready to fund your account? Complete the form below!");
            }, 1000);
        });

        // Copy to clipboard function
        function copyToClipboard(elementId, currency) {
            const element = document.getElementById(elementId);
            element.select();
            element.setSelectionRange(0, 99999);

            try {
                document.execCommand("copy");
                Toastify({
                    text: "📋 " + currency + " address copied to clipboard!",
                    duration: 3000,
                    close: true,
                    gravity: "top",
                    position: "right",
                    className: "success",
                    stopOnFocus: true
                }).showToast();
            } catch (err) {
                Toastify({
                    text: "❌ Failed to copy address",
                    duration: 3000,
                    close: true,
                    gravity: "top",
                    position: "right",
                    className: "error",
                    stopOnFocus: true
                }).showToast();
            }
        }
    </script>
@endsection
