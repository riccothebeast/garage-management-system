<?php

namespace App\Http\Controllers;

use App\Models\Repair;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RepairController extends Controller
{
    public function index(Service $service): View
    {
        $repairs = $service->repairs()->latest()->get();
        return view('repairs.index', compact('service', 'repairs'));
    }

    public function store(Request $request, Service $service): RedirectResponse
    {
        $data = $request->validate([
            'diagnosis'     => 'required|string|max:500',
            'repair_action' => 'required|string',
            'repair_cost'   => 'required|numeric|min:0',
            'status'        => 'required|in:Pending,In Progress,Completed',
        ]);

        $service->repairs()->create($data);

        return redirect()->route('repairs.index', $service)
            ->with('success', 'Repair/Diagnostic recorded.');
    }

    public function edit(Service $service, Repair $repair): View
    {
        return view('repairs.edit', compact('service', 'repair'));
    }

    public function update(Request $request, Service $service, Repair $repair): RedirectResponse
    {
        $data = $request->validate([
            'diagnosis'     => 'required|string|max:500',
            'repair_action' => 'required|string',
            'repair_cost'   => 'required|numeric|min:0',
            'status'        => 'required|in:Pending,In Progress,Completed',
        ]);

        $repair->update($data);

        return redirect()->route('repairs.index', $service)
            ->with('success', 'Repair updated.');
    }

    public function destroy(Service $service, Repair $repair): RedirectResponse
    {
        $repair->delete();
        return redirect()->route('repairs.index', $service)
            ->with('success', 'Repair record deleted.');
    }
}
