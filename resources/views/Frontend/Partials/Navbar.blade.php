<!-- Navbar -->
<nav class="navbar navbar-expand-lg fixed-top blogapp-navbar" id="blogappNavbar">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="{{ route('home.view') }}">
            <img src="{{ asset('storage/branding/' . setting()->logo) }}" alt="Logo" class="blogapp-logo">
            <div class="ms-2 d-flex flex-column">
                <span class="fw-bold text-white mb-0" style="line-height: 1;">{{ setting()->site_name }}</span>
                <span class="blogapp-tagline-side">{{ setting()->tag_line }}</span>
            </div>
        </a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#blogappNavContent">
            <span class="toggler-icon"></span>
            <span class="toggler-icon"></span>
            <span class="toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="blogappNavContent">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item">
                    <a class="nav-link blogapp-nav-link {{ Route::is('home.view') ? 'active' : '' }}" href="{{ route('home.view') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link blogapp-nav-link {{ Route::is('about.view') ? 'active' : '' }}" href="{{ route('about.view') }}">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link blogapp-nav-link {{ Route::is('contact.view') ? 'active' : '' }}" href="{{ route('contact.view') }}">Contact</a>
                </li>
            </ul>
            <a href="{{ route('login.view') }}" class="blogapp-admin-btn">Admin Login</a>
        </div>
    </div>
</nav>