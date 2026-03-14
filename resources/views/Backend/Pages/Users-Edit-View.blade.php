@extends('Backend.Layout.MasterLayout')

@section('content')
    <div class="user-edit-container admin-reveal">
        <div class="d-flex align-items-center mb-4">
            <div>
                <h4 class="mb-1 text-white fw-bold">Edit User Account</h4>
                <p class="text-secondary small">Update profile information and security settings.</p>
            </div>
        </div>

        <form action="{{ route('admin.users.update', $user->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row g-4">
                <!-- Left Column: Profile Picture -->
                <div class="col-lg-4">
                    <div class="blogapp-card text-center h-100">
                        <label class="text-white small mb-3 d-block opacity-75">Profile Picture</label>

                        <div class="user-edit-avatar-preview mb-4">
                            @if ($user->image)
                                <img src="{{ asset('storage/users/' . $user->image) }}" id="previewImg" class="img-fluid rounded-circle shadow" alt="{{ $user->name }}">
                            @else
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&size=150" id="previewImg" class="img-fluid rounded-circle shadow" alt="{{ $user->name }}">
                            @endif
                        </div>

                        <div class="user-edit-upload-box" onclick="document.getElementById('userFile').click()">
                            <i class="fas fa-camera mb-2 text-info"></i>
                            <span class="d-block small text-secondary">Change Photo</span>
                            <input type="file" id="userFile" name="image" hidden accept="image/*"
                                onchange="previewFile(this)">
                        </div>

                        @error('image')
                            <div class="text-danger small mt-2">{{ $message }}</div>
                        @enderror

                        <div class="mt-4 p-3 bg-white bg-opacity-5 rounded-3">
                            <p class="small text-secondary mb-0">
                                <i class="fas fa-info-circle me-1"></i> Leave password fields empty if you don't want to
                                change it.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Right Column: User Info & Security -->
                <div class="col-lg-8">
                    <div class="blogapp-card">
                        <h5 class="text-white fw-bold mb-4">Basic Information</h5>
                        <div class="row">

                            <!-- Name -->
                            <div class="col-md-6 mb-3">
                                <div class="form-floating user-edit-floating">
                                    <input type="text" class="form-control user-edit-input @error('name') is-invalid @enderror" id="userName" name="name" placeholder="Name" value="{{ old('name', $user->name) }}">
                                    <label for="userName">Full Name</label>

                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Email -->
                            <div class="col-md-6 mb-3">
                                <div class="form-floating user-edit-floating">
                                    <input type="email" class="form-control user-edit-input @error('email') is-invalid @enderror" id="userEmail" name="email" placeholder="Email" value="{{ old('email', $user->email) }}">
                                    <label for="userEmail">Email Address</label>

                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Phone -->
                            <div class="col-md-6 mb-3">
                                <div class="form-floating user-edit-floating">
                                    <input type="text" class="form-control user-edit-input @error('phone') is-invalid @enderror" id="userPhone" name="phone" placeholder="Phone" value="{{ old('phone', $user->phone) }}">
                                    <label for="userPhone">Phone Number</label>

                                    @error('phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Role -->
                            <div class="col-md-6 mb-3">
                                <div class="form-floating user-edit-floating">
                                    <select class="form-select user-edit-input @error('role') is-invalid @enderror"
                                        id="userRole" name="role">
                                        <option value="super_admin" {{ old('role', $user->role) == 'super_admin' ? 'selected' : '' }}>Super Admin</option>
                                        <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                                        <option value="editor" {{ old('role', $user->role) == 'editor' ? 'selected' : '' }}>Editor</option>
                                    </select>
                                    <label for="userRole">Account Role</label>

                                    @error('role')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                        </div>

                        <!-- Security Settings -->
                        <h5 class="text-white fw-bold mt-4 mb-4 border-top border-white border-opacity-10 pt-4">Security
                            Settings</h5>
                        <div class="row">

                            <!-- Password -->
                            <div class="col-md-6 mb-3">
                                <div class="form-floating user-edit-floating">
                                    <input type="password" class="form-control user-edit-input @error('password') is-invalid @enderror" id="userPass" name="password" placeholder="Password">
                                    <label for="userPass">New Password</label>

                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Confirm Password -->
                            <div class="col-md-6 mb-3">
                                <div class="form-floating user-edit-floating">
                                    <input type="password" class="form-control user-edit-input" id="userPassConfirm" name="password_confirmation" placeholder="Confirm Password">
                                    <label for="userPassConfirm">Confirm Password</label>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end mt-4">
                            <button type="submit" class="user-edit-btn-save">
                                <i class="fas fa-check-circle me-1"></i> Update Profile
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <script>
        function previewFile(input) {
            var file = document.getElementById('userFile').files[0];
            if (file) {
                var reader = new FileReader();
                reader.onload = function() {
                    document.getElementById('previewImg').src = reader.result;
                }
                reader.readAsDataURL(file);
            }
        }
    </script>
@endsection
