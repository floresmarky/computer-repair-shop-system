<?php

namespace App\Http\Controllers;

use App\Models\Billing;
use App\Models\Repair;
use Illuminate\Http\Request;

class BillingController extends Controller
{
    public function index()
    {
        $repairs = Repair::with(['customer', 'services', 'parts', 'billing'])
            ->get();

        return view('billings.index', compact('repairs'));
    }

    public function create($repairId)
    {
        $repair = Repair::with(['services', 'parts', 'billing'])
            ->findOrFail($repairId);

        $total = $repair->services->sum('cost')
            + $repair->parts->sum(function ($part) {
                return $part->quantity * $part->unit_price;
            });

        if ($repair->billing) {
            return redirect()->route('billings.index')
                ->with('success', 'A bill already exists for this repair.');
        }

        Billing::create([
            'repair_id' => $repair->id,
            'amount_paid' => 0,
        ]);

        return redirect()->route('billings.index')
            ->with('success', 'Bill created successfully!');
    }

    public function edit($id)
    {
        $billing = Billing::with('repair.customer')->findOrFail($id);

        $repair = Repair::with(['services', 'parts'])
            ->findOrFail($billing->repair_id);

        $total = $repair->services->sum('cost')
            + $repair->parts->sum(function ($part) {
                return $part->quantity * $part->unit_price;
            });

        return view('billings.edit', compact('billing', 'repair', 'total'));
    }

    public function update(Request $request, $id)
    {
        $billing = Billing::findOrFail($id);

        $repair = Repair::with(['services', 'parts'])
            ->findOrFail($billing->repair_id);

        $total = $repair->services->sum('cost')
            + $repair->parts->sum(function ($part) {
                return $part->quantity * $part->unit_price;
            });

        $validated = $request->validate([
            'amount_paid' => 'required|numeric|min:0|max:' . $total,
            'payment_date' => 'nullable|date',
        ]);

        $billing->update($validated);

        return redirect()->route('billings.index')
            ->with('success', 'Payment recorded successfully!');
    }
}

