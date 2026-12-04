<?php

namespace App\Http\Controllers;

use App\Models\Repair;
use App\Models\Customer;
use Illuminate\Http\Request;

class RepairController extends Controller
{
    // Display all repair records
    public function index()
    {
        $repairs = Repair::with('customer')->get();

        return view('repairs.index', compact('repairs'));
    }

    // Show the Add Repair form
    public function create()
    {
        $customers = Customer::all();

        return view('repairs.create', compact('customers'));
    }

    // Show the Edit Repair form
    public function edit($id)
    {
        $repair = Repair::findOrFail($id);

        $customers = Customer::all();

        return view('repairs.edit', compact('repair', 'customers'));
    }

    // Update repair information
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

    // Save a new repair record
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

    // Delete a repair record
    public function destroy($id)
    {
        $repair = Repair::findOrFail($id);
        $repair->delete();

        return redirect()->route('repairs.index')
            ->with('success', 'Repair record deleted successfully!');
    }
}
