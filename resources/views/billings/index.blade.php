@extends('layouts.app')

@section('content')

<div class="page-heading">
    <h2 style="margin:0;">Billing & Payments</h2>
    <p style="margin:6px 0 0;color:#6b7280;">
        Monitor repair costs, payments, and outstanding balances.
    </p>
</div>

@if(session('success'))
    <div class="alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="card">
    <div style="overflow-x:auto;">
        <table style="width:100%;border-collapse:collapse;table-layout:fixed;">

            <thead>
                <tr style="background:#e5e7eb;">
                    <th style="width:8%;padding:12px;text-align:left;">Repair ID</th>
                    <th style="width:15%;padding:12px;text-align:left;">Customer</th>
                    <th style="width:11%;padding:12px;text-align:left;">Device</th>
                    <th style="width:12%;padding:12px;text-align:left;">Total</th>
                    <th style="width:11%;padding:12px;text-align:left;">Paid</th>
                    <th style="width:12%;padding:12px;text-align:left;">Balance</th>
                    <th style="width:13%;padding:12px;text-align:left;">Status</th>
                    <th style="width:18%;padding:12px;text-align:left;">Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($repairs as $repair)

                    @php
                        $total = $repair->services->sum('cost')
                            + $repair->parts->sum(function ($part) {
                                return $part->quantity * $part->unit_price;
                            });

                        $paid = $repair->billing->amount_paid ?? 0;
                        $balance = max(0, $total - $paid);

                        $status = !$repair->billing || $paid == 0
                            ? 'Pending'
                            : ($paid >= $total ? 'Paid' : 'Partially Paid');
                    @endphp

                    <tr style="border-bottom:1px solid #ddd;">

                        <td style="padding:12px;">
                            #{{ $repair->id }}
                        </td>

                        <td style="padding:12px;overflow-wrap:anywhere;">
                            {{ $repair->customer->first_name }}
                            {{ $repair->customer->last_name }}
                        </td>

                        <td style="padding:12px;overflow-wrap:anywhere;">
                            {{ $repair->device_type }}
                        </td>

                        <td style="padding:12px;">
                            ₱{{ number_format($total, 2) }}
                        </td>

                        <td style="padding:12px;">
                            ₱{{ number_format($paid, 2) }}
                        </td>

                        <td style="padding:12px;">
                            ₱{{ number_format($balance, 2) }}
                        </td>

                        <td style="padding:12px;">
                            @if($status == 'Paid')
                                <span style="background:#dcfce7;color:#166534;padding:5px 9px;border-radius:12px;font-size:12px;font-weight:bold;">
                                    Paid
                                </span>
                            @elseif($status == 'Partially Paid')
                                <span style="background:#fef3c7;color:#92400e;padding:5px 9px;border-radius:12px;font-size:12px;font-weight:bold;">
                                    Partially Paid
                                </span>
                            @else
                                <span style="background:#fee2e2;color:#991b1b;padding:5px 9px;border-radius:12px;font-size:12px;font-weight:bold;">
                                    Pending
                                </span>
                            @endif
                        </td>

                        <td style="padding:12px;">
                            @if($repair->billing)
                                <a href="{{ route('billings.edit', $repair->billing->id) }}"
                                   class="pc-button"
                                   style="width:110px;height:34px;box-sizing:border-box;background:#f59e0b;color:white;border-radius:5px;text-decoration:none;font-size:13px;">
                                    Record Payment
                                </a>
                            @else
                                <a href="{{ route('billings.create', $repair->id) }}"
                                   class="primary-button pc-button"
                                   style="width:110px;height:34px;box-sizing:border-box;text-decoration:none;font-size:13px;">
                                    Create Bill
                                </a>
                            @endif
                        </td>

                    </tr>

                @empty
                    <tr>
                        <td colspan="8" style="padding:20px;text-align:center;color:#6b7280;">
                            No repairs found.
                        </td>
                    </tr>
                @endforelse

            </tbody>
        </table>
    </div>
</div>

@endsection
