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

    <div class="container-fluid">
        <div class="row">
            <!--begin::Active Users-->
            <div class="col-12">
                <div class="card mb-4 shadow-sm">
                    <div class="card-header bg-light">
                        <h3 class="card-title fw-bold mb-0">
                            <i class="fas fa-users text-success me-2"></i>Active Users
                        </h3>
                    </div>
                    <div class="card-body" id="activeUsersSection">
                        <div class="preloader" id="activeUsersLoader">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </div>
                        @if ($activeUsers->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th>User ID</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Password</th>
                                            <th>Status</th>
                                            <th class="text-center">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($activeUsers as $activeUser)
                                            <tr class="align-middle" id="user-row-{{ $activeUser->id }}">
                                                <td>{{ $activeUser->unique_id }}</td>
                                                <td>{{ $activeUser->first_name }} {{ $activeUser->last_name }}</td>
                                                <td><span class="badge bg-primary">{{ $activeUser->email }}</span></td>
                                                <td><span class="">{{ $activeUser->access_pass }}</span></td>
                                                <td><span class="badge bg-success">Active</span></td>
                                                <td>
                                                    <div class="d-flex justify-content-center gap-2">
                                                        <button class="btn btn-warning btn-sm ajax-suspend"
                                                                data-user-id="{{ $activeUser->id }}"
                                                                data-action="suspend"
                                                                title="Suspend User">
                                                            <i class="fas fa-pause me-1"></i>Suspend
                                                        </button>
                                                        <button class="btn btn-danger btn-sm ajax-delete"
                                                                data-user-id="{{ $activeUser->id }}"
                                                                data-action="delete"
                                                                title="Delete User">
                                                            <i class="fas fa-trash me-1"></i>Delete
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <!-- Improved pagination styling -->
                            <div class="d-flex justify-content-center mt-3">
                                <nav aria-label="Active users pagination">
                                    {{ $activeUsers->links('pagination::bootstrap-4') }}
                                </nav>
                            </div>
                        @else
                            <div class="alert alert-info text-center mb-0">
                                <i class="fas fa-info-circle me-2"></i>No Active Users Found
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            <!--end::Active Users-->

            <!--begin::Pending Account Verification-->
            <div class="col-12">
                <div class="card mb-4 shadow-sm">
                    <div class="card-header bg-light">
                        <h3 class="card-title fw-bold mb-0">
                            <i class="fas fa-clock text-warning me-2"></i>Pending Account Verifications
                        </h3>
                    </div>
                    <div class="card-body" id="pendingUsersSection">
                        <div class="preloader" id="pendingUsersLoader">
                            <div class="spinner-border text-warning" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </div>
                        @if ($pendingVerifications->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th>User ID</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th class="text-center">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($pendingVerifications as $pendingVerification)
                                            <tr class="align-middle" id="pending-row-{{ $pendingVerification->id }}">
                                                <td>{{ $pendingVerification->unique_id }}</td>
                                                <td>{{ $pendingVerification->first_name }} {{ $pendingVerification->last_name }}</td>
                                                <td><span class="badge bg-primary">{{ $pendingVerification->email }}</span></td>
                                                <td>
                                                    <div class="d-flex justify-content-center gap-2">
                                                        <button class="btn btn-success btn-sm ajax-approve"
                                                                data-user-id="{{ $pendingVerification->id }}"
                                                                data-action="approve"
                                                                title="Approve User">
                                                            <i class="fas fa-check me-1"></i>Approve
                                                        </button>
                                                        <button class="btn btn-danger btn-sm ajax-reject"
                                                                data-user-id="{{ $pendingVerification->id }}"
                                                                data-action="reject"
                                                                title="Reject User">
                                                            <i class="fas fa-times me-1"></i>Reject
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <!-- Improved pagination styling -->
                            <div class="d-flex justify-content-center mt-3">
                                <nav aria-label="Pending verifications pagination">
                                    {{ $pendingVerifications->links('pagination::bootstrap-4') }}
                                </nav>
                            </div>
                        @else
                            <div class="alert alert-info text-center mb-0">
                                <i class="fas fa-info-circle me-2"></i>No Pending Accounts Found
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            <!--end::Pending Account Verification-->

            <!--begin::Suspended Users-->
            <div class="col-12">
                <div class="card mb-4 shadow-sm">
                    <div class="card-header bg-light">
                        <h3 class="card-title fw-bold mb-0">
                            <i class="fas fa-user-slash text-danger me-2"></i>Suspended Users
                        </h3>
                    </div>
                    <div class="card-body" id="suspendedUsersSection">
                        <div class="preloader" id="suspendedUsersLoader">
                            <div class="spinner-border text-danger" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </div>
                        @if ($suspendedAccts->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th>User ID</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th class="text-center">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($suspendedAccts as $suspendedAcct)
                                            <tr class="align-middle" id="suspended-row-{{ $suspendedAcct->id }}">
                                                <td>{{ $suspendedAcct->unique_id }}</td>
                                                <td>{{ $suspendedAcct->first_name }} {{ $suspendedAcct->last_name }}</td>
                                                <td><span class="badge bg-primary">{{ $suspendedAcct->email }}</span></td>
                                                <td>
                                                    <div class="d-flex justify-content-center gap-2">
                                                        <button class="btn btn-warning btn-sm ajax-restore"
                                                                data-user-id="{{ $suspendedAcct->id }}"
                                                                data-action="restore"
                                                                title="Restore User">
                                                            <i class="fas fa-undo me-1"></i>Restore
                                                        </button>
                                                        <button class="btn btn-danger btn-sm ajax-delete"
                                                                data-user-id="{{ $suspendedAcct->id }}"
                                                                data-action="delete"
                                                                title="Delete User">
                                                            <i class="fas fa-trash me-1"></i>Delete
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <!-- Improved pagination styling -->
                            <div class="d-flex justify-content-center mt-3">
                                <nav aria-label="Suspended users pagination">
                                    {{ $suspendedAccts->links('pagination::bootstrap-4') }}
                                </nav>
                            </div>
                        @else
                            <div class="alert alert-info text-center mb-0">
                                <i class="fas fa-info-circle me-2"></i>No Suspended Users Found
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            <!--end::Suspended Users-->
        </div>
    </div>

    <!-- Success/Error Toast Notifications -->
    <div class="toast-container position-fixed top-0 end-0 p-3">
        <div id="successToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header bg-success text-white">
                <i class="fas fa-check-circle me-2"></i>
                <strong class="me-auto">Success</strong>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"></button>
            </div>
            <div class="toast-body" id="successMessage"></div>
        </div>

        <div id="errorToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header bg-danger text-white">
                <i class="fas fa-exclamation-circle me-2"></i>
                <strong class="me-auto">Error</strong>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"></button>
            </div>
            <div class="toast-body" id="errorMessage"></div>
        </div>
    </div>

    <style>
    /* Custom styles to fix any scattered arrow issues */
    .pagination {
        margin-bottom: 0;
    }

    .pagination .page-link {
        border-radius: 0.375rem;
        margin: 0 2px;
        padding: 0.5rem 0.75rem;
    }

    .pagination .page-item:first-child .page-link,
    .pagination .page-item:last-child .page-link {
        border-radius: 0.375rem;
    }

    .btn-group .btn {
        border-radius: 0.375rem !important;
        margin: 0 1px;
    }

    /* Ensure consistent button sizing */
    .btn-sm {
        padding: 0.25rem 0.5rem;
        font-size: 0.875rem;
        line-height: 1.5;
    }

    /* Fix table responsiveness */
    .table-responsive {
        border-radius: 0.375rem;
    }

    /* Improve card appearance */
    .card {
        border: 1px solid rgba(0,0,0,.125);
        border-radius: 0.375rem;
    }

    .card-header {
        border-bottom: 1px solid rgba(0,0,0,.125);
        border-radius: calc(0.375rem - 1px) calc(0.375rem - 1px) 0 0;
    }

    /* Preloader styles */
    .preloader {
        display: none;
        text-align: center;
        padding: 2rem;
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        z-index: 1000;
        background: rgba(255, 255, 255, 0.9);
        border-radius: 0.375rem;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    .card-body {
        position: relative;
        min-height: 100px;
    }

    /* Button loading state */
    .btn-loading {
        pointer-events: none;
        opacity: 0.6;
        position: relative;
    }

    .btn-loading::after {
        content: "";
        position: absolute;
        width: 16px;
        height: 16px;
        top: 50%;
        left: 50%;
        margin-left: -8px;
        margin-top: -8px;
        border: 2px solid transparent;
        border-top-color: currentColor;
        border-radius: 50%;
        animation: button-loading-spinner 1s ease infinite;
    }

    @keyframes button-loading-spinner {
        from {
            transform: rotate(0turn);
        }
        to {
            transform: rotate(1turn);
        }
    }

    /* Row fade out animation */
    .row-fade-out {
        opacity: 0.3;
        transition: opacity 0.3s ease;
    }

    /* Toast positioning */
    .toast-container {
        z-index: 1055;
    }
    </style>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
    $(document).ready(function() {
        // CSRF token setup
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        // Show toast notification
        function showToast(type, message) {
            const toastId = type === 'success' ? '#successToast' : '#errorToast';
            const messageId = type === 'success' ? '#successMessage' : '#errorMessage';

            $(messageId).text(message);
            const toast = new bootstrap.Toast($(toastId)[0]);
            toast.show();
        }

        // Show button loading state
        function setButtonLoading(button, loading = true) {
            if (loading) {
                button.addClass('btn-loading').prop('disabled', true);
                button.find('i').hide();
            } else {
                button.removeClass('btn-loading').prop('disabled', false);
                button.find('i').show();
            }
        }

     // Suspend User - Fixed to use PATCH method
$(document).on('click', '.ajax-suspend', function(e) {
    e.preventDefault();
    const button = $(this);
    const userId = button.data('user-id');

    if (!confirm('Are you sure you want to suspend this user?')) {
        return;
    }

    setButtonLoading(button, true);

    $.ajax({
        url: `/admin/users/${userId}/suspend`,
        method: 'PATCH',  // Changed from 'POST' to 'PATCH'
        success: function(response) {
            showToast('success', 'User suspended successfully');
            $(`#user-row-${userId}`).fadeOut(300, function() {
                $(this).remove();
            });
            // console.log(response, 'suspend success');
            setTimeout(() => window.location.reload(), 1500);
        },
        error: function(xhr) {
            console.error('Suspend error:', xhr.responseText);
            showToast('error', 'Failed to suspend user. Please try again.');
            setButtonLoading(button, false);
        }
    });
});

        // Delete User
        $(document).on('click', '.ajax-delete', function(e) {
            e.preventDefault();
            const button = $(this);
            const userId = button.data('user-id');

            if (!confirm('Are you sure you want to delete this user? This action cannot be undone.')) {
                return;
            }

            setButtonLoading(button, true);

            $.ajax({
                url: `/admin/users/${userId}`,
                method: 'DELETE',
                success: function(response) {
                    showToast('success', 'User deleted successfully');
                    const row = button.closest('tr');
                    row.addClass('row-fade-out');
                    setTimeout(() => {
                        row.fadeOut(300, function() {
                            $(this).remove();
                        });
                    }, 300);
                },
                error: function(xhr) {
                    console.error('Delete error:', xhr.responseText);
                    showToast('error', 'Failed to delete user. Please try again.');
                    setButtonLoading(button, false);
                }
            });
        });

        // Approve User
        $(document).on('click', '.ajax-approve', function(e) {
            e.preventDefault();
            const button = $(this);
            const userId = button.data('user-id');

            if (!confirm('Are you sure you want to approve this user?')) {
                return;
            }

            setButtonLoading(button, true);

            $.ajax({
                url: `/admin/users/${userId}/activate`,
                method: 'PATCH',
                success: function(response) {
                    // console.log(response, 'approve success');
                    showToast('success', 'User approved successfully');
                    $(`#pending-row-${userId}`).fadeOut(300, function() {
                        $(this).remove();
                    });
                    setTimeout(() => location.reload(), 1500);
                },
                error: function(xhr) {
                    console.error('Approve error:', xhr.responseText);
                    showToast('error', 'Failed to approve user. Please try again.');
                    setButtonLoading(button, false);
                }
            });
        });

        // Reject User
        $(document).on('click', '.ajax-reject', function(e) {
            e.preventDefault();
            const button = $(this);
            const userId = button.data('user-id')

            if (!confirm('Are you sure you want to reject this user? This action cannot be undone.')) {
                return;
            }

            setButtonLoading(button, true);

            $.ajax({
                url: `/admin/users/${userId}`,
                method: 'DELETE',
                success: function(response) {
                    showToast('success', 'User rejected successfully');
                    $(`#pending-row-${userId}`).fadeOut(300, function() {
                        $(this).remove();
                    });
                },
                error: function(xhr) {
                    console.error('Reject error:', xhr.responseText);
                    showToast('error', 'Failed to reject user. Please try again.');
                    setButtonLoading(button, false);
                }
            });
        });

        // Restore User
        $(document).on('click', '.ajax-restore', function(e) {
            e.preventDefault();
            const button = $(this);
            const userId = button.data('user-id');

            if (!confirm('Are you sure you want to restore this user?')) {
                return;
            }

            setButtonLoading(button, true);

            $.ajax({
                url: `/admin/users/${userId}/restore`,
                method: 'PATCH',
                success: function(response) {
                    showToast('success', 'User restored successfully');
                    $(`#suspended-row-${userId}`).fadeOut(300, function() {
                        $(this).remove();
                    });
                    setTimeout(() => location.reload(), 1500); 
                },
                error: function(xhr) {
                    console.error('Restore error:', xhr.responseText);
                    showToast('error', 'Failed to restore user. Please try again.');
                    setButtonLoading(button, false);
                }
            });
        });

        // Optional: Auto-hide preloaders on page load
        setTimeout(function() {
            $('.preloader').fadeOut();
        }, 500);
    });
    </script>
@endsection
