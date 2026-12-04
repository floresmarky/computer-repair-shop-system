@extends('layouts.app')

@section('title', 'Add Repair')

@section('content')

<div class="page-heading" style="text-align: center;">
    <h1>Add Repair Record</h1>
    <p>Register a customer's device for repair.</p>
</div>

<div class="card form-card">

    <form method="POST" action="{{ route('repairs.store') }}" novalidate>
        @csrf

        <div class="form-group">
            <label>Customer</label>

            <select name="customer_id" required>
                <option value="">Select Customer</option>

                @foreach ($customers as $customer)
                    <option value="{{ $customer->id }}"
                        {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                        {{ $customer->first_name }} {{ $customer->last_name }}
                    </option>
                @endforeach
            </select>

            @error('customer_id')
                <p style="color: #dc2626; font-size: 13px;">
                    {{ $message }}
                </p>
            @enderror
        </div>

        <div class="form-group">
            <label>Device Type</label>

            <input type="text" name="device_type"
                   value="{{ old('device_type') }}"
                   placeholder="Example: Laptop, Desktop" required>

            @error('device_type')
                <p style="color: #dc2626; font-size: 13px;">
                    {{ $message }}
                </p>
            @enderror
        </div>

        <div class="form-group">
            <label>Brand</label>

            <input type="text" name="brand"
                   value="{{ old('brand') }}"
                   placeholder="Example: ASUS, Acer, HP" required>

            @error('brand')
                <p style="color: #dc2626; font-size: 13px;">
                    {{ $message }}
                </p>
            @enderror
        </div>

        <div class="form-group">
            <label>Model (Optional)</label>

            <input type="text" name="model"
                   value="{{ old('model') }}"
                   placeholder="Example: ASUS VivoBook 15">

            @error('model')
                <p style="color: #dc2626; font-size: 13px;">
                    {{ $message }}
                </p>
            @enderror
        </div>

        <div class="form-group">
            <label>Problem Description</label>

            <textarea name="problem_description"
                      rows="4"
                      placeholder="Describe the problem with the device..."
                      required>{{ old('problem_description') }}</textarea>

            @error('problem_description')
                <p style="color: #dc2626; font-size: 13px;">
                    {{ $message }}
                </p>
            @enderror
        </div>

        <div class="form-group">
            <label>Date Received</label>

            <input type="date" name="date_received"
                   value="{{ old('date_received', date('Y-m-d')) }}"
                   required>

            @error('date_received')
                <p style="color: #dc2626; font-size: 13px;">
                    {{ $message }}
                </p>
            @enderror
        </div>

        <div style="display: flex; gap: 10px; margin-top: 25px;">

            <button type="submit" class="primary-button pc-button">
                Save Repair
            </button>

            <a href="{{ route('repairs.index') }}"
               class="secondary-button pc-button">
                Cancel
            </a>

        </div>

    </form>

</div>

@endsection
