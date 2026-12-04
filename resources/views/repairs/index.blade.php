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
                        No repair records found.
                    </td>
                </tr>
            @endforelse
        </tbody>

    </table>

</div>

@endsection
