@extends('layouts.app')
@section('title', 'All Services')
@section('page-title', 'All Services')

@section('topbar-actions')
    <a href="{{ route('services.create') }}" class="topbar-btn btn-primary">
        <i class="fas fa-plus"></i> New Service
    </a>
@endsection

@section('content')
    {{-- FILTERS --}}
    <div class="card" style="margin-bottom:20px;">
        <div class="card-body">
            <form method="GET" action="{{ route('services.index') }}"
                style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end;">
                <div class="form-group" style="flex:1;min-width:160px;">
                    <label>Status</label>
                    <select name="status">
                        <option value="">All Statuses</option>
                        @foreach(['Open', 'In Progress', 'Completed', 'Closed'] as $s)
                            <option value="{{ $s }}" {{ request('status') == $s ? 'selected' : '' }}>{{ $s }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group" style="flex:1;min-width:160px;">
                    <label>Service Type</label>
                    <select name="service_type">
                        <option value="">All Types</option>
                        <option value="Regular" {{ request('service_type') == 'Regular' ? 'selected' : '' }}>Regular</option>
                        <option value="Full" {{ request('service_type') == 'Full' ? 'selected' : '' }}>Full</option>
                    </select>
                </div>
                <div class="form-group" style="flex:1;min-width:140px;">
                    <label>Date From</label>
                    <input type="date" name="date_from" value="{{ request('date_from') }}">
                </div>
                <div class="form-group" style="flex:1;min-width:140px;">
                    <label>Date To</label>
                    <input type="date" name="date_to" value="{{ request('date_to') }}">
                </div>
                <div style="display:flex;gap:8px;padding-bottom:0;">
                    <button type="submit" class="btn btn-orange"><i class="fas fa-filter"></i> Filter</button>
                    <a href="{{ route('services.index') }}" class="btn btn-ghost">Clear</a>
                </div>
            </form>
        </div>
    </div>

    {{-- SERVICES TABLE --}}
    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-wrench" style="color:var(--accent);margin-right:8px;"></i>Services</h3>
            <span style="color:var(--muted);font-size:13px;">{{ $services->total() }} records</span>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Entry No.</th>
                        <th>Vehicle</th>
                        <th>Customer</th>
                        <th>Type</th>
                        <th>Status</th>
                        <th>Mileage</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($services as $service)
                        <tr>
                            <td><span
                                    style="color:var(--accent);font-weight:600;font-family:'Rajdhani',sans-serif;">{{ $service->garage_entry_no }}</span>
                            </td>
                            <td>
                                <a href="{{ route('vehicles.show', $service->vehicle) }}" style="color:var(--text);">
                                    {{ $service->vehicle->plate_number }}
                                </a>
                                <div style="color:var(--muted);font-size:12px;">{{ $service->vehicle->make }}
                                    {{ $service->vehicle->model }}</div>
                            </td>
                            <td>
                                <a href="{{ route('customers.show', $service->customer) }}" style="color:var(--text);">
                                    {{ $service->customer->name }}
                                </a>
                            </td>
                            <td><span
                                    class="badge {{ $service->service_type === 'Full' ? 'badge-full' : 'badge-regular' }}">{{ $service->service_type }}</span>
                            </td>
                            <td>
                                @php $s = $service->status; @endphp
                                <span
                                    class="badge {{ $s === 'Open' ? 'badge-open' : ($s === 'In Progress' ? 'badge-progress' : ($s === 'Completed' ? 'badge-completed' : 'badge-closed')) }}">{{ $s }}</span>
                            </td>
                            <td style="color:var(--muted);">{{ number_format($service->mileage_at_service) }} km</td>
                            <td style="color:var(--muted);">{{ $service->created_at->format('d M Y') }}</td>
                            <td>
                                <a href="{{ route('services.show', $service) }}" class="btn btn-ghost btn-sm"><i
                                        class="fas fa-eye"></i></a>
                                <a href="{{ route('services.checklist', $service) }}" class="btn btn-ghost btn-sm"
                                    title="Checklist"><i class="fas fa-clipboard-list"></i></a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8">
                                <div class="empty-state"><i class="fas fa-wrench"></i>
                                    <p>No services found</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($services->hasPages())
            <div class="pagination-wrap">{{ $services->withQueryString()->links() }}</div>
        @endif
    </div>
@endsection