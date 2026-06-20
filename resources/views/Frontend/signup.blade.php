<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400..700&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">
    <title>Ecobazar | Home</title>
    <link rel="shortcut icon" href="{{ asset('frontend/images/fav.png') }}" type="image/x-icon">

    <link rel="stylesheet" href="{{ asset('frontend/css/slick.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/venobox.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/responsive.css') }}">
</head>
<body>

    <div class="login-container">
        <div class="login-card">
            <h2>Create Account</h2>
            <p class="subtitle">Join us today! Please fill in your details.</p>

            <form id="signupForm">
                <!-- Full Name Field -->
                <div class="input-group">
                    <label for="fullName">Full Name</label>
                    <input type="text" id="fullName" placeholder="Enter your full name" required>
                </div>

                <!-- Email Field -->
                <div class="input-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" placeholder="Enter your email" required>
                </div>

                <!-- Password Field -->
                <div class="input-group">
                    <label for="password">Password</label>
                    <div class="password-wrapper">
                        <input type="password" id="password" placeholder="Create a password" required>
                        <span id="togglePassword" class="eye-icon">
                            <iconify-icon icon="clarity:eye-show-line" width="20" height="20"></iconify-icon>
                        </span>
                    </div>
                </div>

                <!-- Terms and Conditions -->
                <div class="form-options">
                    <label class="remember-me">
                        <input type="checkbox" required> I agree to the Terms & Conditions
                    </label>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn-signin">Sign Up</button>
            </form>

            <!-- Linked back to your Sign In layout -->
            <p class="signup-redirect">Already have an account? <a href="login.html">Sign In</a></p>
        </div>
    </div>

    <script src="{{ asset('frontend/js/jquery-3.7.1.min.js') }}"></script>
    <script src="https://code.iconify.design/iconify-icon/3.0.0/iconify-icon.min.js"></script>
    <script src="{{ asset('frontend/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('frontend/js/jquery.countdown.js') }}"></script>
    <script src="{{ asset('frontend/js/slick.min.js') }}"></script>
    <script src="{{ asset('frontend/js/category-filter.js') }}"></script>
    <script src="{{ asset('frontend/js/syotimer.examples.js') }}"></script>
    <script src="{{ asset('frontend/js/venobox.min.js') }}"></script>
    <script src="{{ asset('frontend/js/app.js') }}"></script>
    <script src="{{ asset('frontend/js/zoomsl.js') }}"></script>

</body>
</html>