@extends('layouts.app')

@section('title', 'Services')

@section('content')

<div class="page-heading" style="display: flex; justify-content: space-between; align-items: center; gap: 15px; flex-wrap: wrap;">

    <div>
        <h1>Manage Services</h1>
        <p>View and manage repair services and their costs.</p>
    </div>

    <a href="{{ route('services.create') }}"
       class="primary-button pc-button"
       style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; min-width: 155px; height: 42px; padding: 0 18px;">
        <span style="font-size: 18px;">+</span>
        <span>Add Service</span>
    </a>

</div>

<div class="card">

    @if (session('success'))
        <div class="success-message">
            {{ session('success') }}
        </div>
    @endif

    <table style="width: 100%; border-collapse: collapse; table-layout: fixed;">

        <thead>
            <tr>
                <th style="width: 5%;">ID</th>
                <th style="width: 15%;">Customer</th>
                <th style="width: 12%;">Device</th>
                <th style="width: 17%;">Service</th>
                <th style="width: 20%;">Description</th>
                <th style="width: 13%;">Cost</th>
                <th style="width: 18%; text-align: center;">Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($services as $service)
                <tr>

                    <td>{{ $service->id }}</td>

                    <td>
                        {{ $service->repair->customer->first_name }}
                        {{ $service->repair->customer->last_name }}
                    </td>

                    <td>{{ $service->repair->device_type }}</td>

                    <td>{{ $service->service_name }}</td>

                    <td>{{ $service->description ?? 'N/A' }}</td>

                    <td>₱{{ number_format($service->cost, 2) }}</td>

                    <td style="text-align: center; white-space: nowrap;">

                        <div style="display: flex; justify-content: center; align-items: center; gap: 8px;">

                            <a href="{{ route('services.edit', $service->id) }}"
                               class="pc-button"
                               style="display: inline-flex; align-items: center; justify-content: center; width: 65px; height: 34px; box-sizing: border-box; background: #f59e0b; color: white; border-radius: 5px; text-decoration: none; font-size: 14px;">
                                Edit
                            </a>

                            <form action="{{ route('services.destroy', $service->id) }}"
                                  method="POST"
                                  style="margin: 0;"
                                  onsubmit="return confirm('Are you sure you want to delete this service record?');">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="pc-button"
                                        style="display: inline-flex; align-items: center; justify-content: center; width: 65px; height: 34px; box-sizing: border-box; background: #dc2626; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 14px;">
                                    Delete
                                </button>

                            </form>

                        </div>

                    </td>

                </tr>

            @empty
                <tr>
                    <td colspan="7" style="padding: 20px; text-align: center; color: #64748b;">
                        No service records found.
                    </td>
                </tr>
            @endforelse
        </tbody>

    </table>

</div>

@endsection
