<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>

    <link rel="icon" type="image/png" href="{{ setting()->favicon ? asset('storage/branding/' . setting()->favicon) : asset('storage/branding/favicon.png') }}">
    <link href="{{ asset('Assets/css/bootstrap.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('Assets/fontawesome/css/all.min.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('Assets/css/backend-style.css') }}">

</head>

<body>

    @if (session('success') || session('error'))
        <div class="custom-alert {{ session('success') ? 'alert-success-custom' : 'alert-error-custom' }}"
            id="flash-alert">
            <div class="alert-icon">
                <i class="fas {{ session('success') ? 'fa-check-circle' : 'fa-exclamation-circle' }}"></i>
            </div>
            <div class="alert-content">
                <b>{{ session('success') ? 'Success' : 'Oops!' }}</b>
                <span>{{ session('success') ?? session('error') }}</span>
            </div>
            <button class="alert-close" onclick="closeAlert()"><i class="fas fa-times"></i></button>
        </div>
    @endif

    <div id="adminWrapper">
        @include('Backend.Partials.Sidebar')

        <div id="content">
            @include('Backend.Partials.Navbar')

            <div class="container-fluid p-4">
                @yield('content')
            </div>
        </div>
    </div>

    <script src="{{ asset('Assets/js/bootstrap.bundle.min.js') }}"></script>

    <script>
    const sidebar = document.getElementById('sidebar');
    const content = document.getElementById('content');
    const toggleBtn = document.getElementById('toggleSidebar');
    const closeBtn = document.getElementById('closeSidebar');

    // Sidebar Toggle
    toggleBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        if (window.innerWidth <= 991) {
            sidebar.classList.toggle('show-mobile');
        } else {
            sidebar.classList.toggle('hide-desktop');
            content.classList.toggle('expand-content');
        }
    });

    closeBtn.addEventListener('click', () => {
        sidebar.classList.remove('show-mobile');
    });

    // Submenu Toggle logic
    function toggleSub(el) {
        const parent = el.parentElement;
        const submenu = parent.querySelector('.submenu');

        if (parent.classList.contains('open')) {
            parent.classList.remove('open');
            submenu.style.maxHeight = "0";
        } else {
            parent.classList.add('open');
            submenu.style.maxHeight = submenu.scrollHeight + "px";
        }
    }

    // অটোমেটিক সাব-মেনু খুলে রাখার লজিক (নতুন অংশ)
    document.addEventListener("DOMContentLoaded", function() {
        const activeSubLink = document.querySelector('.submenu .nav-link-admin.active');
        if (activeSubLink) {
            const submenu = activeSubLink.closest('.submenu');
            const parentLi = submenu.parentElement;
            parentLi.classList.add('open');
            submenu.style.maxHeight = submenu.scrollHeight + "px";
        }

        // অ্যালার্ট লজিক
        const alert = document.getElementById('flash-alert');
        if (alert) {
            setTimeout(closeAlert, 4000);
        }
    });

    // Close on outside click (Mobile)
    document.addEventListener('click', (e) => {
        if (window.innerWidth <= 991 && !sidebar.contains(e.target) && !toggleBtn.contains(e.target)) {
            sidebar.classList.remove('show-mobile');
        }
    });

    function closeAlert() {
        const alert = document.getElementById('flash-alert');
        if (alert) {
            alert.style.animation = "fadeOutUp 0.4s ease forwards";
            setTimeout(() => alert.remove(), 400);
        }
    }
</script>

</body>

</html>
