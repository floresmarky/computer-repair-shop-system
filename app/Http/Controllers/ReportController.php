<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Repair;
use App\Models\Billing;
use App\Models\Service;
use App\Models\Part;

class ReportController extends Controller
{
    public function index()
    {
        $totalCustomers = Customer::count();
        $totalRepairs = Repair::count();

        $pendingRepairs = Repair::where('status', 'Pending')->count();
        $inProgressRepairs = Repair::where('status', 'In Progress')->count();
        $completedRepairs = Repair::where('status', 'Completed')->count();

        $totalRevenue = Billing::sum('amount_paid');

        $totalOutstanding = Repair::with(['services', 'parts', 'billing'])
            ->get()
            ->sum(function ($repair) {
                $serviceTotal = $repair->services->sum('cost');

                $partsTotal = $repair->parts->sum(function ($part) {
                    return $part->quantity * $part->unit_price;
                });

                $paid = $repair->billing->amount_paid ?? 0;

                return max(0, $serviceTotal + $partsTotal - $paid);
            });

        $repairs = Repair::with('customer')->latest()->get();

        $services = Service::selectRaw('service_name, COUNT(*) as total_used')
            ->groupBy('service_name')
            ->orderByDesc('total_used')
            ->get();

        return view('reports.index', compact(
            'totalCustomers',
            'totalRepairs',
            'pendingRepairs',
            'inProgressRepairs',
            'completedRepairs',
            'totalRevenue',
            'totalOutstanding',
            'repairs',
            'services'
        ));
    }
}
