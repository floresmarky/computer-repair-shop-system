
@extends('layouts.app')

@section('title', 'Edit Customer')

@section('content')

<div class="page-heading" style="text-align: center;">
    <h1>Edit Customer</h1>
    <p>Update the customer's information below.</p>
</div>

<div class="card form-card">

    <form method="POST" action="{{ route('customers.update', $customer->id) }}" novalidate>
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>First Name</label>
            <input type="text" name="first_name"
                   value="{{ old('first_name', $customer->first_name) }}" required>

            @error('first_name')
                <p style="color: #dc2626; font-size: 13px;">
                    {{ $message }}
                </p>
            @enderror
        </div>

        <div class="form-group">
            <label>Last Name</label>
            <input type="text" name="last_name"
                   value="{{ old('last_name', $customer->last_name) }}" required>

            @error('last_name')
                <p style="color: #dc2626; font-size: 13px;">
                    {{ $message }}
                </p>
            @enderror
        </div>

        <div class="form-group">
            <label>Phone Number</label>
            <input type="text" name="phone"
                   value="{{ old('phone', $customer->phone) }}" required>

            @error('phone')
                <p style="color: #dc2626; font-size: 13px;">
                    {{ $message }}
                </p>
            @enderror
        </div>

        <div class="form-group">
            <label>Email (Optional)</label>
            <input type="email" name="email"
                   value="{{ old('email', $customer->email) }}">

            @error('email')
                <p style="color: #dc2626; font-size: 13px;">
                    {{ $message }}
                </p>
            @enderror
        </div>

        <div class="form-group">
            <label>Address (Optional)</label>
            <textarea name="address" rows="3">{{ old('address', $customer->address) }}</textarea>

            @error('address')
                <p style="color: #dc2626; font-size: 13px;">
                    {{ $message }}
                </p>
            @enderror
        </div>

        <div style="display: flex; gap: 10px; margin-top: 25px;">

            <button type="submit" class="primary-button pc-button">
                Save Changes
            </button>

            <a href="{{ route('customers.index') }}"
               class="secondary-button pc-button">
                Cancel
            </a>

        </div>

    </form>

</div>

@endsection
