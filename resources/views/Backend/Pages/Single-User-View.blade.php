@extends('Backend.Layout.MasterLayout')

@section('content')
    <div class="user-view-container admin-reveal">
        <div class="d-flex align-items-center mb-4">
            <div>
                <h4 class="text-white fw-bold mb-1">User Profile</h4>
                <p class="text-secondary small">Detailed information about the user account.</p>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-4">
                <div class="blogapp-card text-center py-5">
                    <div class="user-avatar-wrapper mb-3">
                        <img src="{{ asset('storage/users/' . $user->image) }}"
                            alt="John Doe" class="user-profile-img">
                        <span class="status-indicator online"></span>
                    </div>
                    <h4 class="text-white fw-bold mb-1">{{ $user->name }}</h4>
                    <span class="badge bg-info bg-opacity-10 text-dark border border-info border-opacity-25 px-3">
                        {{ $user->role }}
                    </span>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="blogapp-card h-100">
                    <h5 class="text-white fw-bold mb-4 border-bottom border-white border-opacity-10 pb-3">
                        <i class="fas fa-id-card me-2 text-info"></i> Account Information
                    </h5>

                    <div class="user-info-grid">
                        <div class="info-group">
                            <label>Full Name</label>
                            <p>{{ $user->name }}</p>
                        </div>

                        <div class="info-group">
                            <label>Email Address</label>
                            <p><i class="far fa-envelope me-2 text-secondary"></i>{{ $user->email }}</p>
                        </div>

                        <div class="info-group">
                            <label>Phone Number</label>
                            <p><i class="fas fa-phone-alt me-2 text-secondary"></i>{{ $user->phone }}</p>
                        </div>

                        <div class="info-group">
                            <label>Account Role</label>
                            <p class="text-capitalize">
                                <i class="fas fa-user-tag me-2 text-secondary"></i>{{ $user->role }}
                            </p>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-top border-white border-opacity-10">
                        <label class="text-secondary small d-block mb-2">Member Since</label>
                        <p class="text-white small">
                            <i class="far fa-calendar-check me-2"></i>{{ $user->created_at->format('d M Y') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
