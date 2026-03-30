@extends('layouts.app')
@section('title', 'Checklist — ' . $service->garage_entry_no)
@section('page-title', 'Service Checklist')

@section('topbar-actions')
    <a href="{{ route('services.show', $service) }}" class="topbar-btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Back to Service
    </a>
    <a href="{{ route('services.print-checklist', $service) }}" class="topbar-btn btn-secondary" target="_blank">
        <i class="fas fa-print"></i> Print
    </a>
@endsection

@section('content')
@php
    $stats = $checklist->completionStats();
    $pct   = $stats['total'] > 0 ? round(($stats['completed'] / $stats['total']) * 100) : 0;
@endphp

{{-- SERVICE SUMMARY HEADER --}}
<div class="card" style="margin-bottom:20px;">
    <div class="card-body" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:16px;">
        <div>
            <div style="font-family:'Rajdhani',sans-serif;font-size:22px;font-weight:700;color:var(--accent);">
                {{ $service->garage_entry_no }}
            </div>
            <div style="color:var(--muted);font-size:13px;margin-top:2px;">
                {{ $service->vehicle->plate_number }} &mdash;
                {{ $service->vehicle->make }} {{ $service->vehicle->model }} &mdash;
                {{ $service->customer->name }}
            </div>
        </div>
        <div style="display:flex;align-items:center;gap:20px;">
            <div style="text-align:center;">
                <div style="font-family:'Rajdhani',sans-serif;font-size:28px;font-weight:700;color:{{ $pct == 100 ? 'var(--success)' : 'var(--accent)' }};">
                    {{ $pct }}%
                </div>
                <div style="color:var(--muted);font-size:11px;">{{ $stats['completed'] }} / {{ $stats['total'] }} done</div>
            </div>
            <span class="badge {{ $service->service_type === 'Full' ? 'badge-full' : 'badge-regular' }}" style="font-size:13px;padding:6px 16px;">
                {{ $service->service_type }} Service
            </span>
        </div>
    </div>
    {{-- PROGRESS BAR --}}
    <div style="height:4px;background:var(--border);">
        <div style="height:4px;width:{{ $pct }}%;background:{{ $pct == 100 ? 'var(--success)' : 'var(--accent)' }};transition:width 0.4s;"></div>
    </div>
</div>

{{-- CHECKLIST FORM --}}
<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-clipboard-list" style="color:var(--accent);margin-right:8px;"></i>Inspection Items</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('services.checklist.update', $service) }}">
            @csrf

            @foreach($items as $key => $label)
            <div class="checklist-item">
                <input type="checkbox"
                       class="check-toggle"
                       name="{{ $key }}"
                       id="{{ $key }}"
                       value="1"
                       {{ $checklist->$key ? 'checked' : '' }}>
                <div style="flex:1;">
                    <label for="{{ $key }}" class="check-label" style="cursor:pointer;font-size:14px;font-weight:500;color:var(--text);text-transform:none;letter-spacing:0;">
                        {{ $label }}
                    </label>
                    <div class="check-note" style="margin-top:6px;">
                        <input type="text"
                               name="{{ $key }}_note"
                               value="{{ old($key . '_note', $checklist->{$key . '_note'}) }}"
                               placeholder="Note (optional)"
                               style="font-size:12px;padding:6px 10px;">
                    </div>
                </div>
            </div>
            @endforeach

            {{-- GENERAL NOTES --}}
            <div class="form-group" style="margin-top:20px;">
                <label>General Notes</label>
                <textarea name="general_notes" rows="3" placeholder="Overall observations, recommendations...">{{ old('general_notes', $checklist->general_notes) }}</textarea>
            </div>

            <div class="form-actions" style="margin-top:20px;">
                <button type="submit" class="btn btn-orange" style="padding:10px 24px;">
                    <i class="fas fa-save"></i> Save Checklist
                </button>
                <a href="{{ route('services.show', $service) }}" class="btn btn-ghost">View Service</a>
            </div>
        </form>
    </div>
</div>
@endsection
