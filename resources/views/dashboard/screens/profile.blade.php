@extends('dashboard.layout.app')
@section('dashboard')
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

    <!-- Success/Error Alert -->
    <div id="alert-container"></div>

    <div class="row">
        <div class="container-fluid p-0">
            <div class="row">
                <div class="col-md-5 col-xl-4">
                    <div class="card mb-3">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Profile Details</h5>
                        </div>
                        <div class="card-body text-center">
                            <img src="{{ asset('dashboard/assets/img/profile.jpg') }}" alt="Christina Mason" class="img-fluid rounded-circle mb-2"
                                width="128" height="128" />
                            <h5 class="card-title mb-0" id="display-first-name">{{ Auth::user()->first_name }}</h5>
                            <h5 class="card-title mb-0" id="display-last-name">{{ Auth::user()->last_name }}</h5>
                            <div class="text-muted mb-2" id="display-username">{{ '@' . Auth::user()->username }}</div>
                        </div>

                        <hr class="my-0" />
                        <div class="card-body">
                            <h5 class="h6 card-title">About</h5>
                            <ul class="list-unstyled mb-0">
                                <li class="mb-1"> Email: <span style="color: #20509e;">{{ Auth::user()->email }}</span>
                                </li>
                                <li class="mb-1"> Country: <span
                                        style="color: #20509e;">{{ Auth::user()->country }}</span></li>
                                <li class="mb-1"> Phone: <span
                                        style="color: #20509e;" id="display-phone">{{ Auth::user()->phone_number }}</span></li>
                                <li class="mb-1"> Address: <span
                                        style="color: #20509e;" id="display-address">{{ Auth::user()->contact_address }}</span></li>
                            </ul>
                        </div>

                        <hr class="my-0" />
                        <div class="card-body">
                            <div class="d-flex align-items-start">
                                {{-- <img src="{{ Auth::user()->front_image }}" width="36" height="36" --}}
                                    class="rounded-circle me-2" alt="William Harris">
                                <div class="flex-grow-1">
                                    <small class="text-muted">Identification Cards</small>

                                    <div class="row g-0 mt-1">
                                        <div class="col-6 col-md-6">
                                            @if(Auth::user()->front_image)
    <img src="{{ asset(Auth::user()->front_image) }}" class="img-fluid pe-2" alt="Front Image">
@else
    <p>No image uploaded</p>
@endif

                                        </div>
                                        <div class="col-6 col-md-6">
                                         @if(Auth::user()->front_image)
    <img src="{{ asset(Auth::user()->back_image) }}" class="img-fluid pe-2" alt="Front Image">
@else
    <p>No image uploaded</p>
@endif

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-7 col-xl-8">
                    <div class="card">
                        <div class="card-header">
                            <div class="card-title">Update Profile</div>
                        </div>
                        <div class="card-body">
                           <form id="profileUpdateForm">
                            @csrf
                             <div class="row">
                                <div class="col-md-6 col-lg-6">
                                    <div class="form-group mb-3">
                                        <label for="first_name">First Name</label>
                                        <input type="text" class="form-control" name="first_name" id="first_name"
                                               value="{{ Auth::user()->first_name }}" placeholder="Enter First Name" required />
                                        <div class="invalid-feedback"></div>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label for="last_name">Last Name</label>
                                        <input type="text" class="form-control" name="last_name" id="last_name"
                                               value="{{ Auth::user()->last_name }}" placeholder="Enter last Name" required />
                                        <div class="invalid-feedback"></div>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label for="username">Username</label>
                                        <div class="input-icon">
                                            <span class="input-icon-addon">
                                                <i class="fa fa-user"></i>
                                            </span>
                                            <input type="text" class="form-control" name="username" id="username"
                                                   value="{{ Auth::user()->username }}" placeholder="Username" required />
                                        </div>
                                        <div class="invalid-feedback"></div>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label for="phone_number">Phone Number</label>
                                        <input type="text" class="form-control" name="phone_number" id="phone_number"
                                               value="{{ Auth::user()->phone_number }}" placeholder="Phone number" required />
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>

                                <div class="col-md-6 col-lg-6">
                                    <div class="form-group mb-3">
                                        <label for="contact_address">Contact Address</label>
                                        <input type="text" class="form-control" name="contact_address" id="contact_address"
                                               value="{{ Auth::user()->contact_address }}" placeholder="Enter home address" required />
                                        <div class="invalid-feedback"></div>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label for="password">Password (Leave blank to keep current)</label>
                                        <input type="password" class="form-control" name="password" id="password"
                                               placeholder="New Password" />
                                        <div class="invalid-feedback"></div>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label for="password_confirmation">Confirm Password</label>
                                        <input type="password" class="form-control" name="password_confirmation"
                                               id="password_confirmation" placeholder="Confirm Password" />
                                        <div class="invalid-feedback"></div>
                                    </div>

                                    <div class="form-group">
                                        <button type="submit" class="btn btn-primary btn-lg w-100" id="updateBtn">
                                            <span class="btn-text">Update Profile</span>
                                            <span class="btn-loading" style="display: none;">
                                                <span class="spinner-border spinner-border-sm me-2" role="status"></span>
                                                Updating...
                                            </span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                           </form>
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

        .alert {
            margin-bottom: 20px;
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
    </style>

    <script>
        $(document).ready(function() {
            $('#profileUpdateForm').on('submit', function(e) {
                e.preventDefault();

                // Clear previous errors
                $('.form-control').removeClass('is-invalid');
                $('.invalid-feedback').text('');
                $('#alert-container').empty();

                // Show loading state
                $('#updateBtn').prop('disabled', true);
                $('.btn-text').hide();
                $('.btn-loading').show();
                $('#preloader').show();

                // Get form data
                var formData = new FormData(this);

                $.ajax({
                    url: '{{ route("profile.update") }}',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        if (response.success) {
                            // Show success alert
                            showAlert('success', response.message);

                            // Update profile display
                            $('#display-first-name').text(response.user.first_name);
                            $('#display-last-name').text(response.user.last_name);
                            $('#display-username').text('@' + response.user.username);
                            $('#display-phone').text(response.user.phone_number);
                            $('#display-address').text(response.user.contact_address);

                            // Clear password fields
                            $('#password, #password_confirmation').val('');

                            // Scroll to top to show success message
                            $('html, body').animate({
                                scrollTop: 0
                            }, 500);
                        }
                    },
                    error: function(xhr) {
                        var response = xhr.responseJSON;

                        if (response && response.errors) {
                            // Display validation errors
                            $.each(response.errors, function(field, messages) {
                                var input = $('[name="' + field + '"]');
                                input.addClass('is-invalid');
                                input.siblings('.invalid-feedback').text(messages[0]);
                            });
                            showAlert('danger', 'Please correct the errors below.');
                        } else {
                            // Show general error
                            var message = response && response.message ? response.message : 'An error occurred while updating profile.';
                            showAlert('danger', message);
                        }
                    },
                    complete: function() {
                        // Hide loading state
                        $('#updateBtn').prop('disabled', false);
                        $('.btn-text').show();
                        $('.btn-loading').hide();
                        $('#preloader').hide();
                    }
                });
            });

            function showAlert(type, message) {
                var alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
                var iconClass = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-triangle';

                var alertHtml = `
                    <div class="alert ${alertClass} alert-dismissible fade show" role="alert">
                        <i class="fas ${iconClass} me-2"></i>
                        ${message}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                `;

                $('#alert-container').html(alertHtml);

                // Auto hide success alerts after 5 seconds
                if (type === 'success') {
                    setTimeout(function() {
                        $('.alert').fadeOut();
                    }, 5000);
                }
            }
        });
    </script>
@endsection
