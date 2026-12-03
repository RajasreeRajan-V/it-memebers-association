<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password | IT Members Association</title>
    <link rel="stylesheet" href="{{ asset('css/tln-responsive.css') }}">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            font-family: Inter, Arial, sans-serif;
            background: #f5f8ff;
            color: #263248;
        }

        .forgot-card {
            width: 100%;
            max-width: 430px;
            padding: 36px;
            background: #fff;
            border: 1px solid #e7ecf5;
            border-radius: 18px;
            box-shadow: 0 12px 40px rgba(35, 68, 130, .08);
        }

        .logo {
            width: 65px;
            height: 65px;
            object-fit: contain;
            display: block;
            margin: 0 auto 20px;
        }

        h1 {
            margin: 0 0 10px;
            text-align: center;
            font-size: 25px;
            font-weight: 700;
            color: #172b4d;
        }

        .description {
            margin: 0 0 26px;
            text-align: center;
            color: #718096;
            font-size: 14px;
            line-height: 1.7;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: 600;
        }

        input {
            width: 100%;
            min-width: 0;
            padding: 13px 14px;
            border: 1px solid #dce3ef;
            border-radius: 9px;
            outline: none;
            font-size: 16px;
            background: #fff;
        }

        input:focus {
            border-color: #3376f2;
            box-shadow: 0 0 0 3px rgba(51, 118, 242, .10);
        }

        button {
            width: 100%;
            margin-top: 20px;
            padding: 13px 16px;
            border: 0;
            border-radius: 9px;
            background: #3376f2;
            color: #fff;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
        }

        button:hover {
            background: #2463d9;
        }

        .message {
            margin-bottom: 18px;
            padding: 12px;
            border-radius: 8px;
            font-size: 14px;
            line-height: 1.5;
        }

        .success {
            background: #ecfdf3;
            color: #167447;
        }

        .error {
            background: #fff1f2;
            color: #be123c;
        }

        .back-link {
            display: block;
            margin-top: 22px;
            text-align: center;
            color: #3376f2;
            font-size: 14px;
            text-decoration: none;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        @media (max-width: 480px) {
            .forgot-card {
                padding: 27px 21px;
            }

            h1 {
                font-size: 23px;
            }
        }
    </style>
</head>

<body>
    <main class="forgot-card">

        <img
            src="{{ asset('assets/img/logo1.webp') }}"
            alt="IT Members Association"
            class="logo"
        >

        <h1>Forgot Password?</h1>

        <p class="description">
            Enter your registered email address and we'll send you
            a link to reset your password.
        </p>

        @if (session('status'))
            <div class="message success" role="status">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="message error" role="alert">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <label for="email">Registered Email Address</label>

            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="Enter your email address"
                autocomplete="email"
                maxlength="255"
                required
                autofocus
            >

            <button type="submit">
                Send Reset Link
            </button>
        </form>

        <a href="{{ url('/membership') }}" class="back-link">
            ← Back to Sign In
        </a>

    </main>
</body>
</html>
