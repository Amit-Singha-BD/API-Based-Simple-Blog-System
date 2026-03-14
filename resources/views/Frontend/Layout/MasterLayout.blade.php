<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>{{ $title }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="icon" type="image/png" href="{{ setting()->favicon ? asset('storage/branding/' . setting()->favicon) : asset('storage/branding/favicon.png') }}">
    <link href="{{ asset('Assets/css/bootstrap.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('Assets/fontawesome/css/all.min.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('Assets/css/frontend-style.css') }}">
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

    @include('Frontend.Partials.Navbar')
    @yield('content')
    @include('Frontend.Partials.Footer')

    <!-- JS -->
    <script src="{{ asset('Assets/js/bootstrap.bundle.min.js') }}"></script>
    <script>
        // Function to manually close the alert
        function closeAlert() {
            const alert = document.getElementById('flash-alert');
            if(alert) {
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500); // fade out animation
            }
        }

        // Auto hide after 4 seconds
        document.addEventListener('DOMContentLoaded', function() {
            const alert = document.getElementById('flash-alert');
            if(alert) {
                setTimeout(() => {
                    alert.style.opacity = '0';
                    setTimeout(() => alert.remove(), 500);
                }, 4000); // 4000ms = 4 seconds
            }
        });
    </script>
</body>

</html>
