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

   <div class="eco-auth-wrapper">
    <div class="eco-auth-container">
        <div class="eco-auth-card">
            <h2 class="eco-auth-title">Sign In</h2>
            <p class="eco-auth-subtitle">Welcome back! Please enter your details.</p>

            <form id="ecoLoginForm">
                <div class="eco-auth-field-group">
                    <label for="ecoEmail">Email Address</label>
                    <input type="email" id="ecoEmail" placeholder="Enter your email" required>
                </div>

                <div class="eco-auth-field-group">
                    <label for="ecoPassword">Password</label>
                    <div class="eco-auth-password-box">
                        <input type="password" id="ecoPassword" placeholder="Enter your password" required>
                        <span id="ecoTogglePassword" class="eco-auth-eye-icon">
                            <iconify-icon icon="clarity:eye-show-line" width="20" height="20"></iconify-icon>
                        </span>
                    </div>
                </div>

                <div class="eco-auth-options-row">
                    <label class="eco-auth-remember-label">
                        <input type="checkbox" id="ecoRememberMe"> Remember me
                    </label>
                    <a href="#" class="eco-auth-forgot-link">Forgot password?</a>
                </div>

                <button type="submit" class="eco-auth-submit-btn">Sign In</button>
            </form>

            <p class="eco-auth-switch-page">Don't have an account? <a href="signup.html">Sign Up</a></p>
        </div>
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