<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="icon" type="image/png" href="{{ setting()->favicon ? asset('storage/branding/' . setting()->favicon) : asset('storage/branding/favicon.png') }}">
    <link href="{{ asset('Assets/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        .login-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
            padding: 20px;
        }

        .login-card {
            width: 100%;
            max-width: 450px;
            padding: 50px 40px;
            border-radius: 25px;
            background: rgba(255, 255, 255, 0.07);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3);
        }

        .login-header h2 {
            font-weight: 600;
            color: #fff;
            margin-bottom: 10px;
        }

        .login-header p {
            color: #fff;
            font-size: 14px;
            margin-bottom: 30px;
        }

        .auth-input-group {
            margin-bottom: 20px;
        }

        .login-btn {
            width: 100%;
            padding: 12px;
            font-size: 16px;
            font-weight: 600;
            margin-top: 10px;
            border: 2px solid #00d9ff;
            border-radius: 30px;
            background-color: #00d9ff;
            transition: 0.3s
        }

        .login-btn:hover {
            background-color: #fff;
            color: #0f2027;
        }

        .back-home {
            display: block;
            text-align: center;
            margin-top: 25px;
            color: #fff;
            text-decoration: none;
            font-size: 14px;
            transition: 0.3s;
        }

        .back-home:hover {
            color: #00d9ff;
        }
    </style>
</head>

<body class="blogapp-body">

    <div class="login-wrapper">
        <div class="login-card blogapp-animate">
            <div class="login-header text-center">
                <h2 class="blogapp-animate">Welcome Back</h2>
                <p class="blogapp-animate">Please login to your admin account</p>
            </div>

            <form action="{{ route('login.submit') }}" method="POST">
                @csrf
                <div class="auth-input-group blogapp-animate">
                    <label class="form-label small ps-1 text-light">Email Address</label>
                    <input type="email" name="email" class="form-control blogapp-input @error('email') is-invalid @enderror" placeholder="name@example.com" value="{{ old('email') }}">
                    @error('email')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="auth-input-group blogapp-animate">
                    <label class="form-label small ps-1 text-light">Password</label>
                    <input type="password" name="password" class="form-control blogapp-input @error('password') is-invalid @enderror" placeholder="••••••••">
                    @error('password')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>


                <button type="submit" name="submit" class="blogapp-admin-btn login-btn blogapp-animate">
                    Login Now
                </button>
            </form>

            <a href="{{ route('home.view') }}" class="back-home blogapp-animate">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                    class="bi bi-arrow-left me-1" viewBox="0 0 16 16">
                    <path fill-rule="evenodd"
                        d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8z" />
                </svg>
                Back to Website
            </a>
        </div>
    </div>

    <script>
        window.addEventListener("load", () => {
            document.querySelectorAll(".blogapp-animate").forEach((el, i) => {
                setTimeout(() => {
                    el.classList.add("show");
                }, i * 100);
            });
        });
    </script>
    <script src="{{ asset('Assets/js/bootstrap.bundle.min.js') }}"></script>

</body>

</html>
