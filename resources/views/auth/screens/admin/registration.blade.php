@extends('dashboard.layout.admin.app')
@section('admin')

<div class="card-body register-card-body">
    <p class="register-box-msg">Register a new membership</p>

    <!-- Alert Messages -->
    <div id="alert-container"></div>

    <form id="registerForm" method="POST">
        @csrf
        <div class="input-group mb-1">
            <div class="form-floating">
                <input id="registerFullName" name="full_name" type="text" class="form-control" value="{{ old('full_name') }}" placeholder="" required />
                <label for="registerFullName">Full Name</label>
            </div>
            <div class="input-group-text"><span class="bi bi-person"></span></div>
        </div>

        <div class="input-group mb-1">
            <div class="form-floating">
                <input id="registerEmail" name="email" type="email" class="form-control" value="{{ old('email') }}" placeholder="" required />
                <label for="registerEmail">Email</label>
            </div>
            <div class="input-group-text"><span class="bi bi-envelope"></span></div>
        </div>

        <div class="input-group mb-1">
            <div class="form-floating">
                <input id="registerPassword" name="password" type="password" class="form-control" placeholder="" required />
                <label for="registerPassword">Password</label>
            </div>
            <div class="input-group-text"><span class="bi bi-lock-fill"></span></div>
        </div>

        <div class="input-group mb-1">
            <div class="form-floating">
                <input id="registerPasswordConfirm" name="password_confirmation" type="password" class="form-control" placeholder="" required />
                <label for="registerPasswordConfirm">Confirm Password</label>
            </div>
            <div class="input-group-text"><span class="bi bi-lock-fill"></span></div>
        </div>

        <!--begin::Row-->
        <div class="row">
            <div class="col-8 d-inline-flex align-items-center">
                <div class="form-check">
                    <input class="form-check-input" name="terms" type="checkbox" value="1" id="flexCheckDefault" required />
                    <label class="form-check-label" for="flexCheckDefault">
                        I agree to the <a href="#" target="_blank">terms and conditions</a>
                    </label>
                </div>
            </div>
            <!-- /.col -->
            <div class="col-4">
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary" id="registerBtn">
                        <span class="btn-text">Register</span>
                        <span class="spinner-border spinner-border-sm d-none" role="status"></span>
                    </button>
                </div>
            </div>
            <!-- /.col -->
        </div>
        <!--end::Row-->
    </form>

    <!-- /.social-auth-links -->
    <p class="mb-0">
        <a href="{{ route('admin.login') }}" class="link-primary text-center"> I already have a membership </a>
    </p>
</div>

<!-- Preloader -->
<div id="preloader" class="preloader-overlay d-none">
    <div class="preloader-content">
        <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
        <p class="mt-2">Creating your account...</p>
    </div>
</div>

@endsection

@push('styles')
<style>
.preloader-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(255, 255, 255, 0.9);
    z-index: 9999;
    display: flex;
    justify-content: center;
    align-items: center;
}

.preloader-content {
    text-align: center;
    padding: 2rem;
    background: white;
    border-radius: 10px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
}

.alert {
    margin-bottom: 1rem;
}

.form-control.is-invalid {
    border-color: #dc3545;
}

.invalid-feedback {
    display: block;
    width: 100%;
    margin-top: 0.25rem;
    font-size: 0.875em;
    color: #dc3545;
}

.password-strength {
    margin-top: 0.25rem;
    padding: 0.5rem;
    border-radius: 0.25rem;
    font-size: 0.875em;
}

.strength-weak { background-color: #f8d7da; color: #721c24; }
.strength-medium { background-color: #fff3cd; color: #856404; }
.strength-strong { background-color: #d1e7dd; color: #0f5132; }
</style>
@endpush

@push('scripts')
<script>
$(document).ready(function() {
    // Password strength checker
    $('#registerPassword').on('input', function() {
        const password = $(this).val();
        checkPasswordStrength(password);
    });

    $('#registerForm').on('submit', function(e) {
        e.preventDefault();

        // Clear previous errors
        clearErrors();

        // Validate passwords match
        if (!validatePasswordMatch()) {
            return;
        }

        // Show preloader
        showPreloader();

        // Disable button and show spinner
        const $btn = $('#registerBtn');
        $btn.prop('disabled', true);
        $btn.find('.btn-text').text('Creating Account...');
        $btn.find('.spinner-border').removeClass('d-none');

        $.ajax({
            url: '{{ route("admin.register") }}',
            method: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    showAlert('success', response.message);
                    setTimeout(function() {
                        window.location.href = response.redirect;
                    }, 1500);
                } else {
                    showAlert('danger', response.message);
                    resetButton();
                }
            },
            error: function(xhr) {
                hidePreloader();

                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors;
                    displayValidationErrors(errors);
                    showAlert('danger', 'Please fix the validation errors.');
                } else {
                    const message = xhr.responseJSON?.message || 'An error occurred. Please try again.';
                    showAlert('danger', message);
                }
                resetButton();
            }
        });
    });

    function validatePasswordMatch() {
        const password = $('#registerPassword').val();
        const confirmPassword = $('#registerPasswordConfirm').val();

        if (password !== confirmPassword) {
            $('#registerPasswordConfirm').addClass('is-invalid');
            $('#registerPasswordConfirm').closest('.input-group').after(
                '<div class="invalid-feedback">Passwords do not match.</div>'
            );
            showAlert('danger', 'Passwords do not match.');
            return false;
        }
        return true;
    }

    function checkPasswordStrength(password) {
        const $strengthIndicator = $('#password-strength');

        if (password.length === 0) {
            $strengthIndicator.remove();
            return;
        }

        let strength = 0;
        let message = '';

        // Check password criteria
        if (password.length >= 8) strength++;
        if (/[a-z]/.test(password)) strength++;
        if (/[A-Z]/.test(password)) strength++;
        if (/[0-9]/.test(password)) strength++;
        if (/[^A-Za-z0-9]/.test(password)) strength++;

        // Determine strength level
        if (strength < 3) {
            message = 'Weak password';
            var className = 'strength-weak';
        } else if (strength < 4) {
            message = 'Medium strength password';
            var className = 'strength-medium';
        } else {
            message = 'Strong password';
            var className = 'strength-strong';
        }

        // Remove existing strength indicator
        $strengthIndicator.remove();

        // Add new strength indicator
        const strengthHtml = `<div id="password-strength" class="password-strength ${className}">${message}</div>`;
        $('#registerPassword').closest('.input-group').after(strengthHtml);
    }

    function showPreloader() {
        $('#preloader').removeClass('d-none');
    }

    function hidePreloader() {
        $('#preloader').addClass('d-none');
    }

    function resetButton() {
        const $btn = $('#registerBtn');
        $btn.prop('disabled', false);
        $btn.find('.btn-text').text('Register');
        $btn.find('.spinner-border').addClass('d-none');
        hidePreloader();
    }

    function showAlert(type, message) {
        const alertHtml = `
            <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `;
        $('#alert-container').html(alertHtml);

        // Auto hide success alerts
        if (type === 'success') {
            setTimeout(function() {
                $('.alert').alert('close');
            }, 4000); 
        }
    }

    function clearErrors() {
        $('.form-control').removeClass('is-invalid');
        $('.invalid-feedback').remove();
        $('#alert-container').empty();
        $('#password-strength').remove();
    }

    function displayValidationErrors(errors) {
        $.each(errors, function(field, messages) {
            const $field = $(`[name="${field}"]`);
            $field.addClass('is-invalid');

            const errorHtml = `<div class="invalid-feedback">${messages[0]}</div>`;
            $field.closest('.input-group').after(errorHtml);
        });
    }
});
</script>
@endpush
