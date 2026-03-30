<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Vehicle;
use App\Models\Customer;
use App\Models\ServiceType;
use App\Models\ServiceChecklist;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

class ServiceController extends Controller
{
    public function index(Request $request): View
    {
        $services = Service::with(['vehicle', 'customer'])
            ->when($request->status, fn($q) => $q->status($request->status))
            ->when($request->service_type, fn($q) => $q->serviceType($request->service_type))
            ->when($request->date_from, fn($q) => $q->whereDate('created_at', '>=', $request->date_from))
            ->when($request->date_to, fn($q) => $q->whereDate('created_at', '<=', $request->date_to))
            ->latest()
            ->paginate(15);

        return view('services.index', compact('services'));
    }

    /** Step 1: New or Returning customer selection */
    public function create(): View
    {
        return view('services.create');
    }

    /** Step 2a: New customer — show full form */
    public function createNew(): View
    {
        $categories = ['Car', 'Van', 'Mini Truck', 'Truck', 'Trailer'];
        $serviceTypes = ServiceType::where('is_active', true)->get();
        return view('services.create-new', compact('categories', 'serviceTypes'));
    }

    /** Step 2b: Returning customer — lookup by plate */
    public function returning(Request $request): View
    {
        $vehicle = null;
        if ($request->filled('plate')) {
            $vehicle = Vehicle::with(['customer', 'latestService'])
                ->where('plate_number', strtoupper($request->plate))
                ->first();
        }
        return view('services.returning', compact('vehicle'));
    }

    /** Step 2b: Returning customer — create service for existing vehicle */
    public function createForVehicle(Vehicle $vehicle): View
    {
        $serviceTypes = ServiceType::where('is_active', true)->get();
        return view('services.create-for-vehicle', compact('vehicle', 'serviceTypes'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            // Customer fields (only for new customers)
            'is_new_customer' => 'required|boolean',
            'customer_id' => 'required_if:is_new_customer,false|exists:customers,id|nullable',
            'customer_name' => 'required_if:is_new_customer,true|string|max:255|nullable',
            'customer_phone' => 'required_if:is_new_customer,true|string|max:20|nullable',
            'customer_email' => 'nullable|email',
            // Vehicle fields
            'vehicle_id' => 'required_if:is_new_customer,false|exists:vehicles,id|nullable',
            'plate_number' => 'required_if:is_new_customer,true|string|max:20|nullable',
            'make' => 'required_if:is_new_customer,true|string|max:100|nullable',
            'model' => 'required_if:is_new_customer,true|string|max:100|nullable',
            'category' => 'required_if:is_new_customer,true|in:Car,Van,Mini Truck,Truck,Trailer|nullable',
            'chassis_number' => 'nullable|string|max:50',
            // Service fields
            'service_type_id' => 'required|exists:service_types,id',
            'driver_name' => 'required|string|max:255',
            'driver_phone' => 'required|string|max:20',
            'driver_email' => 'nullable|email',
            'mileage_at_service' => 'required|integer|min:0',
            'notes' => 'nullable|string',
        ]);

        DB::transaction(function () use ($data, $request, &$service) {
            // Get the service type and its labour cost
            $serviceType = ServiceType::findOrFail($data['service_type_id']);

            // Create or retrieve customer
            if ($data['is_new_customer']) {
                // Try to find existing customer by email or phone
                $customer = null;

                if (!empty($data['customer_email'])) {
                    $customer = Customer::where('email', $data['customer_email'])->first();
                }

                if (!$customer) {
                    $customer = Customer::where('phone', $data['customer_phone'])->first();
                }

                // If customer doesn't exist, create a new one
                if (!$customer) {
                    $customer = Customer::create([
                        'name' => $data['customer_name'],
                        'phone' => $data['customer_phone'],
                        'email' => $data['customer_email'] ?? null,
                    ]);
                }

                // Check if vehicle with this plate or chassis number already exists
                $vehicle = Vehicle::where('plate_number', strtoupper($data['plate_number']))->first();

                // Also check by chassis number if provided (globally unique)
                if (!$vehicle && !empty($data['chassis_number'])) {
                    $vehicle = Vehicle::where('chassis_number', $data['chassis_number'])->first();
                }

                // If vehicle doesn't exist, create a new one
                if (!$vehicle) {
                    $vehicle = Vehicle::create([
                        'customer_id' => $customer->id,
                        'plate_number' => strtoupper($data['plate_number']),
                        'make' => $data['make'],
                        'model' => $data['model'],
                        'category' => $data['category'],
                        'chassis_number' => $data['chassis_number'] ?? null,
                        'current_mileage' => $data['mileage_at_service'],
                    ]);
                } else {
                    // Vehicle already exists, use it
                    $customer = $vehicle->customer;
                }
            } else {
                $vehicle = Vehicle::findOrFail($data['vehicle_id']);
                $customer = $vehicle->customer;
            }

            // Build service record object
            $service = new Service([
                'garage_entry_no' => Service::generateEntryNumber(),
                'vehicle_id' => $vehicle->id,
                'customer_id' => $customer->id,
                'service_type_id' => $data['service_type_id'],
                'driver_name' => $data['driver_name'],
                'driver_phone' => $data['driver_phone'],
                'driver_email' => $data['driver_email'] ?? null,
                'mileage_at_service' => $data['mileage_at_service'],
                'labour_cost' => $serviceType->labour_cost,
                'total_cost' => $serviceType->labour_cost,
                'notes' => $data['notes'] ?? null,
                'status' => 'Open',
                'created_by' => auth()->id(),
            ]);

            // Auto-schedule next service
            $service->next_service_mileage = $service->calculateNextServiceMileage();
            $service->next_service_date = $service->calculateNextServiceDate();

            // Save the service record
            $service->save();

            // Update vehicle mileage
            $vehicle->update([
                'current_mileage' => $data['mileage_at_service'],
                'next_service_mileage' => $service->next_service_mileage,
                'next_service_date' => $service->next_service_date,
            ]);

            // Create empty checklist
            ServiceChecklist::create(['service_id' => $service->id]);
        });

        return redirect()->route('payments.indexForService', $service)
            ->with('success', "Service {$service->garage_entry_no} created successfully. Please record payment.");
    }

    public function show(Service $service): View
    {
        $service->load(['vehicle', 'customer', 'checklist', 'parts', 'repairs', 'payments', 'createdBy']);
        return view('services.show', compact('service'));
    }

    public function edit(Service $service): View
    {
        return view('services.edit', compact('service'));
    }

    public function update(Request $request, Service $service): RedirectResponse
    {
        $data = $request->validate([
            'driver_name' => 'required|string|max:255',
            'driver_phone' => 'required|string|max:20',
            'driver_email' => 'nullable|email',
            'labour_cost' => 'nullable|numeric|min:0',
            'status' => 'required|in:Open,In Progress,Completed,Closed',
            'notes' => 'nullable|string',
        ]);

        $service->update($data);
        $service->recalculateTotalCost();

        return redirect()->route('services.show', $service)
            ->with('success', 'Service updated.');
    }

    public function close(Service $service): RedirectResponse
    {
        $service->update(['status' => 'Closed']);
        return redirect()->route('services.show', $service)
            ->with('success', "Service {$service->garage_entry_no} closed.");
    }

    /** Print service checklist view */
    public function printChecklist(Service $service): View
    {
        $service->load(['vehicle', 'customer', 'checklist']);
        return view('services.print-checklist', compact('service'));
    }

    /** Print service report view */
    public function printReport(Service $service): View
    {
        $service->load(['vehicle', 'customer', 'checklist', 'parts', 'repairs', 'payments']);
        return view('services.print-report', compact('service'));
    }
}
