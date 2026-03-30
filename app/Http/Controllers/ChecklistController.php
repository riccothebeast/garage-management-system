<?php
// ============================================================
// ChecklistController.php
// ============================================================
namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\ServiceChecklist;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ChecklistController extends Controller
{
    public function show(Service $service): View
    {
        $checklist = $service->checklist ?? ServiceChecklist::create(['service_id' => $service->id]);
        $items     = $checklist->applicableItems();
        return view('checklist.show', compact('service', 'checklist', 'items'));
    }

    public function update(Request $request, Service $service): RedirectResponse
    {
        $checklist = $service->checklist;

        $items       = array_keys($checklist->applicableItems());
        $updateData  = [];

        foreach ($items as $item) {
            $updateData[$item]              = $request->boolean($item);
            $updateData["{$item}_note"]     = $request->input("{$item}_note");
        }
        $updateData['general_notes'] = $request->input('general_notes');

        $checklist->update($updateData);

        // Advance service status if not already in progress
        if ($service->status === 'Open') {
            $service->update(['status' => 'In Progress']);
        }

        return redirect()->route('services.show', $service)
            ->with('success', 'Checklist updated successfully.');
    }
}
