<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'PCService') | PCService</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f8fafc;
            color: #1e293b;
        }

        /* Top Header */
        .top-header {
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 17px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-shrink: 0;
        }

        .brand-icon {
            width: 43px;
            height: 43px;
            background: #2563eb;
            color: white;
            border-radius: 10px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 16px;
            font-weight: bold;
        }

        .brand-name {
            font-size: 21px;
            font-weight: bold;
            color: #0f172a;
            letter-spacing: -0.5px;
        }

        .brand-subtitle {
            margin-top: 3px;
            font-size: 10px;
            color: #94a3b8;
            letter-spacing: 0.5px;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .staff-name {
            font-size: 13px;
            color: #475569;
        }

        .logout-button {
            padding: 9px 16px;
            border: 1px solid #fecaca;
            border-radius: 7px;
            background: #fef2f2;
            color: #dc2626;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.2s;
        }

        .logout-button:hover {
            background: #fee2e2;
            transform: translateY(-1px);
        }

        /* Navigation */
        .navigation-wrapper {
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 0 40px;
        }

        .navigation {
            display: flex;
            align-items: center;
            gap: 8px;
            overflow-x: auto;
        }

        .nav-link {
            display: block;
            padding: 17px 16px;
            color: #64748b;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            white-space: nowrap;
            border-bottom: 3px solid transparent;
            transition: 0.2s;
        }

        .nav-link:hover {
            color: #2563eb;
            background: #f8fafc;
        }

        .nav-link.active {
            color: #2563eb;
            border-bottom-color: #2563eb;
        }

        /* Main Content */
        .main-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 35px 40px;
            animation: fadeIn 0.4s ease;
        }

        .page-heading {
            margin-bottom: 28px;
        }

        .page-heading h1 {
            margin: 0 0 8px;
            font-size: 25px;
            color: #0f172a;
        }

        .page-heading p {
            margin: 0;
            color: #64748b;
            font-size: 14px;
        }

        /* Shared Cards */
        .card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 11px;
            padding: 22px;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.03);
            transition: transform 0.2s, box-shadow 0.2s;
        }

        /* Customer Form Width */
        .card.form-card {
            width: 100%;
            max-width: 650px;
            margin-left: auto;
            margin-right: auto;
            padding: 28px;
            box-sizing: border-box;
        }

        .card:hover {
            box-shadow: 0 5px 15px rgba(15, 23, 42, 0.06);
        }

        /* Shared Buttons */
        .primary-button {
            display: inline-block;
            padding: 11px 17px;
            background: #2563eb;
            color: #ffffff;
            border: none;
            border-radius: 7px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
        }

        .primary-button:hover {
            background: #1d4ed8;
            transform: translateY(-1px);
        }

        .secondary-button {
            display: inline-block;
            padding: 11px 17px;
            background: #f1f5f9;
            color: #334155;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
        }

        .secondary-button:hover {
            background: #e2e8f0;
        }

        /* PCService Button Animations */
        .pc-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: transform 0.2s ease,
                        box-shadow 0.2s ease,
                        background-color 0.2s ease;
            cursor: pointer;
        }

        .pc-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 12px rgba(0, 0, 0, 0.15);
        }

        .pc-button:active {
            transform: scale(0.96);
            box-shadow: none;
        }

        /* Reports Card Hover Animation */
        .hover-card {
            display: block;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .hover-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.12);
        }

        /* Tables */
        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        th {
            background: #f1f5f9;
            color: #475569;
            font-size: 12px;
            font-weight: 700;
            text-align: left;
            padding: 13px 12px;
        }

        td {
            padding: 13px 12px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 13px;
            color: #334155;
            overflow-wrap: anywhere;
        }

        tr:last-child td {
            border-bottom: none;
        }

        /* Forms */
        .form-group {
            margin-bottom: 19px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #334155;
            font-size: 13px;
            font-weight: 600;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            outline: none;
            font-family: Arial, sans-serif;
            font-size: 13px;
            background: #ffffff;
            color: #1e293b;
            transition: 0.2s;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        /* Alerts */
        .success-message {
            padding: 13px 16px;
            margin-bottom: 20px;
            border: 1px solid #bbf7d0;
            border-radius: 8px;
            background: #f0fdf4;
            color: #15803d;
            font-size: 13px;
        }

        .error-message {
            padding: 13px 16px;
            margin-bottom: 20px;
            border: 1px solid #fecaca;
            border-radius: 8px;
            background: #fef2f2;
            color: #b91c1c;
            font-size: 13px;
        }

        /* Footer */
        .app-footer {
            padding: 22px 40px;
            text-align: center;
            color: #94a3b8;
            font-size: 12px;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(8px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 700px) {
            .top-header {
                padding: 15px 18px;
                flex-wrap: wrap;
            }

            .navigation-wrapper {
                padding: 0 12px;
            }

            .main-container {
                padding: 25px 18px;
            }

            .header-right {
                width: 100%;
                justify-content: space-between;
            }

            .app-footer {
                padding: 20px 15px;
            }
        }



    </style>

    @stack('styles')
</head>

<body>

    <header class="top-header">

        <div class="brand">
            <div class="brand-icon">PC</div>

            <div>
                <div class="brand-name">PCService</div>
                <div class="brand-subtitle">COMPUTER REPAIR MANAGEMENT</div>
            </div>
        </div>

        <div class="header-right">
            <span class="staff-name">
                {{ Auth::user()->name }}
            </span>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout-button">Logout</button>
            </form>
        </div>

    </header>

    <div class="navigation-wrapper">
        <nav class="navigation">

            <a href="{{ route('dashboard') }}"
               class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                Overview
            </a>

            <a href="{{ route('customers.index') }}"
               class="nav-link {{ request()->routeIs('customers.*') ? 'active' : '' }}">
                Customers
            </a>

            <a href="{{ route('repairs.index') }}"
               class="nav-link {{ request()->routeIs('repairs.*') ? 'active' : '' }}">
                Repairs
            </a>

            <a href="{{ route('services.index') }}"
               class="nav-link {{ request()->routeIs('services.*') ? 'active' : '' }}">
                Services
            </a>

            <a href="{{ route('parts.index') }}"
               class="nav-link {{ request()->routeIs('parts.*') ? 'active' : '' }}">
                Parts
            </a>

            <a href="{{ route('billings.index') }}"
               class="nav-link {{ request()->routeIs('billings.*') ? 'active' : '' }}">
                Billing & Payments
            </a>

            <a href="{{ route('reports.index') }}"
               class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                Reports
            </a>

        </nav>
    </div>

    <main class="main-container">
        @yield('content')
    </main>

    <footer class="app-footer">
        PCService &copy; {{ date('Y') }} | Computer Repair Shop Management System
    </footer>

    @stack('scripts')

</body>
</html>
