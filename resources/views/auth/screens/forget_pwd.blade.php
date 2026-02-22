@extends('auth.layout.app')
@push('styles')
<meta name="csrf-token" content="{{ csrf_token() }}">
@endpush

@section('auth')

    <input type="checkbox" id="flip">

 <div class="cover">
            <div class="front">
                <img src="{{ asset('auth/img/login-img.jpg') }}" alt="">
                <div class="text">
              <span class="text-1">Forgot Your Password? <br> No Problem!</span>
                <span class="text-2">We'll help you reset it quickly and securely</span>
                </div>
            </div>

            <div class="back">
                <img class="backImg" src="{{ asset('auth/img/signup-img.jpg') }}" alt="">
                <div class="text">
                 <span class="text-1">Reset Your Password <br> Securely</span>
                <span class="text-2">Enter your new password</span>
                </div>
            </div>
        </div>
        <div class="forms">
            <div class="form-content">
                <div class="login-form">
                        <div>
                            <a href="/" class="site-logo">
                                <img src="{{ asset('auth/img/logo.png') }}" alt="">
                            </a>
                            <h2 class="mb-2">Forgot <span>Password</span></h2>
                            <p>Enter your email address and we'll send you a link to reset your password for your <a href="/">AlphaFolio X</a> account</p>
                        </div>
                        <form action="#" id="forgot-password-form">
                            @csrf()
                            <div class="input-boxes">
                            <div class="input-box">
                                <i class="fa fa-envelope"></i>
                                <input type="email" name="email" placeholder="Enter your email address" required>
                            </div>
                            <div class="button input-box">
                                <input type="submit" value="Send Reset Link">
                            </div>
                            <div class="text sign-up-text">
                                Remember your password? <a href="/sign-in">Back to Login</a>
                            </div>
                            <div class="text sign-up-text">
                                Don't have an account? <a href="/registration">Sign Up Now</a>
                            </div>
                            </div>
                        </form>
                </div>
            </div>
        </div>
        <script>
            $(document).ready(function() {
    // CSRF Token setup for AJAX
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    // Form elements
    const forgotForm = $('#forgot-password-form');
    const emailInput = $('input[name="email"]');
    const submitBtn = $('input[type="submit"]');

    // Create spinner element
    const spinner = $('<div class="forgot-spinner"></div>');

    // Add spinner styles
    $('<style>')
        .prop('type', 'text/css')
        .html(`
            .forgot-spinner {
                display: none;
                width: 20px;
                height: 20px;
                border: 2px solid #ffffff;
                border-top: 2px solid transparent;
                border-radius: 50%;
                animation: spin 1s linear infinite;
                margin-left: 10px;
                position: absolute;
                right: 15px;
                top: 50%;
                transform: translateY(-50%);
            }

            @keyframes spin {
                0% { transform: translateY(-50%) rotate(0deg); }
                100% { transform: translateY(-50%) rotate(360deg); }
            }

            .forgot-alert {
                padding: 12px 15px;
                margin: 15px 0;
                border-radius: 6px;
                font-size: 14px;
                display: none;
            }

            .forgot-alert.success {
                background: #d4edda;
                color: #155724;
                border: 1px solid #c3e6cb;
            }

            .forgot-alert.error {
                background: #f8d7da;
                color: #721c24;
                border: 1px solid #f5c6cb;
            }

            .forgot-alert.info {
                background: #d1ecf1;
                color: #0c5460;
                border: 1px solid #bee5eb;
            }

            .input-box.error input {
                border-color: #dc3545 !important;
                box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
            }

            .error-message {
                color: #dc3545;
                font-size: 12px;
                margin-top: 5px;
                display: none;
            }

            .button.input-box {
                position: relative;
            }

            .success-animation {
                text-align: center;
                padding: 20px;
            }

            .checkmark {
                width: 60px;
                height: 60px;
                border-radius: 50%;
                display: block;
                stroke-width: 2;
                stroke: #4caf50;
                stroke-miterlimit: 10;
                margin: 10px auto;
                box-shadow: inset 0px 0px 0px #4caf50;
                animation: fill .4s ease-in-out .4s forwards, scale .3s ease-in-out .9s both;
            }

            .checkmark__circle {
                stroke-dasharray: 166;
                stroke-dashoffset: 166;
                stroke-width: 2;
                stroke-miterlimit: 10;
                stroke: #4caf50;
                fill: none;
                animation: stroke .6s cubic-bezier(0.65, 0, 0.45, 1) forwards;
            }

            .checkmark__check {
                transform-origin: 50% 50%;
                stroke-dasharray: 48;
                stroke-dashoffset: 48;
                animation: stroke .3s cubic-bezier(0.65, 0, 0.45, 1) .8s forwards;
            }

            @keyframes stroke {
                100% {
                    stroke-dashoffset: 0;
                }
            }

            @keyframes scale {
                0%, 100% {
                    transform: none;
                }
                50% {
                    transform: scale3d(1.1, 1.1, 1);
                }
            }

            @keyframes fill {
                100% {
                    box-shadow: inset 0px 0px 0px 30px #4caf50;
                }
            }
        `)
        .appendTo('head');

    // Add alert container and error message divs
    forgotForm.prepend('<div id="forgot-alert" class="forgot-alert"></div>');
    $('.input-box').each(function() {
        if ($(this).find('input[type="email"]').length > 0) {
            $(this).append('<div class="error-message"></div>');
        }
    });

    // Add spinner to submit button container
    $('.button.input-box').append(spinner);

    // Form submission handler
    forgotForm.on('submit', function(e) {
        e.preventDefault();

        if (validateForm()) {
            submitForgotPassword();
        }
    });

    // Real-time validation
    emailInput.on('blur', function() {
        validateEmail();
    });

    // Clear errors on input
    emailInput.on('input', function() {
        clearFieldError($(this));
    });

    // Validation functions
    function validateForm() {
        clearAllErrors();
        return validateEmail();
    }

    function validateEmail() {
        const email = emailInput.val().trim();

        if (!email) {
            showFieldError(emailInput, 'Email is required');
            return false;
        }

        if (!isValidEmail(email)) {
            showFieldError(emailInput, 'Please enter a valid email address');
            return false;
        }

        clearFieldError(emailInput);
        return true;
    }

    // Submit forgot password via AJAX
    function submitForgotPassword() {
        const formData = {
            email: emailInput.val().trim()
        };

        // Show spinner and disable button
        showSpinner();

        $.ajax({
            url: '/forgot-password',
            type: 'POST',
            data: formData,
            success: function(response) {
                hideSpinner();

                if (response.status === 200) {
                    showSuccessWithAnimation(response.message);

                    // Optionally redirect after showing success
                    setTimeout(function() {
                        window.location.href = '/sign-in';
                    }, 5000);
                }
            },
            error: function(xhr) {
                hideSpinner();
                console.log('Forgot password error:', xhr.responseJSON);

                if (xhr.status === 422) {
                    // Validation errors
                    const errors = xhr.responseJSON.errors;
                    handleValidationErrors(errors);
                    const firstErrorMessage = getFirstErrorMessage(errors);
                    showAlert('error', firstErrorMessage || 'Please correct the errors below');

                } else if (xhr.status === 404) {
                    // Email not found
                    const message = xhr.responseJSON?.message || 'Email address not found';
                    showAlert('error', message);

                } else if (xhr.status === 429) {
                    // Too many requests
                    const message = xhr.responseJSON?.message || 'Too many requests. Please try again later.';
                    showAlert('error', message);

                } else if (xhr.status === 500) {
                    const errorMessage = xhr.responseJSON?.message || 'Failed to send reset link. Please try again.';
                    showAlert('error', errorMessage);

                } else {
                    showAlert('error', 'An unexpected error occurred. Please try again.');
                }
            }
        });
    }

    // Helper functions
    function showSpinner() {
        spinner.show();
        submitBtn.val('Sending...').prop('disabled', true);
    }

    function hideSpinner() {
        spinner.hide();
        submitBtn.val('Send Reset Link').prop('disabled', false);
    }

    function showAlert(type, message) {
        const alert = $('#forgot-alert');
        alert.removeClass('success error info')
             .addClass(type)
             .html(message)
             .show();

        // Auto-hide after 8 seconds
        setTimeout(function() {
            alert.fadeOut();
        }, 8000);

        // Scroll to top to show alert
        $('html, body').animate({ scrollTop: 0 }, 300);
    }

    function showSuccessWithAnimation(message) {
        const successHtml = `
            <div class="success-animation">
                <svg class="checkmark" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 52 52">
                    <circle class="checkmark__circle" cx="26" cy="26" r="25" fill="none"/>
                    <path class="checkmark__check" fill="none" d="l-4.54545 5.68182L21 12.2727"/>
                </svg>
                <h3 style="color: #4caf50; margin: 10px 0;">Reset Link Sent!</h3>
                <p style="color: #666; margin: 0;">${message}</p>
                <p style="color: #999; font-size: 12px; margin-top: 10px;">Redirecting to login page in a few seconds...</p>
            </div>
        `;

        showAlert('success', successHtml);
    }

    function showFieldError(input, message) {
        const inputBox = input.closest('.input-box');
        inputBox.addClass('error');
        inputBox.find('.error-message').text(message).show();
    }

    function clearFieldError(input) {
        const inputBox = input.closest('.input-box');
        inputBox.removeClass('error');
        inputBox.find('.error-message').hide();
    }

    function clearAllErrors() {
        $('.input-box').removeClass('error');
        $('.error-message').hide();
        $('#forgot-alert').hide();
    }

    function handleValidationErrors(errors) {
        $.each(errors, function(field, messages) {
            const input = $(`input[name="${field}"]`);
            if (input.length) {
                showFieldError(input, messages[0]);
            }
        });
    } 

    function getFirstErrorMessage(errors) {
        for (let field in errors) {
            if (errors[field] && errors[field].length > 0) {
                return errors[field][0];
            }
        }
        return null;
    }

    function isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }

    // Handle browser back button
    window.addEventListener('pageshow', function(event) {
        if (event.persisted) {
            hideSpinner();
        }
    });
});
        </script>
@endsection
