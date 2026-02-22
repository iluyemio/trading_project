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
                                            @if(Auth::user()->back_image)
                                                <img src="{{ asset(Auth::user()->back_image) }}" class="img-fluid pe-2" alt="Back Image">
                                            @else
                                                <p>No image uploaded</p>
                                            @endif
                                        </div>
                                    </div>
                                    
                                    <div class="text-center mt-4">
                                        @if(Auth::user()->front_image || Auth::user()->back_image)
                                            <button type="button" class="btn btn-primary btn-lg px-5" id="reuploadBtn" data-bs-toggle="modal" data-bs-target="#documentModal">
                                                <i class="fas fa-sync-alt me-2"></i>
                                                Re-upload Documents
                                            </button>
                                        @else
                                            <button type="button" class="btn btn-primary btn-lg px-5" id="uploadBtn" data-bs-toggle="modal" data-bs-target="#documentModal">
                                                <i class="fas fa-upload me-2"></i>
                                                Upload Documents
                                            </button>
                                        @endif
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

    <!-- Document Upload Modal -->
    <div class="modal fade" id="documentModal" tabindex="-1" aria-labelledby="documentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="documentModalLabel">
                        <i class="fas fa-id-card me-2"></i>Upload Identity Documents
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- Alert Container for Modal -->
                    <div id="modalAlertContainer"></div>
                    
                    <form id="documentForm" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <!-- Front Image Upload -->
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-bold">
                                    <i class="fas fa-id-card me-2"></i>Front Image
                                </label>
                                <div class="upload-area" onclick="document.getElementById('front_image').click()">
                                    <div id="front-preview">
                                        @if(Auth::user()->front_image)
                                            <img src="{{ asset(Auth::user()->front_image) }}" alt="Front Image" class="preview-image">
                                            <div class="upload-overlay">
                                                <i class="fas fa-camera fa-2x text-white mb-2"></i>
                                                <p class="mb-0 text-white">Click to change</p>
                                            </div>
                                        @else
                                            <i class="fas fa-cloud-upload-alt fa-3x text-muted mb-3"></i>
                                            <p class="mb-0 text-muted">Click to upload front image</p>
                                            <small class="text-muted">JPEG, PNG, JPG (Max: 2MB)</small>
                                        @endif
                                    </div>
                                </div>
                                <input type="file" id="front_image" name="front_image" class="d-none" accept="image/jpeg,image/png,image/jpg">
                                <div class="invalid-feedback" id="front_image_error"></div>
                            </div>

                            <!-- Back Image Upload -->
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-bold">
                                    <i class="fas fa-id-card-alt me-2"></i>Back Image
                                </label>
                                <div class="upload-area" onclick="document.getElementById('back_image').click()">
                                    <div id="back-preview">
                                        @if(Auth::user()->back_image)
                                            <img src="{{ asset(Auth::user()->back_image) }}" alt="Back Image" class="preview-image">
                                            <div class="upload-overlay">
                                                <i class="fas fa-camera fa-2x text-white mb-2"></i>
                                                <p class="mb-0 text-white">Click to change</p>
                                            </div>
                                        @else
                                            <i class="fas fa-cloud-upload-alt fa-3x text-muted mb-3"></i>
                                            <p class="mb-0 text-muted">Click to upload back image</p>
                                            <small class="text-muted">JPEG, PNG, JPG (Max: 2MB)</small>
                                        @endif
                                    </div>
                                </div>
                                <input type="file" id="back_image" name="back_image" class="d-none" accept="image/jpeg,image/png,image/jpg">
                                <div class="invalid-feedback" id="back_image_error"></div>
                            </div>
                        </div>

                        <!-- Progress Bar -->
                        <div class="progress mt-3" style="display: none;" id="progressContainer">
                            <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: 0%"></div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" form="documentForm" class="btn btn-primary" id="submitBtn">
                        <span class="spinner spinner-border spinner-border-sm me-2" role="status" style="display: none;"></span>
                        <i class="fas fa-upload me-2" id="uploadIcon"></i>
                        <span id="btnText">Upload Documents</span>
                    </button>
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

        .upload-area {
            border: 2px dashed #ddd;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            min-height: 200px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .upload-area:hover {
            border-color: #007bff;
            background-color: #f8f9fa;
        }

        .upload-area.dragover {
            border-color: #007bff;
            background-color: #e3f2fd;
        }

        .preview-image {
            max-width: 100%;
            max-height: 180px;
            object-fit: cover;
            border-radius: 4px;
        }

        .upload-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.7);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.3s ease;
            border-radius: 8px;
        }

        .upload-area:hover .upload-overlay {
            opacity: 1;
        }

        .progress {
            height: 6px;
            background-color: #e9ecef;
            border-radius: 3px;
            overflow: hidden;
        }

        .progress-bar {
            background-color: #007bff;
            transition: width 0.3s ease;
        }

        .modal-lg {
            max-width: 800px;
        }

        #documentModal .modal-body {
            padding: 2rem;
        }
    </style>

    <script>
        $(document).ready(function() {
            // Profile Update Form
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

            // Document Upload Form
            $('#documentForm').on('submit', function(e) {
                e.preventDefault();
                
                // Clear previous errors
                $('.invalid-feedback').text('').removeClass('d-block');
                $('#modalAlertContainer').empty();

                // Show loading state
                $('#submitBtn').prop('disabled', true);
                $('.spinner').show();
                $('#uploadIcon').hide();
                $('#btnText').text('Uploading...');
                $('#progressContainer').show();

                // Create FormData object
                const formData = new FormData();
                const frontImage = $('#front_image')[0].files[0];
                const backImage = $('#back_image')[0].files[0];

                // Add CSRF token
                formData.append('_token', $('meta[name="csrf-token"]').attr('content'));

                if (frontImage) formData.append('front_image', frontImage);
                if (backImage) formData.append('back_image', backImage);

                // AJAX request
                $.ajax({
                    url: '{{ route("upload.documents") }}', // Update this to your actual route
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    xhr: function() {
                        const xhr = new window.XMLHttpRequest();
                        xhr.upload.addEventListener('progress', function(e) {
                            if (e.lengthComputable) {
                                const percentComplete = (e.loaded / e.total) * 100;
                                $('.progress-bar').css('width', percentComplete + '%');
                            }
                        });
                        return xhr;
                    },
                    success: function(response) {
                        showModalAlert('success', response.message || 'Documents uploaded successfully!');
                        
                        // Close modal after 1.5 seconds and reload page
                        setTimeout(function() {
                            $('#documentModal').modal('hide');
                            window.location.reload();
                        }, 1500);
                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            // Validation errors
                            const errors = xhr.responseJSON.errors;
                            $.each(errors, function(field, messages) {
                                $(`#${field}_error`).text(messages[0]).addClass('d-block');
                            });
                        } else {
                            showModalAlert('danger', 'An error occurred while uploading. Please try again.');
                        }
                    },
                    complete: function() {
                        // Reset button state
                        $('#submitBtn').prop('disabled', false);
                        $('.spinner').hide();
                        $('#uploadIcon').show();
                        $('#btnText').text('Upload Documents');
                        $('#progressContainer').hide();
                        $('.progress-bar').css('width', '0%');
                    }
                });
            });

            // File input change handlers
            $('#front_image').on('change', function() {
                previewImage(this, '#front-preview');
            });

            $('#back_image').on('change', function() {
                previewImage(this, '#back-preview');
            });

            // Drag and drop functionality
            $('.upload-area').on('dragover', function(e) {
                e.preventDefault();
                $(this).addClass('dragover');
            });

            $('.upload-area').on('dragleave', function(e) {
                e.preventDefault();
                $(this).removeClass('dragover');
            });

            $('.upload-area').on('drop', function(e) {
                e.preventDefault();
                $(this).removeClass('dragover');
                
                const files = e.originalEvent.dataTransfer.files;
                if (files.length > 0) {
                    const targetInput = $(this).find('input[type="file"]');
                    targetInput[0].files = files;
                    previewImage(targetInput[0], '#' + $(this).find('[id$="-preview"]').attr('id'));
                }
            });

            // Preview image function
            function previewImage(input, previewContainer) {
                if (input.files && input.files[0]) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        $(previewContainer).html(`
                            <img src="${e.target.result}" alt="Preview" class="preview-image">
                            <div class="upload-overlay">
                                <i class="fas fa-camera fa-2x text-white mb-2"></i>
                                <p class="mb-0 text-white">Click to change</p>
                            </div>
                        `);
                    };
                    reader.readAsDataURL(input.files[0]);
                }
            }

            // Alert functions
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

            function showModalAlert(type, message) {
                var alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
                var iconClass = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-triangle';

                var alertHtml = `
                    <div class="alert ${alertClass} alert-dismissible fade show" role="alert">
                        <i class="fas ${iconClass} me-2"></i>
                        ${message}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                `;

                $('#modalAlertContainer').html(alertHtml);
            }
        });
    </script>
@endsection
