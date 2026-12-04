@extends('layouts.app')

@section('title', 'Edit Repair')

@section('content')

<div class="page-heading" style="text-align: center;">
    <h1>Edit Repair Record</h1>
    <p>Update the customer's repair information below.</p>
</div>

<div class="card form-card">

    <form action="{{ route('repairs.update', $repair->id) }}" method="POST" novalidate>
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Customer</label>

            <select name="customer_id" required>
                <option value="">Select Customer</option>

                @foreach ($customers as $customer)
                    <option value="{{ $customer->id }}"
                        {{ old('customer_id', $repair->customer_id) == $customer->id ? 'selected' : '' }}>
                        {{ $customer->first_name }} {{ $customer->last_name }}
                    </option>
                @endforeach
            </select>

            @error('customer_id')
                <p style="color: #dc2626; font-size: 13px;">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label>Device Type</label>

            <input type="text" name="device_type"
                   value="{{ old('device_type', $repair->device_type) }}"
                   required>

            @error('device_type')
                <p style="color: #dc2626; font-size: 13px;">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label>Brand</label>

            <input type="text" name="brand"
                   value="{{ old('brand', $repair->brand) }}"
                   required>

            @error('brand')
                <p style="color: #dc2626; font-size: 13px;">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label>Model (Optional)</label>

            <input type="text" name="model"
                   value="{{ old('model', $repair->model) }}">

            @error('model')
                <p style="color: #dc2626; font-size: 13px;">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label>Problem Description</label>

            <textarea name="problem_description" rows="4" required>{{ old('problem_description', $repair->problem_description) }}</textarea>

            @error('problem_description')
                <p style="color: #dc2626; font-size: 13px;">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label>Repair Status</label>

            <select name="status" required>
                @foreach (['Pending', 'In Progress', 'Completed', 'Cancelled'] as $status)
                    <option value="{{ $status }}"
                        {{ old('status', $repair->status) == $status ? 'selected' : '' }}>
                        {{ $status }}
                    </option>
                @endforeach
            </select>

            @error('status')
                <p style="color: #dc2626; font-size: 13px;">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label>Date Received</label>

            <input type="date" name="date_received"
                   value="{{ old('date_received', $repair->date_received) }}"
                   required>

            @error('date_received')
                <p style="color: #dc2626; font-size: 13px;">{{ $message }}</p>
            @enderror
        </div>

        <div style="display: flex; gap: 10px; margin-top: 25px;">

            <button type="submit" class="primary-button pc-button">
                Save Changes
            </button>

            <a href="{{ route('repairs.index') }}"
               class="secondary-button pc-button">
                Cancel
            </a>

        </div>

    </form>

</div>

@endsection
