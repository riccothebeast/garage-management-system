@extends('layouts.app')
@section('title', 'Vehicles')
@section('page-title', 'Vehicles')

@section('topbar-actions')
    <a href="{{ route('vehicles.create') }}" class="topbar-btn btn-primary">
        <i class="fas fa-plus"></i> Add Vehicle
    </a>
@endsection

@section('content')
    {{-- FILTERS --}}
    <div class="card" style="margin-bottom:20px;">
        <div class="card-body">
            <form method="GET" action="{{ route('vehicles.index') }}"
                style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end;">
                <div class="search-bar" style="flex:2;min-width:200px;">
                    <i class="fas fa-search"></i>
                    <input type="text" name="search" placeholder="Search plate, chassis, make..."
                        value="{{ request('search') }}">
                </div>
                <div class="form-group" style="flex:1;min-width:160px;">
                    <label>Category</label>
                    <select name="category">
                        <option value="">All Categories</option>
                        @foreach(['Car', 'Van', 'Mini Truck', 'Truck', 'Trailer'] as $cat)
                            <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>
                <div style="display:flex;gap:8px;padding-bottom:0;">
                    <button type="submit" class="btn btn-orange"><i class="fas fa-filter"></i> Filter</button>
                    <a href="{{ route('vehicles.index') }}" class="btn btn-ghost">Clear</a>
                </div>
            </form>
        </div>
    </div>

    {{-- TABLE --}}
    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-car" style="color:var(--accent);margin-right:8px;"></i>Registered Vehicles</h3>
            <span style="color:var(--muted);font-size:13px;">{{ $vehicles->total() }} vehicles</span>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Plate No.</th>
                        <th>Make / Model</th>
                        <th>Category</th>
                        <th>Owner</th>
                        <th>Mileage</th>
                        <th>Next Service</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($vehicles as $vehicle)
                        <tr>
                            <td><span
                                    style="font-weight:600;font-family:'Rajdhani',sans-serif;">{{ $vehicle->plate_number }}</span>
                            </td>
                            <td>{{ $vehicle->make }} {{ $vehicle->model }}</td>
                            <td><span class="badge badge-regular">{{ $vehicle->category }}</span></td>
                            <td>
                                @if($vehicle->customer)
                                    <a href="{{ route('customers.show', $vehicle->customer) }}"
                                        style="color:var(--text);">{{ $vehicle->customer->name }}</a>
                                @else
                                    <span style="color:var(--muted);">—</span>
                                @endif
                            </td>
                            <td style="color:var(--muted);">{{ number_format($vehicle->current_mileage) }} km</td>
                            <td>
                                @if($vehicle->next_service_date)
                                    <span style="color:{{ $vehicle->isOverdue() ? 'var(--danger)' : 'var(--muted)' }};">
                                        {{ $vehicle->next_service_date->format('d M Y') }}
                                        @if($vehicle->isOverdue()) <i class="fas fa-exclamation-triangle"></i> @endif
                                    </span>
                                @else
                                    <span style="color:var(--muted);">—</span>
                                @endif
                            </td>
                            <td>
                                @if($vehicle->isOverdue())
                                    <span class="badge badge-unpaid">Overdue</span>
                                @else
                                    <span class="badge badge-completed">OK</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('vehicles.show', $vehicle) }}" class="btn btn-ghost btn-sm"><i
                                        class="fas fa-eye"></i></a>
                                <a href="{{ route('vehicles.edit', $vehicle) }}" class="btn btn-ghost btn-sm"><i
                                        class="fas fa-edit"></i></a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8">
                                <div class="empty-state"><i class="fas fa-car"></i>
                                    <p>No vehicles found</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($vehicles->hasPages())
            <div class="pagination-wrap">{{ $vehicles->withQueryString()->links() }}</div>
        @endif
    </div>
@endsection