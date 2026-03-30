<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class VehicleController extends Controller
{
    public function index(Request $request): View
    {
        $vehicles = Vehicle::with('customer')
            ->when($request->search, fn($q) => $q->search($request->search))
            ->when($request->category, fn($q) => $q->where('category', $request->category))
            ->latest()
            ->paginate(15);

        return view('vehicles.index', compact('vehicles'));
    }

    public function create(Request $request): View
    {
        $customers    = Customer::orderBy('name')->get();
        $preselected  = $request->customer_id
            ? Customer::find($request->customer_id)
            : null;
        $categories   = ['Car', 'Van', 'Mini Truck', 'Truck', 'Trailer'];

        return view('vehicles.create', compact('customers', 'preselected', 'categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'customer_id'          => 'required|exists:customers,id',
            'plate_number'         => 'required|string|max:20|unique:vehicles',
            'make'                 => 'required|string|max:100',
            'model'                => 'required|string|max:100',
            'category'             => 'required|in:Car,Van,Mini Truck,Truck,Trailer',
            'chassis_number'       => 'nullable|string|max:50|unique:vehicles',
            'color'                => 'nullable|string|max:50',
            'year_of_manufacture'  => 'nullable|digits:4|integer|min:1970|max:' . date('Y'),
            'current_mileage'      => 'required|integer|min:0',
        ]);

        $vehicle = Vehicle::create($data);

        return redirect()->route('vehicles.show', $vehicle)
            ->with('success', "Vehicle {$vehicle->plate_number} registered successfully.");
    }

    public function show(Vehicle $vehicle): View
    {
        $vehicle->load(['customer', 'services' => fn($q) => $q->with('payments')->latest()]);
        return view('vehicles.show', compact('vehicle'));
    }

    public function edit(Vehicle $vehicle): View
    {
        $customers  = Customer::orderBy('name')->get();
        $categories = ['Car', 'Van', 'Mini Truck', 'Truck', 'Trailer'];
        return view('vehicles.edit', compact('vehicle', 'customers', 'categories'));
    }

    public function update(Request $request, Vehicle $vehicle): RedirectResponse
    {
        $data = $request->validate([
            'customer_id'          => 'required|exists:customers,id',
            'plate_number'         => "required|string|max:20|unique:vehicles,plate_number,{$vehicle->id}",
            'make'                 => 'required|string|max:100',
            'model'                => 'required|string|max:100',
            'category'             => 'required|in:Car,Van,Mini Truck,Truck,Trailer',
            'chassis_number'       => "nullable|string|max:50|unique:vehicles,chassis_number,{$vehicle->id}",
            'color'                => 'nullable|string|max:50',
            'year_of_manufacture'  => 'nullable|digits:4|integer|min:1970|max:' . date('Y'),
            'current_mileage'      => 'required|integer|min:0',
        ]);

        $vehicle->update($data);

        return redirect()->route('vehicles.show', $vehicle)
            ->with('success', 'Vehicle updated successfully.');
    }

    public function destroy(Vehicle $vehicle): RedirectResponse
    {
        $vehicle->delete();
        return redirect()->route('vehicles.index')
            ->with('success', 'Vehicle deleted.');
    }

    /** AJAX: look up vehicle by plate number */
    public function lookup(Request $request)
    {
        $plate   = strtoupper(trim($request->get('plate', '')));
        $vehicle = Vehicle::with(['customer', 'latestService'])
            ->where('plate_number', $plate)
            ->first();

        if (! $vehicle) {
            return response()->json(['found' => false]);
        }

        return response()->json(['found' => true, 'vehicle' => $vehicle]);
    }
}
