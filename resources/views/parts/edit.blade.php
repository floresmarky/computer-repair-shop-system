@extends('layouts.app')

@section('content')

<div class="page-heading" style="text-align:center;">
    <h2 style="margin:0;">Edit Part Record</h2>
    <p style="margin:6px 0 0;color:#6b7280;">Update the details of this replacement part.</p>
</div>

<div class="card form-card">

    <form action="{{ route('parts.update', $part->id) }}" method="POST" novalidate>
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Select Repair</label>
            <select name="repair_id">
                <option value="">Select Repair</option>
                @foreach($repairs as $repair)
                    <option value="{{ $repair->id }}" {{ old('repair_id', $part->repair_id) == $repair->id ? 'selected' : '' }}>
                        #{{ $repair->id }} - {{ $repair->customer->first_name }} {{ $repair->customer->last_name }} ({{ $repair->device_type }} - {{ $repair->brand }})
                    </option>
                @endforeach
            </select>
            @error('repair_id')
                <p style="color:#dc2626;font-size:13px;margin-top:5px;">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label>Part Name</label>
            <input type="text" name="part_name" value="{{ old('part_name', $part->part_name) }}" placeholder="Enter part name">
            @error('part_name')
                <p style="color:#dc2626;font-size:13px;margin-top:5px;">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label>Description (Optional)</label>
            <textarea name="description" rows="4" placeholder="Enter part details">{{ old('description', $part->description) }}</textarea>
            @error('description')
                <p style="color:#dc2626;font-size:13px;margin-top:5px;">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label>Quantity</label>
            <input type="number" name="quantity" value="{{ old('quantity', $part->quantity) }}" min="1" step="1">
            @error('quantity')
                <p style="color:#dc2626;font-size:13px;margin-top:5px;">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label>Unit Price (₱)</label>
            <input type="number" name="unit_price" value="{{ old('unit_price', $part->unit_price) }}" min="0" step="0.01">
            @error('unit_price')
                <p style="color:#dc2626;font-size:13px;margin-top:5px;">{{ $message }}</p>
            @enderror
        </div>

        <div style="display:flex;gap:10px;margin-top:25px;">
            <button type="submit" class="primary-button pc-button">
                Update Part
            </button>

            <a href="{{ route('parts.index') }}" class="secondary-button pc-button" style="text-decoration:none;">
                Cancel
            </a>
        </div>

    </form>

</div>

@endsection
