<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account | EasyCanteen</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            min-height: 100vh;
            background: #f0fdf4;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
        }

        .register-container {
            width: 100%;
            max-width: 1000px;
            min-height: 650px;
            background: white;
            display: grid;
            grid-template-columns: 1fr 1fr;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(22, 101, 52, 0.12);
        }

        /* LEFT PANEL */

        .left-panel {
            background: linear-gradient(145deg, #14532d, #15803d, #16a34a);
            color: white;
            padding: 55px 45px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .left-panel::before {
            content: "";
            position: absolute;
            width: 280px;
            height: 280px;
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: 50%;
            top: -100px;
            right: -100px;
        }

        .left-panel::after {
            content: "";
            position: absolute;
            width: 220px;
            height: 220px;
            background: rgba(255,255,255,0.06);
            border-radius: 50%;
            bottom: -80px;
            left: -80px;
        }

        .brand {
            font-size: 25px;
            font-weight: 800;
            position: relative;
            z-index: 1;
        }

        .brand span {
            color: #bbf7d0;
        }

        .welcome-content {
            position: relative;
            z-index: 1;
        }

        .food-icon {
            font-size: 65px;
            margin-bottom: 25px;
        }

        .welcome-content h1 {
            font-size: 36px;
            line-height: 1.25;
            margin-bottom: 18px;
        }

        .welcome-content p {
            font-size: 14px;
            line-height: 1.8;
            color: #dcfce7;
            max-width: 340px;
        }

        .features {
            position: relative;
            z-index: 1;
            display: flex;
            flex-direction: column;
            gap: 13px;
        }

        .feature {
            font-size: 13px;
            color: #ecfdf5;
        }

        /* RIGHT PANEL */

        .right-panel {
            padding: 45px 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-heading {
            margin-bottom: 25px;
        }

        .form-heading h2 {
            color: #14532d;
            font-size: 29px;
            margin-bottom: 10px;
        }

        .form-heading p {
            color: #64748b;
            font-size: 13px;
            line-height: 1.6;
        }

        .form-group {
            margin-bottom: 17px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: #334155;
            margin-bottom: 8px;
        }

        .input-box {
            position: relative;
        }

        .input-box input {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid #d1d5db;
            border-radius: 10px;
            font-size: 13px;
            outline: none;
            transition: 0.3s;
            background: #fafffb;
        }

        .input-box input:focus {
            border-color: #16a34a;
            box-shadow: 0 0 0 3px rgba(22,163,74,0.10);
        }

        .password-input {
            padding-right: 65px !important;
        }

        .toggle-password {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: #15803d;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
        }

        .register-btn {
            width: 100%;
            padding: 14px;
            background: #15803d;
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 8px;
        }

        .register-btn:hover {
            background: #166534;
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(22,101,52,0.18);
        }

        .error-message {
            background: #fef2f2;
            color: #b91c1c;
            border: 1px solid #fecaca;
            padding: 11px;
            border-radius: 9px;
            font-size: 12px;
            margin-bottom: 17px;
        }

        .login-text {
            text-align: center;
            margin-top: 20px;
            color: #64748b;
            font-size: 12px;
        }

        .login-text a {
            color: #15803d;
            font-weight: 700;
            text-decoration: none;
        }

        .login-text a:hover {
            text-decoration: underline;
        }

        .footer-text {
            text-align: center;
            color: #94a3b8;
            font-size: 10px;
            margin-top: 25px;
        }

        @media (max-width: 750px) {
            body {
                padding: 15px;
            }

            .register-container {
                grid-template-columns: 1fr;
                max-width: 470px;
            }

            .left-panel {
                min-height: 230px;
                padding: 28px;
            }

            .welcome-content {
                margin-top: 30px;
            }

            .welcome-content h1 {
                font-size: 27px;
            }

            .food-icon {
                font-size: 40px;
                margin-bottom: 12px;
            }

            .features {
                display: none;
            }

            .right-panel {
                padding: 35px 28px;
            }

            .form-heading h2 {
                font-size: 25px;
            }
        }
    </style>
</head>

<body>

<div class="register-container">

    <!-- LEFT PANEL -->

    <div class="left-panel">

        <div class="brand">
            🌿 Easy<span>Canteen</span>
        </div>

        <div class="welcome-content">

            <div class="food-icon">🍕</div>

            <h1>Join EasyCanteen.<br>Enjoy More.</h1>

            <p>
                Create your student account and make your campus
                food experience faster, easier and more convenient.
            </p>

        </div>

        <div class="features">
            <div class="feature">✓ Discover your favourite food</div>
            <div class="feature">✓ Order without waiting in queues</div>
            <div class="feature">✓ Track your pickup orders</div>
        </div>

    </div>


    <!-- RIGHT PANEL -->

    <div class="right-panel">

        <div class="form-heading">
            <h2>Create Account ✨</h2>
            <p>Enter your details to get started with EasyCanteen.</p>
        </div>

        @if($errors->any())
            <div class="error-message">
                @foreach($errors->all() as $error)
                    <div>• {{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ url('/register') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="name">Full Name</label>

                <div class="input-box">
                    <input
                        type="text"
                        id="name"
                        name="name"
                        placeholder="Enter your full name"
                        value="{{ old('name') }}"
                        required
                        autocomplete="name"
                    >
                </div>
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>

                <div class="input-box">
                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Enter your email address"
                        value="{{ old('email') }}"
                        required
                        autocomplete="email"
                    >
                </div>
            </div>

            <div class="form-group">
                <label for="password">Password</label>

                <div class="input-box">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="password-input"
                        placeholder="Create a password"
                        required
                        autocomplete="new-password"
                    >

                    <button
                        type="button"
                        class="toggle-password"
                        onclick="togglePassword('password', this)"
                    >
                        SHOW
                    </button>
                </div>
            </div>

            <div class="form-group">
                <label for="password_confirmation">Confirm Password</label>

                <div class="input-box">
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        class="password-input"
                        placeholder="Re-enter your password"
                        required
                        autocomplete="new-password"
                    >

                    <button
                        type="button"
                        class="toggle-password"
                        onclick="togglePassword('password_confirmation', this)"
                    >
                        SHOW
                    </button>
                </div>
            </div>

            <button type="submit" class="register-btn">
                Create My Account →
            </button>

        </form>

        <div class="login-text">
            Already have an account?
            <a href="{{ url('/login') }}">Login Here</a>
        </div>

        <div class="footer-text">
            © {{ date('Y') }} EasyCanteen. All rights reserved.
        </div>

    </div>

</div>

<script>
    function togglePassword(id, button) {
        const password = document.getElementById(id);

        if (password.type === 'password') {
            password.type = 'text';
            button.textContent = 'HIDE';
        } else {
            password.type = 'password';
            button.textContent = 'SHOW';
        }
    }
</script>

</body>
</html>