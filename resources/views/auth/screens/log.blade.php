@extends('auth.layout.app')
@section('auth')
<style>
    CSS Code

.password-container {
      position: relative;
      width: 300px;
      margin: auto;
    }

    input[type="password"],
    input[type="text"] {
      width: 100%;
      padding: 12px 40px 12px 12px;
      font-size: 16px;
      border: 1px solid #ccc;
      border-radius: 6px;
      box-sizing: border-box;
    }

    .toggle-password {
      position: absolute;
      top: 50%;
      right: 10px;
      transform: translateY(-50%);
      cursor: pointer;
      user-select: none;
      font-size: 16px;
      color: #666;
    }

    .toggle-password:hover {
      color: #000;
    }
</style>
    <input type="checkbox" id="flip">
        <div class="cover">
            <div class="front">
                <img src="{{ asset('auth/img/login-img.jpg') }}" alt="">
                <div class="text">
                <span class="text-1">Hello! We’re glad <br> to have you back</span>
                <span class="text-2">The easiest way to buy and sell Crypto</span>
                </div>
            </div>

            <div class="back">
                <img class="backImg" src="{{ asset('auth/img/signup-img.jpg') }}" alt="">
                <div class="text">
                <span class="text-1">Hello! Create your <br> Account Today</span>
                <span class="text-2">Let's get started</span>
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
                            <h2 class="mb-2">Member <span>Login</span></h2>
                            <p>Log In to pick up from where you stopped in your <a href="/">AlphaFolio X</a> dashboard</p>
                        </div>
                        <form action="#">
                            @csrf()
                            <div class="input-boxes">
                            <div class="input-box">
                                <i class="fa fa-envelope"></i>
                                <input type="text" placeholder="Enter your email" required>
                            </div>
                            <!--<div class="input-box password-container">-->
                            <!--    <i class="fa fa-lock"></i>-->
                            <!--    <input type="password" placeholder="Enter your password" required>-->
                            <!--      <i class="fa fa-eye toggle-password" id="togglePassword"></i>-->

                            <!--</div>-->
                            <div class="input-box password-container">
                                <i class="fa fa-lock"></i>
                                <input type="password" id="password" placeholder="Enter your password" required>
                                <i class="fa fa-eye toggle-password" id="togglePassword"></i>
</div>
                            <div class="text"><a href="/forgot-password">Forgot password?</a></div>
                            <div class="button input-box">
                                <input type="submit" value="Login">
                            </div>
                            <div class="text sign-up-text">Don't have an account? <a href="/registration"> Sign Up Now</a></div>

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
    const loginForm = $('.login-form form');
    const emailInput = $('input[placeholder="Enter your email"]');
    const passwordInput = $('input[placeholder="Enter your password"]');
    const submitBtn = $('input[type="submit"]');

    // Add name attributes to inputs
    emailInput.attr('name', 'email');
    passwordInput.attr('name', 'password');

    // Create spinner element
    const spinner = $('<div class="login-spinner"></div>');

    // Add spinner styles
    $('<style>')
        .prop('type', 'text/css')
        .html(`
            .login-spinner {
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

            .login-alert {
                padding: 12px 15px;
                margin: 15px 0;
                border-radius: 6px;
                font-size: 14px;
                display: none;
            }

            .login-alert.success {
                background: #d4edda;
                color: #155724;
                border: 1px solid #c3e6cb;
            }

            .login-alert.error {
                background: #f8d7da;
                color: #721c24;
                border: 1px solid #f5c6cb;
            }

            .login-alert.warning {
                background: #fff3cd;
                color: #856404;
                border: 1px solid #ffeaa7;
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
        `)
        .appendTo('head');

    // Add alert container and error message divs
    loginForm.prepend('<div id="login-alert" class="login-alert"></div>');
    $('.input-box').each(function() {
        if ($(this).find('input[type="text"], input[type="password"]').length > 0) {
            $(this).append('<div class="error-message"></div>');
        }
    });

    // Add spinner to submit button container
    $('.button.input-box').append(spinner);

    // Form submission handler
    loginForm.on('submit', function(e) {
        e.preventDefault();

        if (validateForm()) {
            submitLogin();
        }
    });

    // Real-time validation
    emailInput.on('blur', function() {
        validateEmail();
    });

    passwordInput.on('blur', function() {
        validatePassword();
    });

    // Clear errors on input
    emailInput.on('input', function() {
        clearFieldError($(this));
    });

    passwordInput.on('input', function() {
        clearFieldError($(this));
    });

    // Validation functions
    function validateForm() {
        let isValid = true;
        clearAllErrors();

        if (!validateEmail()) isValid = false;
        if (!validatePassword()) isValid = false;

        return isValid;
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

    function validatePassword() {
        const password = passwordInput.val();

        if (!password) {
            showFieldError(passwordInput, 'Password is required');
            return false;
        }

        clearFieldError(passwordInput);
        return true;
    }

    // Submit login via AJAX
    function submitLogin() {
        const formData = {
            email: emailInput.val().trim(),
            password: passwordInput.val()
        };

        // Show spinner and disable button
        showSpinner();

        $.ajax({
            url: '/login', // Update this to your actual login route
            type: 'POST',
            data: formData,
            success: function(response) {
                hideSpinner();

                if (response.status === 200) {
                    showAlert('success', response.message);

                    // Store user data if needed
                    if (response.user) {
                        sessionStorage.setItem('user', JSON.stringify(response.user));
                    }
                    console.log(response.user)

                    if(response.user.role=='admin'){
                                          setTimeout(function() {
                        window.location.href = '/dashboard/admin/index'; // Update to your dashboard route
                    }, 1500);
                    }else{

                        setTimeout(function() {
                            window.location.href = '/dashboard/index'; // Update to your dashboard route
                        }, 1500);
                    }
                    // Redirect to dashboard after successful login
                }
            },
            error: function(xhr) {
                hideSpinner();
                console.log('Login error:', xhr.responseJSON);

                if (xhr.status === 422) {
                    // Validation errors
                    const errors = xhr.responseJSON.errors;
                    handleValidationErrors(errors);
                    const firstErrorMessage = getFirstErrorMessage(errors);
                    showAlert('error', firstErrorMessage || 'Please correct the errors below');
  setTimeout(function() {
                        window.location.reload()
                    }, 1000);
                } else if (xhr.status === 401) {
                    // Invalid credentials
                    const message = xhr.responseJSON?.message || 'Invalid email or password';
                    showAlert('error', message);
  setTimeout(function() {
                        window.location.reload()
                    }, 1000);
                } else if (xhr.status === 403) {
                    // Email not verified
                    const response = xhr.responseJSON;
                    showAlert('warning', response.message);
  setTimeout(function() {
                        window.location.reload()
                    }, 1000);
                    // Optionally redirect to OTP verification page
                    // if (response.user_id) {
                    //     setTimeout(function() {
                    //         window.location.href = `/verify-otp?user_id=${response.user_id}`;
                    //     }, 3000);
                    // }

                } else if (xhr.status === 500) {
                    const errorMessage = xhr.responseJSON?.message || 'Login failed. Please try again.';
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
        submitBtn.val('Logging in...').prop('disabled', true);
    }

    function hideSpinner() {
        spinner.hide();
        submitBtn.val('Login').prop('disabled', false);
    }

    function showAlert(type, message) {
        const alert = $('#login-alert');
        alert.removeClass('success error warning')
             .addClass(type)
             .text(message)
             .show();

        // Auto-hide success messages
        if (type === 'success') {
            setTimeout(function() {
                alert.fadeOut();
            }, 5000);
        }

        // Scroll to top to show alert
        $('html, body').animate({ scrollTop: 0 }, 300);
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
        $('#login-alert').hide();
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
        
        <script>
        const passwordInput = document.getElementById("password");
        const togglePassword = document.getElementById("togglePassword");
    
        togglePassword.addEventListener("click", function () {
          const isPassword = passwordInput.type === "password";
          passwordInput.type = isPassword ? "text" : "password";
          this.classList.toggle("fa-eye");
          this.classList.toggle("fa-eye-slash");
        });
</script>
        
@endsection
