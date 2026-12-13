@extends('layouts.app')

@section('content')

<div class="page-heading" style="display:flex;justify-content:space-between;align-items:center;gap:20px;flex-wrap:wrap;">
    <div>
        <h2 style="margin:0;">Manage Parts</h2>
        <p style="margin:6px 0 0;color:#6b7280;">Manage replacement parts used for repairs.</p>
    </div>

    <a href="{{ route('parts.create') }}" class="primary-button pc-button" style="text-decoration:none;">
        + Add Part
    </a>
</div>

@if(session('success'))
    <div class="alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="card" style="margin-bottom:20px;">
    <form method="GET" action="{{ route('parts.index') }}"
          style="display:flex;gap:12px;align-items:end;flex-wrap:wrap;">

        <div style="flex:1;min-width:200px;">
            <label for="search" style="display:block;margin-bottom:6px;">Search Part</label>
            <input type="text"
                   id="search"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Enter part name..."
                   style="width:100%;padding:10px;border:1px solid #d1d5db;border-radius:6px;box-sizing:border-box;">
        </div>

        <div style="flex:1;min-width:180px;">
            <label for="status" style="display:block;margin-bottom:6px;">Repair Status</label>
            <select name="status"
                    id="status"
                    style="width:100%;padding:10px;border:1px solid #d1d5db;border-radius:6px;">
                <option value="">All Repair Statuses</option>
                <option value="Pending" {{ request('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                <option value="In Progress" {{ request('status') == 'In Progress' ? 'selected' : '' }}>In Progress</option>
                <option value="Completed" {{ request('status') == 'Completed' ? 'selected' : '' }}>Completed</option>
                <option value="Cancelled" {{ request('status') == 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
            </select>
        </div>

        <button type="submit"
                class="primary-button pc-button"
                style="border:none;cursor:pointer;padding:10px 18px;">
            Apply Filters
        </button>

        <a href="{{ route('parts.index') }}"
           class="pc-button"
           style="text-decoration:none;background:#6b7280;color:white;padding:10px 18px;border-radius:5px;">
            Clear
        </a>
    </form>
</div>

<p style="color:#6b7280;margin-bottom:12px;">
    Showing {{ $parts->count() }} part record(s).
</p>

<div class="card">
    <div style="overflow-x:auto;">
        <table style="width:100%;border-collapse:collapse;table-layout:fixed;">

            <thead>
                <tr style="background:#e5e7eb;">
                    <th style="width:5%;padding:12px;text-align:left;">ID</th>
                    <th style="width:14%;padding:12px;text-align:left;">Customer</th>
                    <th style="width:11%;padding:12px;text-align:left;">Device</th>
                    <th style="width:14%;padding:12px;text-align:left;">Part Name</th>
                    <th style="width:8%;padding:12px;text-align:left;">Quantity</th>
                    <th style="width:12%;padding:12px;text-align:left;">Unit Price</th>
                    <th style="width:12%;padding:12px;text-align:left;">Total</th>
                    <th style="width:11%;padding:12px;text-align:left;">Repair Status</th>
                    <th style="width:13%;padding:12px;text-align:left;">Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($parts as $part)
                    <tr style="border-bottom:1px solid #ddd;">
                        <td style="padding:12px;">{{ $part->id }}</td>

                        <td style="padding:12px;overflow-wrap:anywhere;">
                            {{ $part->repair->customer->first_name ?? 'N/A' }}
                            {{ $part->repair->customer->last_name ?? '' }}
                        </td>

                        <td style="padding:12px;overflow-wrap:anywhere;">
                            {{ $part->repair->device_type ?? 'N/A' }}
                        </td>

                        <td style="padding:12px;overflow-wrap:anywhere;">
                            {{ $part->part_name }}
                        </td>

                        <td style="padding:12px;">
                            {{ $part->quantity }}
                        </td>

                        <td style="padding:12px;">
                            ₱{{ number_format($part->unit_price, 2) }}
                        </td>

                        <td style="padding:12px;">
                            ₱{{ number_format($part->quantity * $part->unit_price, 2) }}
                        </td>

                        <td style="padding:12px;">
                            {{ $part->repair->status ?? 'N/A' }}
                        </td>

                        <td style="padding:12px;white-space:nowrap;">
                            <div style="display:flex;align-items:center;gap:6px;flex-wrap:nowrap;">
                                <a href="{{ route('parts.edit', $part->id) }}"
                                   class="pc-button"
                                   style="width:58px;height:34px;box-sizing:border-box;background:#f59e0b;color:white;border-radius:5px;text-decoration:none;font-size:13px;flex-shrink:0;">
                                    Edit
                                </a>

                                <form action="{{ route('parts.destroy', $part->id) }}"
                                      method="POST"
                                      style="margin:0;flex-shrink:0;">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="pc-button"
                                            onclick="return confirm('Are you sure you want to delete this part?')"
                                            style="width:65px;height:34px;box-sizing:border-box;background:#dc2626;color:white;border:none;border-radius:5px;font-size:13px;">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" style="padding:20px;text-align:center;color:#6b7280;">
                            No part records found.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>
</div>

@endsection
