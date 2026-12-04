@extends('layouts.app')

@push('styles')
<style>
    /* Reports Card Hover Animation */
    .hover-card {
        display: block;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .hover-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.12);
    }

    .statistics-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 18px;
        margin-bottom: 30px;
    }

    .statistics-grid .card {
        min-width: 0;
        box-sizing: border-box;
    }

    .statistics-grid .card p {
        display: block;
        margin: 0;
        color: #6b7280;
    }

    .statistics-grid .card h2 {
        display: block;
        margin: 10px 0 0;
    }

    .report-section {
        margin-bottom: 30px;
    }

    .report-table-wrapper {
        overflow-x: auto;
    }

    @media (max-width: 600px) {
        .statistics-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')

<div class="page-heading">
    <h2 style="margin:0;">Reports & Analytics</h2>
    <p style="margin:6px 0 0;color:#6b7280;">
        Overview of computer repair shop operations.
    </p>
</div>

<h3 style="margin-bottom:15px;">General Statistics</h3>

<div class="statistics-grid">

    <div class="card hover-card" style="border-left:5px solid #2563eb;">
        <p>Total Customers</p>
        <h2>{{ $totalCustomers }}</h2>
    </div>

    <div class="card hover-card" style="border-left:5px solid #16a34a;">
        <p>Total Repairs</p>
        <h2>{{ $totalRepairs }}</h2>
    </div>

    <div class="card hover-card" style="border-left:5px solid #f97316;">
        <p>Total Revenue</p>
        <h2>₱{{ number_format($totalRevenue, 2) }}</h2>
    </div>

    <div class="card hover-card" style="border-left:5px solid #eab308;">
        <p>Pending Repairs</p>
        <h2>{{ $pendingRepairs }}</h2>
    </div>

    <div class="card hover-card" style="border-left:5px solid #8b5cf6;">
        <p>In Progress</p>
        <h2>{{ $inProgressRepairs }}</h2>
    </div>

    <div class="card hover-card" style="border-left:5px solid #06b6d4;">
        <p>Completed Repairs</p>
        <h2>{{ $completedRepairs }}</h2>
    </div>

</div>

<div class="report-section">

    <h3 style="margin-bottom:15px;">Outstanding Balances</h3>

    <div class="card hover-card" style="border-left:5px solid #dc2626;width:100%;box-sizing:border-box;">
        <p style="margin:0;color:#6b7280;">Total Unpaid Balance</p>

        <h2 style="margin:10px 0 0;color:#dc2626;">
            ₱{{ number_format($totalOutstanding, 2) }}
        </h2>
    </div>

</div>

<div class="report-section">

    <h3 style="margin-bottom:15px;">Most Used Services</h3>

    <div class="card">
        <div class="report-table-wrapper">

            <table style="width:100%;border-collapse:collapse;table-layout:fixed;">

                <thead>
                    <tr style="background:#e5e7eb;">
                        <th style="width:70%;padding:12px;text-align:left;">Service Name</th>
                        <th style="width:30%;padding:12px;text-align:left;">Times Used</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($services as $service)
                        <tr style="border-bottom:1px solid #ddd;">
                            <td style="padding:12px;overflow-wrap:anywhere;">
                                {{ $service->service_name }}
                            </td>

                            <td style="padding:12px;">
                                {{ $service->total_used }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" style="padding:20px;text-align:center;color:#6b7280;">
                                No service records found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>

        </div>
    </div>

</div>

<div class="report-section">

    <h3 style="margin-bottom:15px;">Repair Records</h3>

    <div class="card">
        <div class="report-table-wrapper">

            <table style="width:100%;border-collapse:collapse;table-layout:fixed;">

                <thead>
                    <tr style="background:#e5e7eb;">
                        <th style="width:8%;padding:12px;text-align:left;">ID</th>
                        <th style="width:25%;padding:12px;text-align:left;">Customer</th>
                        <th style="width:22%;padding:12px;text-align:left;">Device</th>
                        <th style="width:25%;padding:12px;text-align:left;">Date Received</th>
                        <th style="width:20%;padding:12px;text-align:left;">Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($repairs as $repair)
                        <tr style="border-bottom:1px solid #ddd;">

                            <td style="padding:12px;">
                                {{ $repair->id }}
                            </td>

                            <td style="padding:12px;overflow-wrap:anywhere;">
                                {{ $repair->customer->first_name }}
                                {{ $repair->customer->last_name }}
                            </td>

                            <td style="padding:12px;overflow-wrap:anywhere;">
                                {{ $repair->device_type }}
                            </td>

                            <td style="padding:12px;">
                                {{ $repair->date_received }}
                            </td>

                            <td style="padding:12px;">
                                @if($repair->status == 'Completed')
                                    <span style="background:#dcfce7;color:#166534;padding:5px 9px;border-radius:12px;font-size:12px;font-weight:bold;">
                                        Completed
                                    </span>
                                @elseif($repair->status == 'In Progress')
                                    <span style="background:#dbeafe;color:#1e40af;padding:5px 9px;border-radius:12px;font-size:12px;font-weight:bold;">
                                        In Progress
                                    </span>
                                @elseif($repair->status == 'Cancelled')
                                    <span style="background:#fee2e2;color:#991b1b;padding:5px 9px;border-radius:12px;font-size:12px;font-weight:bold;">
                                        Cancelled
                                    </span>
                                @else
                                    <span style="background:#fef3c7;color:#92400e;padding:5px 9px;border-radius:12px;font-size:12px;font-weight:bold;">
                                        Pending
                                    </span>
                                @endif
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="padding:20px;text-align:center;color:#6b7280;">
                                No repair records found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>

        </div>
    </div>

</div>

@endsection
