<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PCService | Staff Login</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: Arial, sans-serif;
            background: #f1f5f9;
        }

        .login-container {
            width: 100%;
            max-width: 420px;
            padding: 42px 38px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            box-shadow: 0 12px 35px rgba(15, 23, 42, 0.08);
            animation: fadeUp 0.5s ease;
        }

        .brand {
            text-align: center;
            margin-bottom: 32px;
        }

        .brand-icon {
            width: 58px;
            height: 58px;
            margin: 0 auto 15px;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #2563eb;
            color: #ffffff;
            border-radius: 12px;
            font-size: 21px;
            font-weight: bold;
            letter-spacing: -1px;
        }

        .brand h1 {
            margin: 0;
            color: #0f172a;
            font-size: 27px;
            font-weight: 700;
            letter-spacing: -0.7px;
        }

        .brand p {
            margin: 8px 0 0;
            color: #64748b;
            font-size: 13px;
        }

        .welcome {
            margin-bottom: 25px;
        }

        .welcome h2 {
            margin: 0 0 7px;
            color: #1e293b;
            font-size: 19px;
        }

        .welcome p {
            margin: 0;
            color: #64748b;
            font-size: 13px;
        }

        .alert-error {
            padding: 12px 14px;
            margin-bottom: 20px;
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-radius: 8px;
            color: #b91c1c;
            font-size: 13px;
            line-height: 1.5;
            animation: fadeUp 0.3s ease;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #334155;
            font-size: 13px;
            font-weight: 600;
        }

        input:not([type="checkbox"]) {
            width: 100%;
            height: 46px;
            padding: 0 13px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            outline: none;
            background: #ffffff;
            color: #1e293b;
            font-size: 14px;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        input::placeholder {
            color: #94a3b8;
        }

        input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }

        input.is-invalid {
            border-color: #dc2626;
        }

        .show-password {
            display: flex;
            align-items: center;
            gap: 7px;
            margin-top: 10px;
            color: #64748b;
            font-size: 12px;
            cursor: pointer;
            width: fit-content;
        }

        .show-password input {
            width: 14px;
            height: 14px;
            margin: 0;
            accent-color: #2563eb;
            cursor: pointer;
        }

        button {
            width: 100%;
            height: 46px;
            margin-top: 5px;
            border: none;
            border-radius: 8px;
            background: #2563eb;
            color: #ffffff;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s, transform 0.2s, box-shadow 0.2s;
        }

        button:hover {
            background: #1d4ed8;
            transform: translateY(-2px);
            box-shadow: 0 5px 12px rgba(37, 99, 235, 0.2);
        }

        button:active {
            transform: translateY(0);
        }

        .footer {
            margin-top: 28px;
            padding-top: 18px;
            border-top: 1px solid #e2e8f0;
            text-align: center;
            color: #94a3b8;
            font-size: 12px;
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(15px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 480px) {
            .login-container {
                padding: 32px 24px;
            }
        }
    </style>
</head>

<body>

    <div class="login-container">

        <div class="brand">
            <div class="brand-icon">PC</div>

            <h1>PCService</h1>
            <p>Computer Repair Shop Management System</p>
        </div>

        <div class="welcome">
            <h2>Welcome Back</h2>
            <p>Sign in to access your staff dashboard.</p>
        </div>

        @if ($errors->any())
            <div class="alert-error" role="alert">
                <strong>Login failed!</strong><br>
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ url('/login') }}">
            @csrf

            <div class="form-group">
                <label for="email">Email Address</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Enter your email address"
                    value="{{ old('email') }}"
                    class="{{ $errors->has('email') ? 'is-invalid' : '' }}"
                    autocomplete="username"
                    required
                    autofocus
                >
            </div>

            <div class="form-group">
                <label for="password">Password</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter your password"
                    autocomplete="current-password"
                    required
                >

                <label class="show-password" for="showPassword">
                    <input
                        type="checkbox"
                        id="showPassword"
                        onclick="togglePassword()"
                    >
                    Show Password
                </label>
            </div>

            <button type="submit">Sign In</button>
        </form>

        <div class="footer">
            PCService &copy; {{ date('Y') }} | Authorized Staff Only
        </div>

    </div>

    <script>
        function togglePassword() {
            const password = document.getElementById('password');
            const checkbox = document.getElementById('showPassword');

            password.type = checkbox.checked ? 'text' : 'password';
        }
    </script>

</body>
</html>