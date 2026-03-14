@extends('Backend.Layout.MasterLayout')

@section('content')
    <div class="user-create-container admin-reveal">
        <div class="d-flex align-items-center mb-4">
            <div>
                <h4 class="mb-1 text-white fw-bold">Register New User</h4>
                <p class="text-secondary small">Add a new member to your team with specific roles.</p>
            </div>
        </div>

        <form action="{{ route('admin.users.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="blogapp-card text-center h-100">
                        <label class="text-white small mb-3 d-block opacity-75">Upload Profile Picture</label>

                        <div class="user-create-avatar-preview mb-4">
                            <img src="https://ui-avatars.com/api/?name=New+User&background=00d9ff&color=fff&size=150"
                                id="previewImg" class="rounded-circle">
                        </div>

                        <div class="user-create-upload-box" onclick="document.getElementById('userFile').click()">
                            <i class="fas fa-cloud-upload-alt mb-2 text-info" style="font-size: 1.5rem;"></i>
                            <span class="d-block small text-secondary">Click to upload photo</span>
                            <input type="file" id="userFile" name="image" hidden accept="image/*"
                                onchange="previewFile(this)">
                        </div>
                        @error('image')
                            <div class="text-danger small mt-2">{{ $message }}</div>
                        @enderror

                        <div class="mt-4 p-3 bg-info bg-opacity-5 rounded-3 border border-info border-opacity-10">
                            <p class="small text-dark mb-0"><i class="fas fa-shield-alt me-1"></i> Make sure to use a strong
                                password for new accounts.</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-8">
                    <div class="blogapp-card">
                        <h5 class="text-white fw-bold mb-4">Personal Details</h5>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="form-floating user-create-floating">
                                    <input type="text"
                                        class="form-control user-create-input @error('name') is-invalid @enderror"
                                        id="userName" name="name" value="{{ old('name') }}" placeholder="Full Name"
                                        required>
                                    <label for="userName">Full Name</label>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <div class="form-floating user-create-floating">
                                    <input type="email"
                                        class="form-control user-create-input @error('email') is-invalid @enderror"
                                        id="userEmail" name="email" value="{{ old('email') }}"
                                        placeholder="Email Address" required>
                                    <label for="userEmail">Email Address</label>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <div class="form-floating user-create-floating">
                                    <input type="text"
                                        class="form-control user-create-input @error('phone') is-invalid @enderror"
                                        id="userPhone" name="phone" value="{{ old('phone') }}"
                                        placeholder="Phone Number">
                                    <label for="userPhone">Phone Number</label>
                                    @error('phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <div class="form-floating user-create-floating">
                                    <select class="form-select user-create-input @error('role') is-invalid @enderror"
                                        id="userRole" name="role" required>
                                        <option value="" selected disabled>Select Role</option>
                                        <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                                        <option value="editor" {{ old('role') == 'editor' ? 'selected' : '' }}>Editor</option>
                                    </select>
                                    <label for="userRole">Account Role</label>
                                    @error('role')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <h5 class="text-white fw-bold mt-4 mb-4 border-top border-white border-opacity-10 pt-4">Security
                        </h5>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="form-floating user-create-floating">
                                    <input type="password"
                                        class="form-control user-create-input @error('password') is-invalid @enderror"
                                        id="userPass" name="password" placeholder="Password" required>
                                    <label for="userPass">Password</label>
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <div class="form-floating user-create-floating">
                                    <input type="password" class="form-control user-create-input" id="userPassConfirm"
                                        name="password_confirmation" placeholder="Confirm Password" required>
                                    <label for="userPassConfirm">Confirm Password</label>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end mt-4">
                            <button type="submit" class="user-create-btn-save">
                                <i class="fas fa-user-plus me-1"></i> Create User
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <script>
        function previewFile(input) {
            var file = input.files[0];
            if (file) {
                var reader = new FileReader();
                reader.onload = function() {
                    document.getElementById("previewImg").src = reader.result;
                }
                reader.readAsDataURL(file);
            }
        }
    </script>
@endsection
