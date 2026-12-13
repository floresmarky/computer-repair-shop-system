@extends('layouts.app')

@section('title', 'Services')

@section('content')

<div class="page-heading" style="display:flex;justify-content:space-between;align-items:center;gap:15px;flex-wrap:wrap;">

    <div>
        <h1>Manage Services</h1>
        <p>View and manage repair services and their costs.</p>
    </div>

    <a href="{{ route('services.create') }}"
       class="primary-button pc-button"
       style="display:inline-flex;align-items:center;justify-content:center;gap:8px;min-width:155px;height:42px;padding:0 18px;text-decoration:none;">
        <span style="font-size:18px;">+</span>
        <span>Add Service</span>
    </a>

</div>

@if(session('success'))
    <div class="success-message">
        {{ session('success') }}
    </div>
@endif

<div class="card" style="margin-bottom:20px;">

    <form method="GET" action="{{ route('services.index') }}"
          style="display:flex;gap:12px;align-items:end;flex-wrap:wrap;">

        <div style="flex:1;min-width:200px;">
            <label for="search" style="display:block;margin-bottom:6px;">Search Service</label>

            <input type="text"
                   id="search"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Enter service name..."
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

        <a href="{{ route('services.index') }}"
           class="pc-button"
           style="text-decoration:none;background:#6b7280;color:white;padding:10px 18px;border-radius:5px;">
            Clear
        </a>

    </form>

</div>

<p style="color:#6b7280;margin-bottom:12px;">
    Showing {{ $services->count() }} service record(s).
</p>

<div class="card">

    <div style="overflow-x:auto;">

        <table style="width:100%;border-collapse:collapse;table-layout:fixed;">

            <thead>
                <tr>
                    <th style="width:5%;">ID</th>
                    <th style="width:14%;">Customer</th>
                    <th style="width:11%;">Device</th>
                    <th style="width:15%;">Service</th>
                    <th style="width:19%;">Description</th>
                    <th style="width:11%;">Cost</th>
                    <th style="width:12%;">Repair Status</th>
                    <th style="width:13%;text-align:center;">Actions</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($services as $service)

                    <tr style="border-bottom:1px solid #ddd;">

                        <td>{{ $service->id }}</td>

                        <td style="overflow-wrap:anywhere;">
                            {{ $service->repair->customer->first_name ?? 'N/A' }}
                            {{ $service->repair->customer->last_name ?? '' }}
                        </td>

                        <td>
                            {{ $service->repair->device_type ?? 'N/A' }}
                        </td>

                        <td style="overflow-wrap:anywhere;">
                            {{ $service->service_name }}
                        </td>

                        <td style="overflow-wrap:anywhere;">
                            {{ $service->description ?? 'N/A' }}
                        </td>

                        <td>
                            ₱{{ number_format($service->cost, 2) }}
                        </td>

                        <td>
                            {{ $service->repair->status ?? 'N/A' }}
                        </td>

                        <td style="text-align:center;white-space:nowrap;">

                            <div style="display:flex;justify-content:center;align-items:center;gap:6px;flex-wrap:nowrap;">

                                <a href="{{ route('services.edit', $service->id) }}"
                                   class="pc-button"
                                   style="display:inline-flex;align-items:center;justify-content:center;width:58px;height:34px;box-sizing:border-box;background:#f59e0b;color:white;border-radius:5px;text-decoration:none;font-size:13px;flex-shrink:0;">
                                    Edit
                                </a>

                                <form action="{{ route('services.destroy', $service->id) }}"
                                      method="POST"
                                      style="margin:0;flex-shrink:0;"
                                      onsubmit="return confirm('Are you sure you want to delete this service record?');">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="pc-button"
                                            style="display:inline-flex;align-items:center;justify-content:center;width:65px;height:34px;box-sizing:border-box;background:#dc2626;color:white;border:none;border-radius:5px;cursor:pointer;font-size:13px;">
                                        Delete
                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="8" style="padding:20px;text-align:center;color:#64748b;">
                            No service records found.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection