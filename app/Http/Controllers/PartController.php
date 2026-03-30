<?php

namespace App\Http\Controllers;

use App\Models\Part;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PartController extends Controller
{
    public function index(Service $service): View
    {
        $parts = $service->parts()->latest()->get();
        return view('parts.index', compact('service', 'parts'));
    }

    public function store(Request $request, Service $service): RedirectResponse
    {
        $data = $request->validate([
            'part_name'   => 'required|string|max:255',
            'part_number' => 'nullable|string|max:100',
            'quantity'    => 'required|integer|min:1',
            'unit_price'  => 'required|numeric|min:0',
        ]);

        $service->parts()->create($data);  // total_price computed in Part::booted()

        return redirect()->route('parts.index', $service)
            ->with('success', 'Part added successfully.');
    }

    public function edit(Service $service, Part $part): View
    {
        return view('parts.edit', compact('service', 'part'));
    }

    public function update(Request $request, Service $service, Part $part): RedirectResponse
    {
        $data = $request->validate([
            'part_name'   => 'required|string|max:255',
            'part_number' => 'nullable|string|max:100',
            'quantity'    => 'required|integer|min:1',
            'unit_price'  => 'required|numeric|min:0',
        ]);

        $part->update($data);

        return redirect()->route('parts.index', $service)
            ->with('success', 'Part updated.');
    }

    public function destroy(Service $service, Part $part): RedirectResponse
    {
        $part->delete();
        return redirect()->route('parts.index', $service)
            ->with('success', 'Part removed.');
    }
}
