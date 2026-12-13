<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Repair;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    // Display and filter service records
    public function index(Request $request)
    {
        $query = Service::with('repair.customer');

        // Search by service name
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where('service_name', 'like', "%{$search}%");
        }

        // Filter by associated repair status
        if ($request->filled('status')) {
            $query->whereHas('repair', function ($q) use ($request) {
                $q->where('status', $request->status);
            });
        }

        $services = $query->latest()->get();

        return view('services.index', compact('services'));
    }

    // Show the Add Service form
    public function create()
    {
        $repairs = Repair::with('customer')->get();

        return view('services.create', compact('repairs'));
    }

    // Save a new service record
    public function store(Request $request)
    {
        $validated = $request->validate([
            'repair_id' => 'required|exists:repairs,id',
            'service_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'cost' => 'required|numeric|min:0',
        ]);

        Service::create($validated);

        return redirect()->route('services.index')
            ->with('success', 'Service record added successfully!');
    }

    // Show the Edit Service form
    public function edit($id)
    {
        $service = Service::findOrFail($id);
        $repairs = Repair::with('customer')->get();

        return view('services.edit', compact('service', 'repairs'));
    }

    // Update service information
    public function update(Request $request, $id)
    {
        $service = Service::findOrFail($id);

        $validated = $request->validate([
            'repair_id' => 'required|exists:repairs,id',
            'service_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'cost' => 'required|numeric|min:0',
        ]);

        $service->update($validated);

        return redirect()->route('services.index')
            ->with('success', 'Service record updated successfully!');
    }

    // Delete a service record
    public function destroy($id)
    {
        $service = Service::findOrFail($id);
        $service->delete();

        return redirect()->route('services.index')
            ->with('success', 'Service record deleted successfully!');
    }
}
