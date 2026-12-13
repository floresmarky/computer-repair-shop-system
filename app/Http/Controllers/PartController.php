<?php

namespace App\Http\Controllers;

use App\Models\Part;
use App\Models\Repair;
use Illuminate\Http\Request;

class PartController extends Controller
{
    public function index(Request $request)
    {
        $query = Part::with('repair.customer');

        // Search by part name
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where('part_name', 'like', "%{$search}%");
        }

        // Filter by repair status
        if ($request->filled('status')) {
            $query->whereHas('repair', function ($q) use ($request) {
                $q->where('status', $request->status);
            });
        }

        $parts = $query->latest()->get();

        return view('parts.index', compact('parts'));
    }

    public function create()
    {
        $repairs = Repair::with('customer')->get();

        return view('parts.create', compact('repairs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'repair_id' => 'required|exists:repairs,id',
            'part_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'quantity' => 'required|integer|min:1',
            'unit_price' => 'required|numeric|min:0',
        ]);

        Part::create($validated);

        return redirect()->route('parts.index')
            ->with('success', 'Part record added successfully!');
    }

    public function edit($id)
    {
        $part = Part::findOrFail($id);
        $repairs = Repair::with('customer')->get();

        return view('parts.edit', compact('part', 'repairs'));
    }

    public function update(Request $request, $id)
    {
        $part = Part::findOrFail($id);

        $validated = $request->validate([
            'repair_id' => 'required|exists:repairs,id',
            'part_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'quantity' => 'required|integer|min:1',
            'unit_price' => 'required|numeric|min:0',
        ]);

        $part->update($validated);

        return redirect()->route('parts.index')
            ->with('success', 'Part record updated successfully!');
    }

    public function destroy($id)
    {
        $part = Part::findOrFail($id);
        $part->delete();

        return redirect()->route('parts.index')
            ->with('success', 'Part record deleted successfully!');
    }
}
