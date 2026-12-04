@extends('layouts.app')

@section('title', 'Overview')

@section('content')

    <div class="page-heading">
        <div>
            <h1>Welcome back, {{ Auth::user()->name }}!</h1>
            <p>Here's an overview of your computer repair shop.</p>
        </div>
    </div>

    {{-- Statistics --}}
    <div class="dashboard-stats">

        <div class="stat-card">
            <div class="stat-label">Total Customers</div>
            <div class="stat-value">{{ $totalCustomers }}</div>
            <div class="stat-description">Registered customers</div>
        </div>

        <div class="stat-card">
            <div class="stat-label">Total Repairs</div>
            <div class="stat-value">{{ $totalRepairs }}</div>
            <div class="stat-description">All recorded repairs</div>
        </div>

        <div class="stat-card">
            <div class="stat-label">Pending Repairs</div>
            <div class="stat-value">{{ $pendingRepairs }}</div>
            <div class="stat-description">Awaiting service</div>
        </div>

        <div class="stat-card">
            <div class="stat-label">Revenue Collected</div>
            <div class="stat-value revenue-value">
                ₱{{ number_format($totalRevenue, 2) }}
            </div>
            <div class="stat-description">Total recorded payments</div>
        </div>

    </div>

    {{-- Dashboard Main Sections --}}
    <div class="dashboard-content">

        {{-- Repair Status --}}
        <div class="card status-card">

            <div class="section-heading">
                <div>
                    <h2>Repair Status Overview</h2>
                    <p>Monitor the progress of your repair jobs.</p>
                </div>
            </div>

            @php
                $pendingPercent = $totalRepairs > 0
                    ? ($pendingRepairs / $totalRepairs) * 100 : 0;

                $progressPercent = $totalRepairs > 0
                    ? ($inProgressRepairs / $totalRepairs) * 100 : 0;

                $completedPercent = $totalRepairs > 0
                    ? ($completedRepairs / $totalRepairs) * 100 : 0;
            @endphp

            <div class="status-item">
                <div class="status-label">
                    <span><span class="status-dot pending-dot"></span> Pending</span>
                    <strong>{{ $pendingRepairs }}</strong>
                </div>
                <div class="progress-track">
                    <div class="progress-fill pending-fill"
                         style="width: {{ $pendingPercent }}%">
                    </div>
                </div>
            </div>

            <div class="status-item">
                <div class="status-label">
                    <span><span class="status-dot progress-dot"></span> In Progress</span>
                    <strong>{{ $inProgressRepairs }}</strong>
                </div>
                <div class="progress-track">
                    <div class="progress-fill progress-fill-blue"
                         style="width: {{ $progressPercent }}%">
                    </div>
                </div>
            </div>

            <div class="status-item">
                <div class="status-label">
                    <span><span class="status-dot completed-dot"></span> Completed</span>
                    <strong>{{ $completedRepairs }}</strong>
                </div>
                <div class="progress-track">
                    <div class="progress-fill completed-fill"
                         style="width: {{ $completedPercent }}%">
                    </div>
                </div>
            </div>

        </div>

        {{-- Quick Actions --}}
        <div class="card quick-actions-card">

            <div class="section-heading">
                <div>
                    <h2>Quick Actions</h2>
                    <p>Common tasks for your repair shop.</p>
                </div>
            </div>

            <a href="{{ route('customers.create') }}" class="quick-action">
                <span class="action-icon">+</span>
                <span>
                    <strong>Register Customer</strong>
                    <small>Add a new customer record</small>
                </span>
                <span class="action-arrow">›</span>
            </a>

            <a href="{{ route('repairs.create') }}" class="quick-action">
                <span class="action-icon">+</span>
                <span>
                    <strong>Create Repair</strong>
                    <small>Register a new repair job</small>
                </span>
                <span class="action-arrow">›</span>
            </a>

            <a href="{{ route('billings.index') }}" class="quick-action">
                <span class="action-icon">₱</span>
                <span>
                    <strong>Manage Payments</strong>
                    <small>View bills and payment records</small>
                </span>
                <span class="action-arrow">›</span>
            </a>

        </div>

    </div>

@endsection

@push('styles')
<style>
    .dashboard-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 18px;
        margin-bottom: 25px;
    }

    .stat-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 11px;
        padding: 22px;
        transition: transform 0.2s, box-shadow 0.2s;
        animation: fadeIn 0.5s ease;
    }

    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 7px 18px rgba(15, 23, 42, 0.07);
    }

    .stat-label {
        color: #64748b;
        font-size: 13px;
        font-weight: 600;
    }

    .stat-value {
        margin-top: 13px;
        color: #0f172a;
        font-size: 29px;
        font-weight: bold;
        overflow-wrap: anywhere;
    }

    .revenue-value {
        font-size: 23px;
        color: #2563eb;
    }

    .stat-description {
        margin-top: 8px;
        color: #94a3b8;
        font-size: 12px;
    }

    .dashboard-content {
        display: grid;
        grid-template-columns: 1.2fr 1fr;
        gap: 20px;
        align-items: start;
    }

    .section-heading {
        margin-bottom: 25px;
    }

    .section-heading h2 {
        margin: 0 0 7px;
        color: #1e293b;
        font-size: 17px;
    }

    .section-heading p {
        margin: 0;
        color: #94a3b8;
        font-size: 12px;
    }

    .status-item {
        margin-bottom: 23px;
    }

    .status-item:last-child {
        margin-bottom: 0;
    }

    .status-label {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
        font-size: 13px;
        color: #475569;
    }

    .status-label strong {
        color: #1e293b;
    }

    .status-dot {
        display: inline-block;
        width: 9px;
        height: 9px;
        border-radius: 50%;
        margin-right: 7px;
    }

    .pending-dot {
        background: #f59e0b;
    }

    .progress-dot {
        background: #3b82f6;
    }

    .completed-dot {
        background: #16a34a;
    }

    .progress-track {
        width: 100%;
        height: 9px;
        background: #f1f5f9;
        border-radius: 20px;
        overflow: hidden;
    }

    .progress-fill {
        height: 100%;
        border-radius: 20px;
        animation: growBar 0.9s ease;
    }

    .pending-fill {
        background: #f59e0b;
    }

    .progress-fill-blue {
        background: #3b82f6;
    }

    .completed-fill {
        background: #16a34a;
    }

    .quick-action {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 13px 10px;
        margin-bottom: 10px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        color: #1e293b;
        text-decoration: none;
        transition: background 0.2s, border-color 0.2s, transform 0.2s;
    }

    .quick-action:hover {
        background: #eff6ff;
        border-color: #bfdbfe;
        transform: translateX(3px);
    }

    .action-icon {
        width: 37px;
        height: 37px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border-radius: 8px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 20px;
        font-weight: bold;
    }

    .quick-action strong {
        display: block;
        font-size: 13px;
        margin-bottom: 4px;
    }

    .quick-action small {
        color: #94a3b8;
        font-size: 11px;
    }

    .action-arrow {
        margin-left: auto;
        color: #94a3b8;
        font-size: 22px;
    }

    @keyframes growBar {
        from { width: 0; }
    }

    @media (max-width: 950px) {
        .dashboard-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .dashboard-content {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 480px) {
        .dashboard-stats {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush
