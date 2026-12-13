<?php

namespace App\Http\Controllers;

use App\Models\Repair;
use App\Models\Customer;
use Illuminate\Http\Request;

class RepairController extends Controller
{
    // Display and filter repair records
    public function index(Request $request)
    {
        $query = Repair::with('customer');

        // Filter by repair status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Search customer name, brand, or model
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('brand', 'like', "%{$search}%")
                    ->orWhere('model', 'like', "%{$search}%")
                    ->orWhereHas('customer', function ($customerQuery) use ($search) {
                        $customerQuery->where('first_name', 'like', "%{$search}%")
                            ->orWhere('last_name', 'like', "%{$search}%");
                    });
            });
        }

        // Filter by device type
        if ($request->filled('device_type')) {
            $query->where('device_type', $request->device_type);
        }

        $repairs = $query->latest()->get();

        return view('repairs.index', compact('repairs'));
    }

    public function create()
    {
        $customers = Customer::all();

        return view('repairs.create', compact('customers'));
    }

    public function edit($id)
    {
        $repair = Repair::findOrFail($id);
        $customers = Customer::all();

        return view('repairs.edit', compact('repair', 'customers'));
    }

    public function update(Request $request, $id)
    {
        $repair = Repair::findOrFail($id);

        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'device_type' => 'required|string|max:255',
            'brand' => 'required|string|max:255',
            'model' => 'nullable|string|max:255',
            'problem_description' => 'required|string',
            'status' => 'required|in:Pending,In Progress,Completed,Cancelled',
            'date_received' => 'required|date',
        ]);

        $repair->update($validated);

        return redirect()->route('repairs.index')
            ->with('success', 'Repair record updated successfully!');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'device_type' => 'required|string|max:255',
            'brand' => 'required|string|max:255',
            'model' => 'nullable|string|max:255',
            'problem_description' => 'required|string',
            'date_received' => 'required|date',
        ]);

        Repair::create($validated);

        return redirect()->route('repairs.index')
            ->with('success', 'Repair record added successfully!');
    }

    public function destroy($id)
    {
        $repair = Repair::findOrFail($id);
        $repair->delete();

        return redirect()->route('repairs.index')
            ->with('success', 'Repair record deleted successfully!');
    }
}