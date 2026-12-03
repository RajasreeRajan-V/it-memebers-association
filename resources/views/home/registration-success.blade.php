<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Successfully Completed</title>

    <link rel="stylesheet" href="{{ asset('css/tln-responsive.css') }}">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif;
            color: #374151;
            -webkit-font-smoothing: antialiased;
        }

        .success-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 32px 16px;
            background: linear-gradient(135deg, #f0fdf4, #eff6ff);
        }

        .success-card {
            width: 100%;
            max-width: 440px;
            padding: 32px;
            text-align: center;
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        /* Icon */
        .success-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #dcfce7;
            border-radius: 50%;
        }

        .success-icon svg {
            width: 40px;
            height: 40px;
            color: #16a34a;
        }

        /* Text */
        .success-title {
            margin: 0 0 12px;
            font-size: 24px;
            font-weight: 700;
            color: #15803d;
        }

        .success-text {
            margin: 0 0 24px;
            line-height: 1.6;
            color: #4b5563;
        }

        /* Investor notice */
        .success-notice {
            margin-bottom: 24px;
            padding: 16px;
            font-size: 14px;
            text-align: left;
            color: #854d0e;
            background: #fefce8;
            border: 1px solid #fde68a;
            border-radius: 8px;
        }

        /* Details box */
        .success-details {
            margin-bottom: 24px;
            padding: 20px;
            font-size: 14px;
            text-align: left;
            background: #f9fafb;
            border-radius: 12px;
        }

        .success-row {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding: 10px 0;
            border-bottom: 1px solid #e5e7eb;
        }

        .success-row:first-child {
            padding-top: 0;
        }

        .success-row:last-child {
            padding-bottom: 0;
            border-bottom: none;
        }

        .success-label {
            font-weight: 600;
            color: #111827;
        }

        .success-value {
            text-align: right;
            word-break: break-all;
        }

        /* Button */
        .success-btn {
            display: block;
            width: 100%;
            padding: 12px 16px;
            font-size: 16px;
            font-weight: 600;
            text-align: center;
            text-decoration: none;
            color: #ffffff;
            background: #4f46e5;
            border-radius: 8px;
            transition: background 0.2s;
        }

        .success-btn:hover {
            background: #4338ca;
        }

        .success-btn:focus-visible {
            outline: 3px solid #a5b4fc;
            outline-offset: 2px;
        }

        .success-footer {
            margin: 24px 0 0;
            font-size: 12px;
            color: #9ca3af;
        }

        @media (max-width: 480px) {
            .success-card {
                padding: 24px 20px;
            }

            .success-title {
                font-size: 21px;
            }
        }
    </style>
</head>

<body>

    <div class="success-page">

        <div class="success-card">

            <!-- Success Icon -->
            <div class="success-icon">
                <svg fill="none"
                     stroke="currentColor"
                     stroke-width="2.5"
                     viewBox="0 0 24 24">
                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M5 13l4 4L19 7" />
                </svg>
            </div>

            <!-- Success Heading -->
            <h1 class="success-title">Registration Successfully Completed!</h1>

            <p class="success-text">
                Congratulations, <strong>{{ $user->name }}</strong>!
                Your {{ ucfirst($user->role) }} account has been successfully registered.
                Thank you for joining Tech Leaders Network.
            </p>

            <!-- Investor Verification Message -->
            @if($user->role === 'investor')
                <div class="success-notice">
                    Your account is awaiting admin verification.
                    Once approved, you can sign in using your registered email and password.
                </div>
            @endif

            <!-- Registration Details -->
            <div class="success-details">

                <div class="success-row">
                    <span class="success-label">Name</span>
                    <span class="success-value">{{ $user->name }}</span>
                </div>

                <div class="success-row">
                    <span class="success-label">Email</span>
                    <span class="success-value">{{ $user->email }}</span>
                </div>

                <div class="success-row">
                    <span class="success-label">Role</span>
                    <span class="success-value">{{ ucfirst($user->role) }}</span>
                </div>

            </div>

            <!-- Navigation -->
            @if($user->role !== 'investor')
                <a href="{{ route('membership') }}" class="success-btn">Go to Login</a>
            @else
                <a href="{{ url('/') }}" class="success-btn">Back to Home</a>
            @endif

            <p class="success-footer">
                Thank you for becoming a part of Tech Leaders Network.
            </p>

        </div>
    </div>

</body>
</html>