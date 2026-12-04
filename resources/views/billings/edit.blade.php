@extends('layouts.app')

@section('content')

<div class="page-heading" style="text-align:center;">
    <h2 style="margin:0;">Record Payment</h2>
    <p style="margin:6px 0 0;color:#6b7280;">Review the bill and update the customer's payment.</p>
</div>

<div class="card form-card">

    <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;padding:18px;margin-bottom:25px;">

        <h3 style="margin:0 0 15px;color:#1e293b;">Billing Summary</h3>

        <p>
            <strong>Customer:</strong>
            {{ $repair->customer->first_name }} {{ $repair->customer->last_name }}
        </p>

        <p>
            <strong>Device:</strong>
            {{ $repair->device_type }}
        </p>

        <p>
            <strong>Total Bill:</strong>
            ₱{{ number_format($total, 2) }}
        </p>

        <p>
            <strong>Amount Already Paid:</strong>
            ₱{{ number_format($billing->amount_paid, 2) }}
        </p>

        <p style="margin-bottom:0;">
            <strong>Remaining Balance:</strong>
            <span style="color:#dc2626;font-weight:bold;">
                ₱{{ number_format(max(0, $total - $billing->amount_paid), 2) }}
            </span>
        </p>

    </div>

    <form action="{{ route('billings.update', $billing->id) }}" method="POST" novalidate>
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Amount Paid (₱)</label>

            <input
                type="number"
                name="amount_paid"
                value="{{ old('amount_paid', $billing->amount_paid) }}"
                min="0"
                max="{{ $total }}"
                step="0.01"
                placeholder="Enter amount paid"
            >

            @error('amount_paid')
                <p style="color:#dc2626;font-size:13px;margin-top:5px;">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label>Payment Date</label>

            <input
                type="date"
                name="payment_date"
                value="{{ old('payment_date', $billing->payment_date) }}"
            >

            @error('payment_date')
                <p style="color:#dc2626;font-size:13px;margin-top:5px;">{{ $message }}</p>
            @enderror
        </div>

        <div style="display:flex;gap:10px;margin-top:25px;">

            <button type="submit" class="primary-button pc-button">
                Save Payment
            </button>

            <a href="{{ route('billings.index') }}"
               class="secondary-button pc-button"
               style="text-decoration:none;">
                Cancel
            </a>

        </div>

    </form>

</div>

@endsection
