<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $customers = Customer::withCount('vehicles')
            ->when($request->search, fn($q) => $q->search($request->search))
            ->latest()
            ->paginate(15);

        return view('customers.index', compact('customers'));
    }

    public function create(): View
    {
        return view('customers.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name'      => 'required|string|max:255',
            'phone'     => 'required|string|max:20|unique:customers',
            'email'     => 'nullable|email|unique:customers',
            'address'   => 'nullable|string|max:500',
            'id_number' => 'nullable|string|max:50',
        ]);

        $customer = Customer::create($data);

        return redirect()->route('customers.show', $customer)
            ->with('success', "Customer {$customer->name} created successfully.");
    }

    public function show(Customer $customer): View
    {
        $customer->load(['vehicles.latestService', 'services' => fn($q) => $q->latest()->limit(10)]);
        return view('customers.show', compact('customer'));
    }

    public function edit(Customer $customer): View
    {
        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer): RedirectResponse
    {
        $data = $request->validate([
            'name'      => 'required|string|max:255',
            'phone'     => "required|string|max:20|unique:customers,phone,{$customer->id}",
            'email'     => "nullable|email|unique:customers,email,{$customer->id}",
            'address'   => 'nullable|string|max:500',
            'id_number' => 'nullable|string|max:50',
        ]);

        $customer->update($data);

        return redirect()->route('customers.show', $customer)
            ->with('success', 'Customer updated successfully.');
    }

    public function destroy(Customer $customer): RedirectResponse
    {
        $customer->delete();
        return redirect()->route('customers.index')
            ->with('success', 'Customer deleted successfully.');
    }

    /** AJAX: search returning customers by plate, name, or phone */
    public function search(Request $request)
    {
        $term      = $request->get('q', '');
        $customers = Customer::search($term)->with('vehicles')->limit(10)->get();
        return response()->json($customers);
    }
}
