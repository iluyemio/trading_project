@extends('dashboard.layout.admin.app')
@section('admin')

<div class="card-body login-card-body">
    <p class="login-box-msg">Sign in to start your session</p>

    <!-- Alert Messages -->
    <div id="alert-container"></div>

    <form id="loginForm" method="POST">
        @csrf
        <div class="input-group mb-1">
            <div class="form-floating">
                <input id="loginEmail" name="email" type="email" class="form-control" value="{{ old('email') }}" placeholder="" required />
                <label for="loginEmail">Email</label>
            </div>
            <div class="input-group-text"><span class="bi bi-envelope"></span></div>
        </div>
        <div class="input-group mb-1">
            <div class="form-floating">
                <input id="loginPassword" name="password" type="password" class="form-control" placeholder="" required />
                <label for="loginPassword">Password</label>
            </div>
            <div class="input-group-text"><span class="bi bi-lock-fill"></span></div>
        </div>

        <!--begin::Row-->
        <div class="row">
            <div class="col-8 d-inline-flex align-items-center">
                <div class="form-check">
                    <input class="form-check-input" name="remember" type="checkbox" value="1" id="flexCheckDefault" />
                    <label class="form-check-label" for="flexCheckDefault"> Remember Me </label>
                </div>
            </div>
            <!-- /.col -->
            <div class="col-4">
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary" id="loginBtn">
                        <span class="btn-text">Sign In</span>
                        <span class="spinner-border spinner-border-sm d-none" role="status"></span>
                    </button>
                </div>
            </div>
            <!-- /.col -->
        </div>
        <!--end::Row-->
    </form>

    <!-- /.social-auth-links -->
    <p class="mb-1"><a href="{{ route('admin.password.request') }}">I forgot my password</a></p>
    <p class="mb-0">
        <a href="{{ route('admin.register') }}" class="text-center"> Register a new membership </a>
    </p>
</div>

<!-- Preloader -->
<div id="preloader" class="preloader-overlay d-none">
    <div class="preloader-content">
        <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
        <p class="mt-2">Processing...</p>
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
</style>
@endpush

@push('scripts')
<script>
$(document).ready(function() {
    $('#loginForm').on('submit', function(e) {
        e.preventDefault();

        // Clear previous errors
        clearErrors();

        // Show preloader
        showPreloader();

        // Disable button and show spinner
        const $btn = $('#loginBtn');
        $btn.prop('disabled', true);
        $btn.find('.btn-text').text('Signing In...');
        $btn.find('.spinner-border').removeClass('d-none');

        $.ajax({
            url: '{{ route("admin.login") }}',
            method: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    showAlert('success', response.message);
                    setTimeout(function() {
                        window.location.href = response.redirect;
                    }, 1000);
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

    function showPreloader() {
        $('#preloader').removeClass('d-none');
    }

    function hidePreloader() {
        $('#preloader').addClass('d-none');
    }

    function resetButton() {
        const $btn = $('#loginBtn');
        $btn.prop('disabled', false);
        $btn.find('.btn-text').text('Sign In');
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
            }, 3000);
        }
    }

    function clearErrors() { 
        $('.form-control').removeClass('is-invalid');
        $('.invalid-feedback').remove();
        $('#alert-container').empty();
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
