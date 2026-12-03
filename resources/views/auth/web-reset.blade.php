<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password | IT Members Association</title>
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

        .reset-card {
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
            color: #172b4d;
        }

        .description {
            margin: 0 0 25px;
            text-align: center;
            color: #718096;
            font-size: 14px;
            line-height: 1.7;
        }

        .field {
            margin-bottom: 18px;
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
        }

        input:focus {
            border-color: #3376f2;
            box-shadow: 0 0 0 3px rgba(51, 118, 242, .10);
        }

        button {
            width: 100%;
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

        .error {
            margin-bottom: 18px;
            padding: 12px;
            border-radius: 8px;
            background: #fff1f2;
            color: #be123c;
            font-size: 14px;
            line-height: 1.5;
        }

        .back-link {
            display: block;
            margin-top: 22px;
            text-align: center;
            color: #3376f2;
            font-size: 14px;
            text-decoration: none;
        }

        @media (max-width: 480px) {
            .reset-card {
                padding: 27px 21px;
            }

            h1 {
                font-size: 23px;
            }
        }
    </style>
</head>

<body>
    <main class="reset-card">

        <img
            src="{{ asset('assets/img/logo1.webp') }}"
            alt="IT Members Association"
            class="logo"
        >

        <h1>Reset Your Password</h1>

        <p class="description">
            Create a new password for your account.
        </p>

        @if ($errors->any())
            <div class="error" role="alert">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('password.update') }}">
            @csrf

            <input type="hidden" name="token" value="{{ $token }}">

            <div class="field">
                <label for="email">Email Address</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email', request('email')) }}"
                    autocomplete="email"
                    maxlength="255"
                    required
                    autofocus
                >
            </div>

            <div class="field">
                <label for="password">New Password</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter your new password"
                    autocomplete="new-password"
                    minlength="8"
                    required
                >
            </div>

            <div class="field">
                <label for="password_confirmation">
                    Confirm New Password
                </label>

                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    placeholder="Re-enter your new password"
                    autocomplete="new-password"
                    minlength="8"
                    required
                >
            </div>

            <button type="submit">
                Update Password
            </button>
        </form>

        <a href="{{ url('/membership') }}" class="back-link">
            ← Back to Sign In
        </a>

    </main>
</body>
</html>
