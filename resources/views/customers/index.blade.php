@extends('layouts.app')

@section('title', 'Customers')

@section('content')

<div class="page-heading" style="display:flex;justify-content:space-between;align-items:center;gap:15px;flex-wrap:wrap;">

    <div>
        <h1>Customer Management</h1>
        <p>View and manage your registered customers.</p>
    </div>

    <a href="{{ route('customers.create') }}"
       class="pc-button"
       style="display:inline-flex;align-items:center;justify-content:center;gap:8px;min-width:155px;height:42px;padding:0 18px;box-sizing:border-box;background:#2563eb;color:white;font-size:14px;font-weight:600;border-radius:7px;text-decoration:none;white-space:nowrap;">

        <span style="font-size:18px;line-height:1;">+</span>
        <span>Add Customer</span>
    </a>

</div>

@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="card" style="margin-bottom:20px;">

    <form method="GET"
          action="{{ route('customers.index') }}"
          style="display:flex;gap:12px;align-items:end;flex-wrap:wrap;">

        <div style="flex:1;min-width:220px;">
            <label for="search" style="display:block;margin-bottom:6px;">
                Search Customers
            </label>

            <input type="text"
                   id="search"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Name, phone number, or email..."
                   style="width:100%;padding:10px;border:1px solid #d1d5db;border-radius:6px;box-sizing:border-box;">
        </div>

        <button type="submit"
                class="primary-button pc-button"
                style="border:none;cursor:pointer;padding:10px 18px;">
            Search
        </button>

        <a href="{{ route('customers.index') }}"
           class="pc-button"
           style="text-decoration:none;background:#6b7280;color:white;padding:10px 18px;border-radius:5px;">
            Clear
        </a>

    </form>

</div>

<p style="color:#6b7280;margin-bottom:12px;">
    Showing {{ $customers->count() }} customer record(s).
</p>

<div class="card">

    <div style="overflow-x:auto;">

        <table style="width:100%;border-collapse:collapse;table-layout:fixed;">

            <thead>
                <tr style="background:#e5e7eb;">
                    <th style="width:7%;padding:12px;text-align:left;">ID</th>
                    <th style="width:17%;padding:12px;text-align:left;">First Name</th>
                    <th style="width:17%;padding:12px;text-align:left;">Last Name</th>
                    <th style="width:17%;padding:12px;text-align:left;">Phone</th>
                    <th style="width:24%;padding:12px;text-align:left;">Email</th>
                    <th style="width:18%;padding:12px;text-align:center;">Actions</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($customers as $customer)

                    <tr>

                        <td style="padding:12px;border-bottom:1px solid #e5e7eb;">
                            {{ $customer->id }}
                        </td>

                        <td style="padding:12px;border-bottom:1px solid #e5e7eb;">
                            {{ $customer->first_name }}
                        </td>

                        <td style="padding:12px;border-bottom:1px solid #e5e7eb;">
                            {{ $customer->last_name }}
                        </td>

                        <td style="padding:12px;border-bottom:1px solid #e5e7eb;">
                            {{ $customer->phone }}
                        </td>

                        <td style="padding:12px;border-bottom:1px solid #e5e7eb;overflow-wrap:anywhere;">
                            {{ $customer->email ?? 'N/A' }}
                        </td>

                        <td style="padding:12px;border-bottom:1px solid #e5e7eb;text-align:center;white-space:nowrap;">

                            <div style="display:flex;justify-content:center;align-items:center;gap:8px;flex-wrap:nowrap;">

                                <a href="{{ route('customers.edit', $customer->id) }}"
                                   class="pc-button"
                                   style="display:inline-flex;align-items:center;justify-content:center;width:65px;height:34px;box-sizing:border-box;background:#f59e0b;color:white;font-size:14px;border-radius:5px;text-decoration:none;flex-shrink:0;">
                                    Edit
                                </a>

                                <form method="POST"
                                      action="{{ route('customers.destroy', $customer->id) }}"
                                      style="margin:0;flex-shrink:0;"
                                      onsubmit="return confirm('Are you sure you want to delete this customer?');">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="pc-button"
                                            style="display:inline-flex;align-items:center;justify-content:center;width:65px;height:34px;box-sizing:border-box;background:#ef4444;color:white;font-size:14px;border:none;border-radius:5px;cursor:pointer;">
                                        Delete
                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="6" style="padding:20px;text-align:center;color:#64748b;">
                            No customers found.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection