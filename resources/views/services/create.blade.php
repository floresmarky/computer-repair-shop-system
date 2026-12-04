@extends('layouts.app')

@section('title', 'Add Service')

@section('content')

<div class="page-heading" style="text-align: center;">
    <h1>Add Service Record</h1>
    <p>Register a service performed on a customer's device.</p>
</div>

<div class="card form-card">

    <form action="{{ route('services.store') }}" method="POST" novalidate>
        @csrf

        <div class="form-group">
            <label>Select Repair</label>

            <select name="repair_id" required>
                <option value="">Select Repair</option>

                @foreach ($repairs as $repair)
                    <option value="{{ $repair->id }}"
                        {{ old('repair_id') == $repair->id ? 'selected' : '' }}>
                        #{{ $repair->id }} -
                        {{ $repair->customer->first_name }}
                        {{ $repair->customer->last_name }}
                        ({{ $repair->device_type }} - {{ $repair->brand }})
                    </option>
                @endforeach
            </select>

            @error('repair_id')
                <p style="color: #dc2626; font-size: 13px;">
                    {{ $message }}
                </p>
            @enderror
        </div>

        <div class="form-group">
            <label>Service Name</label>

            <input type="text" name="service_name"
                   value="{{ old('service_name') }}"
                   placeholder="e.g. Screen Replacement"
                   required>

            @error('service_name')
                <p style="color: #dc2626; font-size: 13px;">
                    {{ $message }}
                </p>
            @enderror
        </div>

        <div class="form-group">
            <label>Description (Optional)</label>

            <textarea name="description" rows="4"
                      placeholder="Enter additional service details...">{{ old('description') }}</textarea>

            @error('description')
                <p style="color: #dc2626; font-size: 13px;">
                    {{ $message }}
                </p>
            @enderror
        </div>

        <div class="form-group">
            <label>Service Cost (₱)</label>

            <input type="number" name="cost"
                   value="{{ old('cost') }}"
                   placeholder="e.g. 500.00"
                   min="0"
                   step="0.01"
                   required>

            @error('cost')
                <p style="color: #dc2626; font-size: 13px;">
                    {{ $message }}
                </p>
            @enderror
        </div>

        <div style="display: flex; gap: 10px; margin-top: 25px;">

            <button type="submit" class="primary-button pc-button">
                Save Service
            </button>

            <a href="{{ route('services.index') }}"
               class="secondary-button pc-button">
                Cancel
            </a>

        </div>

    </form>

</div>

@endsection
