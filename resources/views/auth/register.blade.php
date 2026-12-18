<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register | QILMA COFFEE</title>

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
            justify-content: center;
            align-items: center;
            padding: 25px;
        }

        .register-container {
            width: 100%;
            max-width: 950px;
            min-height: 600px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: white;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 10px 35px rgba(0,0,0,.10);
        }

        .register-image {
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

        .register-image h1 {
            font-family: Georgia, serif;
            font-size: 38px;
            line-height: 1.2;
            margin-bottom: 18px;
        }

        .register-image h1 span {
            color: #e6bd55;
        }

        .register-image p {
            font-size: 13px;
            line-height: 1.8;
            color: #eee;
        }

        .register-form {
            padding: 45px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .brand {
            font-size: 22px;
            font-weight: bold;
            letter-spacing: 2px;
            color: #183d2b;
            margin-bottom: 27px;
        }

        .brand span {
            color: #c49a36;
        }

        .register-form h2 {
            font-family: Georgia, serif;
            font-size: 29px;
            color: #183d2b;
            margin-bottom: 9px;
        }

        .subtitle {
            color: #888;
            font-size: 12px;
            line-height: 1.6;
            margin-bottom: 23px;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-group label {
            display: block;
            font-size: 12px;
            font-weight: bold;
            color: #183d2b;
            margin-bottom: 8px;
        }

        .form-group input {
            width: 100%;
            padding: 13px;
            border: 1px solid #ddd;
            border-radius: 7px;
            outline: none;
            font-size: 13px;
        }

        .form-group input:focus {
            border-color: #183d2b;
        }

        .register-button {
            width: 100%;
            padding: 15px;
            background: #183d2b;
            color: white;
            border: none;
            border-radius: 7px;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 7px;
            transition: .3s;
        }

        .register-button:hover {
            background: #28583e;
        }

        .login-text {
            text-align: center;
            margin-top: 20px;
            font-size: 12px;
            color: #888;
        }

        .login-text a {
            color: #183d2b;
            font-weight: bold;
            text-decoration: none;
        }

        .back-shop {
            text-align: center;
            margin-top: 22px;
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
            margin-bottom: 17px;
        }

        .error-message ul {
            padding-left: 17px;
        }

        @media(max-width: 650px) {
            body {
                padding: 15px;
            }

            .register-container {
                grid-template-columns: 1fr;
                max-width: 420px;
            }

            .register-image {
                min-height: 175px;
                padding: 25px;
            }

            .register-image h1 {
                font-size: 27px;
            }

            .register-image p {
                font-size: 11px;
            }

            .register-form {
                padding: 30px 25px;
            }

            .brand {
                font-size: 19px;
                margin-bottom: 23px;
            }

            .register-form h2 {
                font-size: 25px;
            }
        }
    </style>
</head>

<body>

<div class="register-container">

    <section class="register-image">
        <h1>
            Join The
            <span>QILMA COFFEE</span>
            Experience.
        </h1>

        <p>
            Create your account and discover your favorite
            coffee, refreshing drinks, and delicious food.
            Your coffee journey starts here!
        </p>
    </section>

    <section class="register-form">

        <div class="brand">
            QILMA <span>COFFEE</span>
        </div>

        <h2>Create Account</h2>

        <p class="subtitle">
            Register now and become part of QILMA COFFEE.
        </p>

        @if($errors->any())
            <div class="error-message">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="form-group">
                <label for="name">Full Name</label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Enter your full name"
                    required
                    autocomplete="name"
                    autofocus
                >
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Enter your email"
                    required
                    autocomplete="username"
                >
            </div>

            <div class="form-group">
                <label for="password">Password</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Create a password"
                    required
                    autocomplete="new-password"
                >
            </div>

            <div class="form-group">
                <label for="password_confirmation">
                    Confirm Password
                </label>

                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    placeholder="Confirm your password"
                    required
                    autocomplete="new-password"
                >
            </div>

            <button type="submit" class="register-button">
                CREATE ACCOUNT
            </button>

        </form>

        <div class="login-text">
            Already have an account?
            <a href="{{ route('login') }}">Login Here</a>
        </div>

        <div class="back-shop">
            <a href="{{ route('shop') }}">← Back to Shop</a>
        </div>

    </section>

</div>

</body>
</html>