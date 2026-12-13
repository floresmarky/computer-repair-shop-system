@extends('layouts.app')

@section('title', 'Repairs')

@section('content')

<div class="page-heading" style="display: flex; justify-content: space-between; align-items: center; gap: 15px; flex-wrap: wrap;">
    <div>
        <h1>Repair Management</h1>
        <p>Manage customer repair records and track their progress.</p>
    </div>

    <a href="{{ route('repairs.create') }}"
       class="primary-button pc-button"
       style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; min-width: 145px; height: 42px; padding: 0 18px;">
        <span style="font-size: 18px;">+</span>
        <span>Add Repair</span>
    </a>
</div>

<div class="card">

    @if (session('success'))
        <div class="success-message">
            {{ session('success') }}
        </div>
    @endif

    {{-- Search and Filters --}}
    <form method="GET" action="{{ route('repairs.index') }}"
          style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap; margin-bottom: 22px;">

        <input type="text"
               name="search"
               value="{{ request('search') }}"
               placeholder="Search customer, brand, or model..."
               style="flex: 1; min-width: 200px; height: 40px; padding: 0 12px; border: 1px solid #d1d5db; border-radius: 6px;">

        <select name="status"
                style="min-width: 150px; height: 40px; padding: 0 10px; border: 1px solid #d1d5db; border-radius: 6px;">
            <option value="">All Statuses</option>
            <option value="Pending" {{ request('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
            <option value="In Progress" {{ request('status') == 'In Progress' ? 'selected' : '' }}>In Progress</option>
            <option value="Completed" {{ request('status') == 'Completed' ? 'selected' : '' }}>Completed</option>
            <option value="Cancelled" {{ request('status') == 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
        </select>

        <select name="device_type"
                style="min-width: 140px; height: 40px; padding: 0 10px; border: 1px solid #d1d5db; border-radius: 6px;">
            <option value="">All Devices</option>
            <option value="Laptop" {{ request('device_type') == 'Laptop' ? 'selected' : '' }}>Laptop</option>
            <option value="Desktop" {{ request('device_type') == 'Desktop' ? 'selected' : '' }}>Desktop</option>
            <option value="Tablet" {{ request('device_type') == 'Tablet' ? 'selected' : '' }}>Tablet</option>
            <option value="Other" {{ request('device_type') == 'Other' ? 'selected' : '' }}>Other</option>
        </select>

        <button type="submit"
                class="primary-button pc-button"
                style="height: 40px; padding: 0 18px; border: none; cursor: pointer;">
            Filter
        </button>

        <a href="{{ route('repairs.index') }}"
           class="pc-button"
           style="display: inline-flex; align-items: center; justify-content: center; height: 40px; padding: 0 15px; background: #e5e7eb; color: #374151; text-decoration: none; border-radius: 5px;">
            Clear
        </a>
    </form>

    <p style="font-size: 13px; color: #64748b; margin-bottom: 12px;">
        Showing {{ $repairs->count() }} repair record(s).
    </p>

    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; table-layout: fixed;">

            <thead>
                <tr>
                    <th style="width: 4%;">ID</th>
                    <th style="width: 12%;">Customer</th>
                    <th style="width: 9%;">Device</th>
                    <th style="width: 13%;">Brand / Model</th>
                    <th style="width: 18%;">Problem</th>
                    <th style="width: 9%;">Status</th>
                    <th style="width: 15%;">Date Received</th>
                    <th style="width: 20%; text-align: center;">Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($repairs as $repair)
                    <tr>
                        <td>{{ $repair->id }}</td>

                        <td>
                            {{ $repair->customer->first_name }}
                            {{ $repair->customer->last_name }}
                        </td>

                        <td>{{ $repair->device_type }}</td>

                        <td>
                            {{ $repair->brand }}
                            {{ $repair->model }}
                        </td>

                        <td>{{ $repair->problem_description }}</td>

                        <td>{{ $repair->status }}</td>

                        <td>{{ $repair->date_received }}</td>

                        <td style="text-align: center; white-space: nowrap;">
                            <div style="display: flex; justify-content: center; align-items: center; gap: 8px;">

                                <a href="{{ route('repairs.edit', $repair->id) }}"
                                   class="pc-button"
                                   style="display: inline-flex; align-items: center; justify-content: center; width: 65px; height: 34px; box-sizing: border-box; background: #f59e0b; color: white; text-decoration: none; border-radius: 5px; font-size: 14px;">
                                    Edit
                                </a>

                                <form action="{{ route('repairs.destroy', $repair->id) }}"
                                      method="POST"
                                      style="margin: 0;"
                                      onsubmit="return confirm('Are you sure you want to delete this repair record?');">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="pc-button"
                                            style="display: inline-flex; align-items: center; justify-content: center; width: 65px; height: 34px; box-sizing: border-box; background: #dc2626; color: white; border: none; border-radius: 5px; font-size: 14px; cursor: pointer;">
                                        Delete
                                    </button>

                                </form>
                            </div>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="8" style="padding: 20px; text-align: center; color: #64748b;">
                            No repair records found. Try changing your filters.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

</div>

@endsection