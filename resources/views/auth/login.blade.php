<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | QILMA COFFEE</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            background: #f7f5ef;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
        }

        .login-container {
            width: 100%;
            max-width: 950px;
            min-height: 560px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: white;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 10px 35px rgba(0,0,0,.10);
        }

        .login-image {
            background:
                linear-gradient(rgba(15,35,23,.55), rgba(15,35,23,.75)),
                url('https://images.unsplash.com/photo-1442512595331-e89e73853f31?auto=format&fit=crop&w=1000&q=85');
            background-size: cover;
            background-position: center;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 45px;
            color: white;
        }

        .login-image h1 {
            font-family: Georgia, serif;
            font-size: 38px;
            line-height: 1.2;
            margin-bottom: 15px;
        }

        .login-image h1 span {
            color: #e6bd55;
        }

        .login-image p {
            font-size: 13px;
            line-height: 1.8;
            color: #eee;
        }

        .login-form {
            padding: 55px 45px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .brand {
            font-size: 22px;
            font-weight: bold;
            letter-spacing: 2px;
            color: #183d2b;
            margin-bottom: 35px;
        }

        .brand span {
            color: #c49a36;
        }

        .login-form h2 {
            font-family: Georgia, serif;
            font-size: 30px;
            color: #183d2b;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #888;
            font-size: 12px;
            margin-bottom: 28px;
            line-height: 1.6;
        }

        .form-group {
            margin-bottom: 19px;
        }

        .form-group label {
            display: block;
            font-size: 12px;
            font-weight: bold;
            color: #183d2b;
            margin-bottom: 9px;
        }

        .form-group input {
            width: 100%;
            padding: 14px;
            border: 1px solid #ddd;
            border-radius: 7px;
            outline: none;
            font-size: 13px;
        }

        .form-group input:focus {
            border-color: #183d2b;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
            color: #666;
            margin-bottom: 22px;
        }

        .remember input {
            accent-color: #183d2b;
        }

        .login-button {
            width: 100%;
            padding: 15px;
            background: #183d2b;
            color: white;
            border: none;
            border-radius: 7px;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
            transition: .3s;
        }

        .login-button:hover {
            background: #28583e;
        }

        .register-text {
            text-align: center;
            margin-top: 22px;
            font-size: 12px;
            color: #888;
        }

        .register-text a {
            color: #183d2b;
            font-weight: bold;
            text-decoration: none;
        }

        .back-shop {
            text-align: center;
            margin-top: 25px;
        }

        .back-shop a {
            color: #183d2b;
            font-size: 12px;
            text-decoration: none;
        }

        .error-message {
            background: #f8d7da;
            color: #842029;
            padding: 12px;
            border-radius: 7px;
            font-size: 12px;
            margin-bottom: 18px;
        }

        .status-message {
            background: #d9eddf;
            color: #183d2b;
            padding: 12px;
            border-radius: 7px;
            font-size: 12px;
            margin-bottom: 18px;
        }

        @media(max-width: 650px) {
            body {
                padding: 15px;
            }

            .login-container {
                grid-template-columns: 1fr;
                max-width: 420px;
                min-height: auto;
            }

            .login-image {
                min-height: 180px;
                padding: 25px;
            }

            .login-image h1 {
                font-size: 27px;
            }

            .login-image p {
                font-size: 11px;
            }

            .login-form {
                padding: 32px 25px;
            }

            .brand {
                font-size: 19px;
                margin-bottom: 25px;
            }

            .login-form h2 {
                font-size: 26px;
            }
        }
    </style>
</head>

<body>

<div class="login-container">

    <section class="login-image">
        <h1>
            Welcome Back to
            <span>QILMA COFFEE.</span>
        </h1>

        <p>
            Your favorite coffee is waiting for you.
            Login to continue your coffee experience
            and manage your orders.
        </p>
    </section>

    <section class="login-form">

        <div class="brand">
            QILMA <span>COFFEE</span>
        </div>

        <h2>Welcome Back!</h2>

        <p class="subtitle">
            Please login to your customer account.
        </p>

        @if(session('status'))
            <div class="status-message">
                {{ session('status') }}
            </div>
        @endif

        @if($errors->any())
            <div class="error-message">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="form-group">
                <label for="email">Email Address</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Enter your email"
                    required
                    autofocus
                    autocomplete="username"
                >
            </div>

            <div class="form-group">
                <label for="password">Password</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter your password"
                    required
                    autocomplete="current-password"
                >
            </div>

            <label class="remember">
                <input type="checkbox" name="remember">
                Remember me
            </label>

            <button type="submit" class="login-button">
                LOGIN TO ACCOUNT
            </button>

        </form>

        <div class="register-text">
            Don't have an account?
            <a href="{{ route('register') }}">Create Account</a>
        </div>

        <div class="back-shop">
            <a href="{{ route('shop') }}">← Back to Shop</a>
        </div>

    </section>

</div>

</body>
</html>