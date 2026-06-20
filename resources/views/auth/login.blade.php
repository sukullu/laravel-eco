@extends('layouts.frontendLayout')

@section('title')
    Login
@endsection

@section('content')

    <style>
        .login-container {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 70vh;
            background-color: #f4f6f8;
            padding: 40px 15px;
        }
        .login-card {
            background: #ffffff;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            width: 100%;
            max-width: 450px;
        }
        .login-card h2 {
            margin-bottom: 5px;
            font-weight: 600;
            color: #1a1a1a;
        }
        .subtitle {
            color: #666;
            margin-bottom: 25px;
            font-size: 14px;
        }
        .input-group {
            margin-bottom: 20px;
            display: flex;
            flex-direction: column;
        }
        .input-group label {
            margin-bottom: 8px;
            font-weight: 500;
            font-size: 14px;
            color: #333;
        }
        .input-group input {
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            outline: none;
            transition: border-color 0.2s;
        }
        .input-group input:focus {
            border-color: #00b159; /* Ecobazar এর থিম কালার */
        }
        .password-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }
        .password-wrapper input {
            width: 100%;
            padding-right: 40px;
        }
        .eye-icon {
            position: absolute;
            right: 12px;
            cursor: pointer;
            color: #888;
            display: flex;
            align-items: center;
        }
        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            font-size: 14px;
        }
        .remember-me {
            display: flex;
            align-items: center;
            gap: 5px;
            cursor: pointer;
        }
        .forgot-pass {
            color: #00b159;
            text-decoration: none;
        }
        .btn-signin {
            width: 100%;
            padding: 14px;
            background: #00b159;
            color: #fff;
            border: none;
            border-radius: 5px;
            font-weight: 600;
            cursor: pointer;
            font-size: 16px;
            transition: background 0.2s;
        }
        .btn-signin:hover {
            background: #008f47;
        }
        .signup-redirect {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
            color: #666;
        }
        .signup-redirect a {
            color: #00b159;
            text-decoration: none;
            font-weight: 500;
        }
    </style>

    <div class="login-container">
        <div class="login-card">
            <h2>Sign In</h2>
            <p class="subtitle">Welcome back! Please enter your details.</p>

            <form id="loginForm">
                <div class="input-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" placeholder="Enter your email" required>
                </div>

                <div class="input-group">
                    <label for="password">Password</label>
                    <div class="password-wrapper">
                        <input type="password" id="password" placeholder="Enter your password" required>
                        <span id="togglePassword" class="eye-icon">
                            <iconify-icon icon="clarity:eye-show-line" width="20" height="20"></iconify-icon>
                        </span>
                    </div>
                </div>

                <div class="form-options">
                    <label class="remember-me">
                        <input type="checkbox"> Remember me
                    </label>
                    <a href="#" class="forgot-pass">Forgot password?</a>
                </div>

                <button type="submit" class="btn-signin">Sign In</button>
            </form>

            <p class="signup-redirect">Don't have an account? <a href="#">Sign Up</a></p>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const togglePassword = document.querySelector('#togglePassword');
            const password = document.querySelector('#password');

            if(togglePassword && password) {
                togglePassword.addEventListener('click', function () {
                    const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
                    password.setAttribute('type', type);
                    
                    // আইকন পরিবর্তন করার জন্য
                    const icon = this.querySelector('iconify-icon');
                    if(type === 'text') {
                        icon.setAttribute('icon', 'clarity:eye-hide-line');
                    } else {
                        icon.setAttribute('icon', 'clarity:eye-show-line');
                    }
                });
            }
        });
    </script>

@endsection