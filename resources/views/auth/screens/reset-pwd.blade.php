@extends('auth.layout.app')
@section('auth')
    <input type="checkbox" id="flip">
        {{-- <div class="cover">
            <div class="front">
                <img src="{{ asset('auth/img/reset-img.jpg') }}" alt="">
                <div class="text">
                <span class="text-1">Reset Your Password <br> Securely</span>
                <span class="text-2">Create a strong new password for your account</span>
                </div>
            </div>

            <div class="back">
                <img class="backImg" src="{{ asset('auth/img/security-img.jpg') }}" alt="">
                <div class="text">
                <span class="text-1">Your Security <br> Matters</span>
                <span class="text-2">Choose a strong, unique password</span>
                </div>
            </div>
        </div> --}}
<div class="cover">
            <div class="front">
                <img src="{{ asset('auth/img/login-img.jpg') }}" alt="">
                <div class="text">
                             <span class="text-1">Reset Your Password <br> Securely</span>
                <span class="text-2">Create a strong new password for your account</span>
                </div>
            </div>

            <div class="back">
                <img class="backImg" src="{{ asset('auth/img/signup-img.jpg') }}" alt="">
                <div class="text">
                 <span class="text-1">Your Security <br> Matters</span>
                <span class="text-2">Choose a strong, unique password</span>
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
                            <h2 class="mb-2">Reset <span>Password</span></h2>
                            <p>Enter your new password below to regain access to your <a href="/">AlphaFolio X</a> account</p>
                        </div>
                        <form action="#" id="reset-password-form">
                            @csrf()
                            <input type="hidden" name="token" value="{{ $token }}">
                            <input type="hidden" name="email" value="{{ $email }}">

                            <div class="input-boxes">
                            <div class="input-box">
                                <i class="fa fa-lock"></i>
                                <input type="password" name="password" placeholder="Enter new password" required>
                                <span class="password-toggle" onclick="togglePassword('password')">
                                    <i class="fa fa-eye" id="togglePassword"></i>
                                </span>
                            </div>
                            <div class="input-box">
                                <i class="fa fa-lock"></i>
                                <input type="password" name="password_confirmation" placeholder="Confirm new password" required>
                                <span class="password-toggle" onclick="togglePassword('password_confirmation')">
                                    <i class="fa fa-eye" id="togglePasswordConfirm"></i>
                                </span>
                            </div>

                            <!-- Password Strength Indicator -->
                            <div class="password-strength">
                                <div class="strength-meter">
                                    <div class="strength-meter-fill" id="strength-meter-fill"></div>
                                </div>
                                <div class="strength-text" id="strength-text">Password strength: Weak</div>
                            </div>

                            <!-- Password Requirements -->
                            <div class="password-requirements">
                                <div class="requirement" id="length-req">
                                    <i class="fa fa-times"></i> At least 8 characters
                                </div>
                                <div class="requirement" id="uppercase-req">
                                    <i class="fa fa-times"></i> One uppercase letter
                                </div>
                                <div class="requirement" id="lowercase-req">
                                    <i class="fa fa-times"></i> One lowercase letter
                                </div>
                                <div class="requirement" id="number-req">
                                    <i class="fa fa-times"></i> One number
                                </div>
                            </div>

                            <div class="button input-box">
                                <input type="submit" value="Reset Password">
                            </div>
                            <div class="text sign-up-text">
                                Remember your password? <a href="/sign-in">Back to Login</a>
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
    const resetForm = $('#reset-password-form');
    const passwordInput = $('input[name="password"]');
    const confirmPasswordInput = $('input[name="password_confirmation"]');
    const submitBtn = $('input[type="submit"]');

    // Create spinner element
    const spinner = $('<div class="reset-spinner"></div>');

    // Add styles
    $('<style>')
        .prop('type', 'text/css')
        .html(`
            .reset-spinner {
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

            .reset-alert {
                padding: 12px 15px;
                margin: 15px 0;
                border-radius: 6px;
                font-size: 14px;
                display: none;
            }

            .reset-alert.success {
                background: #d4edda;
                color: #155724;
                border: 1px solid #c3e6cb;
            }

            .reset-alert.error {
                background: #f8d7da;
                color: #721c24;
                border: 1px solid #f5c6cb;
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

            .password-toggle {
                position: absolute;
                right: 15px;
                top: 50%;
                transform: translateY(-50%);
                cursor: pointer;
                color: #666;
                z-index: 10;
            }

            .password-toggle:hover {
                color: #333;
            }

            .input-box {
                position: relative;
            }

            .password-strength {
                margin: 15px 0;
            }

            .strength-meter {
                width: 100%;
                height: 6px;
                background: #e0e0e0;
                border-radius: 3px;
                overflow: hidden;
                margin-bottom: 8px;
            }

            .strength-meter-fill {
                height: 100%;
                width: 0%;
                transition: all 0.3s ease;
                border-radius: 3px;
            }

            .strength-text {
                font-size: 12px;
                color: #666;
                text-align: center;
            }

            .password-requirements {
                background: #f8f9fa;
                padding: 15px;
                border-radius: 8px;
                margin: 15px 0;
            }

            .requirement {
                font-size: 12px;
                margin: 5px 0;
                display: flex;
                align-items: center;
            }

            .requirement i {
                margin-right: 8px;
                width: 12px;
            }

            .requirement.valid {
                color: #28a745;
            }

            .requirement.valid i:before {
                content: "\\f00c";
            }

            .requirement.invalid {
                color: #dc3545;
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
    resetForm.prepend('<div id="reset-alert" class="reset-alert"></div>');
    $('.input-box').each(function() {
        if ($(this).find('input[type="password"]').length > 0) {
            $(this).append('<div class="error-message"></div>');
        }
    });

    // Add spinner to submit button container
    $('.button.input-box').append(spinner);

    // Password strength checking
    passwordInput.on('input', function() {
        checkPasswordStrength($(this).val());
        clearFieldError($(this));
    });

    // Form submission handler
    resetForm.on('submit', function(e) {
        e.preventDefault();

        if (validateForm()) {
            submitPasswordReset();
        }
    });

    // Real-time validation
    confirmPasswordInput.on('blur', function() {
        validatePasswordConfirmation();
    });

    // Clear errors on input
    confirmPasswordInput.on('input', function() {
        clearFieldError($(this));
    });

    // Validation functions
    function validateForm() {
        let isValid = true;
        clearAllErrors();

        if (!validatePassword()) isValid = false;
        if (!validatePasswordConfirmation()) isValid = false;

        return isValid;
    }

    function validatePassword() {
        const password = passwordInput.val();

        if (!password) {
            showFieldError(passwordInput, 'Password is required');
            return false;
        }

        if (password.length < 8) {
            showFieldError(passwordInput, 'Password must be at least 8 characters long');
            return false;
        }

        clearFieldError(passwordInput);
        return true;
    }

    function validatePasswordConfirmation() {
        const password = passwordInput.val();
        const confirmPassword = confirmPasswordInput.val();

        if (!confirmPassword) {
            showFieldError(confirmPasswordInput, 'Password confirmation is required');
            return false;
        }

        if (password !== confirmPassword) {
            showFieldError(confirmPasswordInput, 'Passwords do not match');
            return false;
        }

        clearFieldError(confirmPasswordInput);
        return true;
    }

    // Password strength checker
    function checkPasswordStrength(password) {
        const requirements = {
            length: password.length >= 8,
            uppercase: /[A-Z]/.test(password),
            lowercase: /[a-z]/.test(password),
            number: /\d/.test(password)
        };

        // Update requirement indicators
        updateRequirement('length-req', requirements.length);
        updateRequirement('uppercase-req', requirements.uppercase);
        updateRequirement('lowercase-req', requirements.lowercase);
        updateRequirement('number-req', requirements.number);

        // Calculate strength
        const score = Object.values(requirements).filter(Boolean).length;
        updateStrengthMeter(score);
    }

    function updateRequirement(id, isValid) {
        const element = $('#' + id);
        if (isValid) {
            element.removeClass('invalid').addClass('valid');
        } else {
            element.removeClass('valid').addClass('invalid');
        }
    }

    function updateStrengthMeter(score) {
        const fillElement = $('#strength-meter-fill');
        const textElement = $('#strength-text');

        let width, color, text;

        switch(score) {
            case 0:
            case 1:
                width = '25%';
                color = '#dc3545';
                text = 'Weak';
                break;
            case 2:
                width = '50%';
                color = '#ffc107';
                text = 'Fair';
                break;
            case 3:
                width = '75%';
                color = '#17a2b8';
                text = 'Good';
                break;
            case 4:
                width = '100%';
                color = '#28a745';
                text = 'Strong';
                break;
        }

        fillElement.css({
            'width': width,
            'background-color': color
        });

        textElement.text('Password strength: ' + text).css('color', color);
    }

    // Submit password reset via AJAX
    function submitPasswordReset() {
        const formData = {
            token: $('input[name="token"]').val(),
            email: $('input[name="email"]').val(),
            password: passwordInput.val(),
            password_confirmation: confirmPasswordInput.val()
        };

        // Show spinner and disable button
        showSpinner();

        $.ajax({
            url: '/reset-password',
            type: 'POST',
            data: formData,
            success: function(response) {
                hideSpinner();

                if (response.status === 200) {
                    showSuccessWithAnimation(response.message);

                    // Redirect to login after success
                    setTimeout(function() {
                        window.location.href = '/sign-in';
                    }, 3000);
                }
            },
            error: function(xhr) {
                hideSpinner();
                console.log('Reset password error:', xhr.responseJSON);

                if (xhr.status === 422) {
                    // Validation errors
                    const errors = xhr.responseJSON.errors;
                    handleValidationErrors(errors);
                    const firstErrorMessage = getFirstErrorMessage(errors);
                    showAlert('error', firstErrorMessage || 'Please correct the errors below');

                } else if (xhr.status === 400) {
                    // Invalid or expired token
                    const message = xhr.responseJSON?.message || 'Reset link has expired or is invalid';
                    showAlert('error', message);

                    setTimeout(function() {
                        window.location.href = '/sign-in';
                    }, 3000);

                } else if (xhr.status === 404) {
                    // User not found
                    const message = xhr.responseJSON?.message || 'User not found';
                    showAlert('error', message);

                } else if (xhr.status === 500) {
                    const errorMessage = xhr.responseJSON?.message || 'Failed to reset password. Please try again.';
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
        submitBtn.val('Resetting...').prop('disabled', true);
    }

    function hideSpinner() {
        spinner.hide();
        submitBtn.val('Reset Password').prop('disabled', false);
    }

    function showAlert(type, message) {
        const alert = $('#reset-alert');
        alert.removeClass('success error')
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
                <h3 style="color: #4caf50; margin: 10px 0;">Password Reset Successfully!</h3>
                <p style="color: #666; margin: 0;">${message}</p>
                <p style="color: #999; font-size: 12px; margin-top: 10px;">Redirecting to login page...</p>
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
        $('#reset-alert').hide();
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

    // Handle browser back button 
    window.addEventListener('pageshow', function(event) {
        if (event.persisted) {
            hideSpinner();
        }
    });
});

// Password toggle function
function togglePassword(fieldName) {
    const input = $(`input[name="${fieldName}"]`);
    const icon = fieldName === 'password' ? $('#togglePassword') : $('#togglePasswordConfirm');

    if (input.attr('type') === 'password') {
        input.attr('type', 'text');
        icon.removeClass('fa-eye').addClass('fa-eye-slash');
    } else {
        input.attr('type', 'password');
        icon.removeClass('fa-eye-slash').addClass('fa-eye');
    }
}
        </script>
@endsection
