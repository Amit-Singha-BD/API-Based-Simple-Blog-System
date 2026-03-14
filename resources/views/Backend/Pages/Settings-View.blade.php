@extends('Backend.Layout.MasterLayout')

@section('content')
    <div class="dashboard-wrapper">
        <div class="mb-4">
            <h4 class="mb-1 text-white">System Settings</h4>
            <p class="text-secondary small">Update your website information and preferences.</p>
        </div>

        <div class="row">
            <div class="col-lg-3">
                <div class="nav flex-column settings-tabs" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                    <button class="nav-link active" id="general-tab" data-bs-toggle="pill" data-bs-target="#general" type="button">
                        <i class="fas fa-cog me-2"></i> General Settings
                    </button>
                    <button class="nav-link" id="branding-tab" data-bs-toggle="pill" data-bs-target="#branding" type="button">
                        <i class="fas fa-image me-2"></i> Logo & Branding
                    </button>
                    <button class="nav-link" id="social-tab" data-bs-toggle="pill" data-bs-target="#social" type="button">
                        <i class="fas fa-share-alt me-2"></i> Social Media
                    </button>
                </div>
            </div>

            <div class="col-lg-9">
                <div class="settings-card shadow">
                    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="tab-content" id="v-pills-tabContent">

                            <!-- General -->
                            <div class="tab-pane fade show active" id="general" role="tabpanel">
                                <h5 class="mb-4 text-info">General Site Information</h5>

                                <div class="form-floating mb-3">
                                    <input type="text" name="site_name" class="form-control @error('site_name') is-invalid @enderror" id="siteName" placeholder="Site Name" value="{{ old('site_name', $setting->site_name ?? '') }}">
                                    <label for="siteName">Site Name</label>
                                    @error('site_name')
                                        <span class="text-danger small">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-floating mb-3">
                                    <input type="text" name="tag_line" class="form-control @error('tag_line') is-invalid @enderror" id="tagLine" placeholder="Tag Line" value="{{ old('tag_line', $setting->tag_line ?? '') }}">
                                    <label for="tagLine">Tag Line</label>
                                    @error('tag_line')
                                        <span class="text-danger small">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-floating mb-3">
                                    <textarea class="form-control @error('site_description') is-invalid @enderror" name="site_description" id="siteDesc" placeholder="Site Description" style="height: 100px">{{ old('site_description', $setting->site_description ?? '') }}</textarea>
                                    <label for="siteDesc">Site Description (SEO)</label>
                                    @error('site_description')
                                        <span class="text-danger small">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <!-- Branding -->
                            <div class="tab-pane fade" id="branding" role="tabpanel">
                                <h5 class="mb-4 text-info">Logos & Favicon</h5>
                                <div class="row">
                                    <div class="col-md-6 mb-4">
                                        <label class="small text-secondary mb-2">Main Logo</label>
                                        <div class="logo-preview-box" onclick="document.getElementById('logoInput').click()">
                                            <i class="fas fa-plus opacity-50"></i>
                                            <input type="file" name="logo" id="logoInput" hidden class="@error('logo') is-invalid @enderror">
                                        </div>
                                        <span class="small opacity-50">Recommended: 200x50px</span>
                                        @error('logo')
                                            <span class="text-danger small">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 mb-4">
                                        <label class="small text-secondary mb-2">Favicon</label>
                                        <div class="logo-preview-box" onclick="document.getElementById('favInput').click()">
                                            <i class="fas fa-plus opacity-50"></i>
                                            <input type="file" name="favicon" id="favInput" hidden class="@error('favicon') is-invalid @enderror">
                                        </div>
                                        <span class="small opacity-50">Recommended: 32x32px</span>
                                        @error('favicon')
                                            <span class="text-danger small">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Social -->
                            <div class="tab-pane fade" id="social" role="tabpanel">
                                <h5 class="mb-4 text-info">Social Links</h5>

                                <div class="form-floating mb-3">
                                    <input type="url" name="facebook_url" class="form-control @error('facebook_url') is-invalid @enderror" id="fbLink" placeholder="Facebook URL" value="{{ old('facebook_url', $setting->facebook_url ?? '') }}">
                                    <label for="fbLink"><i class="fab fa-facebook me-2"></i> Facebook Profile URL</label>
                                    @error('facebook_url')
                                        <span class="text-danger small">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-floating mb-3">
                                    <input type="url" name="twitter_url" class="form-control @error('twitter_url') is-invalid @enderror" id="twLink" placeholder="Twitter URL" value="{{ old('twitter_url', $setting->twitter_url ?? '') }}">
                                    <label for="twLink"><i class="fab fa-twitter me-2"></i> Twitter Profile URL</label>
                                    @error('twitter_url')
                                        <span class="text-danger small">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-floating mb-3">
                                    <input type="url" name="instagram_url" class="form-control @error('instagram_url') is-invalid @enderror" id="igLink" placeholder="Instagram URL" value="{{ old('instagram_url', $setting->instagram_url ?? '') }}">
                                    <label for="igLink"><i class="fab fa-instagram me-2"></i> Instagram Profile URL</label>
                                    @error('instagram_url')
                                        <span class="text-danger small">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-floating mb-3">
                                    <input type="url" name="linkedin_url" class="form-control @error('linkedin_url') is-invalid @enderror" id="liLink" placeholder="Linkedin URL" value="{{ old('linkedin_url', $setting->linkedin_url ?? '') }}">
                                    <label for="liLink"><i class="fa-brands fa-linkedin me-2"></i> Linkedin Profile URL</label>
                                    @error('linkedin_url')
                                        <span class="text-danger small">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end mt-4">
                            <button type="submit" class="btn btn-update-settings">Save All Settings</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
