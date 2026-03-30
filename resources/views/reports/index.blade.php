@extends('layouts.app')
@section('title', 'Reports')
@section('page-title', 'Reports')

@section('content')
    <div style="display:grid;grid-template-columns:repeat(2,1fr);gap:20px;">
        {{-- By Date --}}
        <div class="card">
            <div class="card-header">
                <h3><i class="fas fa-calendar" style="color:var(--accent);margin-right:8px;"></i>Report by Date Range</h3>
            </div>
            <div class="card-body">
                <p style="color:var(--muted);margin-bottom:16px;">View all services within a specific date period.</p>
                <form method="GET" action="{{ route('reports.byDate') }}"
                    style="display:flex;flex-direction:column;gap:12px;">
                    <div class="form-group">
                        <label>Date From</label>
                        <input type="date" name="date_from"
                            value="{{ request('date_from', now()->startOfMonth()->format('Y-m-d')) }}" required>
                    </div>
                    <div class="form-group">
                        <label>Date To</label>
                        <input type="date" name="date_to" value="{{ request('date_to', now()->format('Y-m-d')) }}" required>
                    </div>
                    <button type="submit" class="btn btn-orange"><i class="fas fa-chart-line"></i> Generate</button>
                </form>
            </div>
        </div>

        {{-- By Vehicle Type --}}
        <div class="card">
            <div class="card-header">
                <h3><i class="fas fa-truck" style="color:var(--accent);margin-right:8px;"></i>Report by Vehicle Type</h3>
            </div>
            <div class="card-body">
                <p style="color:var(--muted);margin-bottom:16px;">Breakdown of services by vehicle category.</p>
                <a href="{{ route('reports.byVehicleType') }}" class="btn btn-orange"><i class="fas fa-chart-bar"></i> View
                    Report</a>
            </div>
        </div>

        {{-- By Service Type --}}
        <div class="card">
            <div class="card-header">
                <h3><i class="fas fa-wrench" style="color:var(--accent);margin-right:8px;"></i>Report by Service Type</h3>
            </div>
            <div class="card-body">
                <p style="color:var(--muted);margin-bottom:16px;">Regular vs Full service breakdown.</p>
                <div style="display:flex;gap:8px;">
                    <a href="{{ route('reports.byServiceType', ['type' => 'Regular']) }}" class="btn btn-ghost"><i
                            class="fas fa-wrench"></i> Regular</a>
                    <a href="{{ route('reports.byServiceType', ['type' => 'Full']) }}" class="btn btn-orange"><i
                            class="fas fa-tools"></i> Full</a>
                </div>
            </div>
        </div>

        {{-- Overdue --}}
        <div class="card">
            <div class="card-header">
                <h3><i class="fas fa-bell" style="color:var(--danger);margin-right:8px;"></i>Overdue Vehicles</h3>
            </div>
            <div class="card-body">
                <p style="color:var(--muted);margin-bottom:16px;">Vehicles that are past their scheduled service date or
                    mileage.</p>
                <a href="{{ route('reports.overdue') }}" class="btn btn-danger"><i class="fas fa-exclamation-triangle"></i>
                    View Overdue</a>
            </div>
        </div>

        {{-- Custom --}}
        <div class="card" style="grid-column:1/-1;">
            <div class="card-header">
                <h3><i class="fas fa-sliders-h" style="color:var(--accent);margin-right:8px;"></i>Custom Report</h3>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('reports.custom') }}"
                    style="display:grid;grid-template-columns:repeat(4,1fr);gap:12px;align-items:flex-end;">
                    <div class="form-group">
                        <label>Date From</label>
                        <input type="date" name="date_from" value="{{ request('date_from') }}">
                    </div>
                    <div class="form-group">
                        <label>Date To</label>
                        <input type="date" name="date_to" value="{{ request('date_to') }}">
                    </div>
                    <div class="form-group">
                        <label>Service Type</label>
                        <select name="service_type">
                            <option value="">All</option>
                            <option value="Regular" {{ request('service_type') == 'Regular' ? 'selected' : '' }}>Regular</option>
                            <option value="Full" {{ request('service_type') == 'Full' ? 'selected' : '' }}>Full</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status">
                            <option value="">All</option>
                            @foreach(['Open', 'In Progress', 'Completed', 'Closed'] as $s)
                                <option value="{{ $s }}" {{ request('status') == $s ? 'selected' : '' }}>{{ $s }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div style="grid-column:1/-1;">
                        <button type="submit" class="btn btn-orange"><i class="fas fa-search"></i> Run Custom
                            Report</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection