<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Vehicle;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(): View
    {
        return view('reports.index');
    }

    /** Report by date range */
    public function byDate(Request $request): View
    {
        $request->validate([
            'date_from' => 'required|date',
            'date_to'   => 'required|date|after_or_equal:date_from',
        ]);

        $services = Service::with(['vehicle', 'customer', 'payments'])
            ->whereBetween('created_at', [$request->date_from, $request->date_to . ' 23:59:59'])
            ->latest()
            ->get();

        $summary = [
            'total_services'  => $services->count(),
            'total_revenue'   => Payment::whereIn('service_id', $services->pluck('id'))->sum('amount_paid'),
            'regular_count'   => $services->where('service_type', 'Regular')->count(),
            'full_count'      => $services->where('service_type', 'Full')->count(),
        ];

        return view('reports.by-date', compact('services', 'summary', 'request'));
    }

    /** Report by vehicle type/category */
    public function byVehicleType(Request $request): View
    {
        $data = Vehicle::select('category', DB::raw('count(*) as total'))
            ->groupBy('category')
            ->get();

        $servicesByCategory = Service::with('vehicle')
            ->when($request->category, fn($q) => $q->whereHas('vehicle', fn($v) => $v->where('category', $request->category)))
            ->latest()
            ->paginate(15);

        return view('reports.by-vehicle-type', compact('data', 'servicesByCategory'));
    }

    /** Report by service type (Regular vs Full) */
    public function byServiceType(Request $request): View
    {
        $type     = $request->get('type', 'Regular');
        $services = Service::with(['vehicle', 'customer'])
            ->where('service_type', $type)
            ->when($request->date_from, fn($q) => $q->whereDate('created_at', '>=', $request->date_from))
            ->when($request->date_to,   fn($q) => $q->whereDate('created_at', '<=', $request->date_to))
            ->latest()
            ->paginate(15);

        $totals = [
            'regular' => Service::where('service_type', 'Regular')->count(),
            'full'    => Service::where('service_type', 'Full')->count(),
        ];

        return view('reports.by-service-type', compact('services', 'type', 'totals'));
    }

    /** Custom report with multiple filters */
    public function custom(Request $request): View
    {
        $services = Service::with(['vehicle', 'customer', 'payments'])
            ->when($request->date_from,    fn($q) => $q->whereDate('created_at', '>=', $request->date_from))
            ->when($request->date_to,      fn($q) => $q->whereDate('created_at', '<=', $request->date_to))
            ->when($request->service_type, fn($q) => $q->where('service_type', $request->service_type))
            ->when($request->status,       fn($q) => $q->where('status', $request->status))
            ->when($request->category,     fn($q) => $q->whereHas('vehicle', fn($v) => $v->where('category', $request->category)))
            ->latest()
            ->paginate(20);

        return view('reports.custom', compact('services'));
    }

    /** Overdue vehicles (need service) */
    public function overdue(): View
    {
        $overdueVehicles = Vehicle::with(['customer', 'latestService'])
            ->where(function ($q) {
                $q->where('next_service_date', '<', now())
                  ->orWhereColumn('current_mileage', '>=', 'next_service_mileage');
            })
            ->get();

        return view('reports.overdue', compact('overdueVehicles'));
    }
}
