@extends('layouts.app')
@section('title', $vehicle->plate_number)
@section('page-title', 'Vehicle — ' . $vehicle->plate_number)

@section('topbar-actions')
    <a href="{{ route('services.create') }}" class="topbar-btn btn-primary">
        <i class="fas fa-plus"></i> New Service
    </a>
    <a href="{{ route('vehicles.edit', $vehicle) }}" class="topbar-btn btn-secondary">
        <i class="fas fa-edit"></i> Edit
    </a>
    <a href="{{ route('vehicles.index') }}" class="topbar-btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Back
    </a>
@endsection

@section('content')
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:20px;">
        {{-- VEHICLE DETAILS --}}
        <div class="card">
            <div class="card-header">
                <h3><i class="fas fa-car" style="color:var(--accent);margin-right:8px;"></i>Vehicle Info</h3>
            </div>
            <div class="card-body">
                <table style="width:100%;border-collapse:collapse;">
                    <tr>
                        <td style="color:var(--muted);padding:6px 0;width:150px;">Plate Number</td>
                        <td style="font-weight:700;font-family:'Rajdhani',sans-serif;font-size:18px;color:var(--accent);">
                            {{ $vehicle->plate_number }}</td>
                    </tr>
                    <tr>
                        <td style="color:var(--muted);padding:6px 0;">Make</td>
                        <td>{{ $vehicle->make }}</td>
                    </tr>
                    <tr>
                        <td style="color:var(--muted);padding:6px 0;">Model</td>
                        <td>{{ $vehicle->model }}</td>
                    </tr>
                    <tr>
                        <td style="color:var(--muted);padding:6px 0;">Category</td>
                        <td><span class="badge badge-regular">{{ $vehicle->category }}</span></td>
                    </tr>
                    @if($vehicle->color)
                        <tr>
                            <td style="color:var(--muted);padding:6px 0;">Color</td>
                            <td>{{ $vehicle->color }}</td>
                        </tr>
                    @endif
                    @if($vehicle->year_of_manufacture)
                        <tr>
                            <td style="color:var(--muted);padding:6px 0;">Year</td>
                            <td>{{ $vehicle->year_of_manufacture }}</td>
                        </tr>
                    @endif
                    @if($vehicle->chassis_number)
                        <tr>
                            <td style="color:var(--muted);padding:6px 0;">Chassis</td>
                            <td>{{ $vehicle->chassis_number }}</td>
                        </tr>
                    @endif
                    <tr>
                        <td style="color:var(--muted);padding:6px 0;">Current Mileage</td>
                        <td>{{ number_format($vehicle->current_mileage) }} km</td>
                    </tr>
                    <tr>
                        <td style="color:var(--muted);padding:6px 0;">Next Service</td>
                        <td style="color:{{ $vehicle->isOverdue() ? 'var(--danger)' : 'inherit' }};">
                            @if($vehicle->next_service_date) {{ $vehicle->next_service_date->format('d M Y') }} @else —
                            @endif
                            @if($vehicle->next_service_mileage) / {{ number_format($vehicle->next_service_mileage) }} km
                            @endif
                            @if($vehicle->isOverdue()) <span class="badge badge-unpaid"
                            style="margin-left:8px;">Overdue</span> @endif
                        </td>
                    </tr>
                </table>
            </div>
        </div>

        {{-- CUSTOMER --}}
        <div class="card">
            <div class="card-header">
                <h3><i class="fas fa-user" style="color:var(--accent);margin-right:8px;"></i>Owner</h3>
            </div>
            <div class="card-body">
                @if($vehicle->customer)
                    <table style="width:100%;border-collapse:collapse;">
                        <tr>
                            <td style="color:var(--muted);padding:6px 0;width:120px;">Name</td>
                            <td style="font-weight:600;">{{ $vehicle->customer->name }}</td>
                        </tr>
                        <tr>
                            <td style="color:var(--muted);padding:6px 0;">Phone</td>
                            <td>{{ $vehicle->customer->phone }}</td>
                        </tr>
                        @if($vehicle->customer->email)
                            <tr>
                                <td style="color:var(--muted);padding:6px 0;">Email</td>
                                <td>{{ $vehicle->customer->email }}</td>
                            </tr>
                        @endif
                        @if($vehicle->customer->address)
                            <tr>
                                <td style="color:var(--muted);padding:6px 0;">Address</td>
                                <td>{{ $vehicle->customer->address }}</td>
                            </tr>
                        @endif
                    </table>
                    <div style="margin-top:12px;">
                        <a href="{{ route('customers.show', $vehicle->customer) }}" class="btn btn-ghost btn-sm"><i
                                class="fas fa-eye"></i> View Customer</a>
                    </div>
                @else
                    <p style="color:var(--muted);">No owner linked.</p>
                @endif
            </div>
        </div>
    </div>

    {{-- SERVICE HISTORY --}}
    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-history" style="color:var(--accent);margin-right:8px;"></i>Service History</h3>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Entry No.</th>
                        <th>Type</th>
                        <th>Status</th>
                        <th>Mileage</th>
                        <th>Total Cost</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($vehicle->services as $service)
                        <tr>
                            <td><span
                                    style="color:var(--accent);font-weight:600;font-family:'Rajdhani',sans-serif;">{{ $service->garage_entry_no }}</span>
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
                            <td>KES {{ number_format($service->total_cost, 2) }}</td>
                            <td style="color:var(--muted);">{{ $service->created_at->format('d M Y') }}</td>
                            <td><a href="{{ route('services.show', $service) }}" class="btn btn-ghost btn-sm"><i
                                        class="fas fa-eye"></i></a></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="empty-state"><i class="fas fa-history"></i>
                                    <p>No service history yet</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection