@extends('layouts.app')
@section('title', 'Overdue Vehicles')
@section('page-title', 'Overdue Vehicles')

@section('topbar-actions')
    <a href="{{ route('reports.index') }}" class="topbar-btn btn-secondary"><i class="fas fa-arrow-left"></i> Reports</a>
@endsection

@section('content')
    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-exclamation-triangle" style="color:var(--danger);margin-right:8px;"></i>Vehicles Overdue
                for Service</h3>
            <span style="color:var(--danger);font-size:13px;font-weight:600;">{{ $overdueVehicles->count() }} overdue</span>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Plate</th>
                        <th>Make / Model</th>
                        <th>Category</th>
                        <th>Owner</th>
                        <th>Current Mileage</th>
                        <th>Next Service Date</th>
                        <th>Next Service Mileage</th>
                        <th>Last Service</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($overdueVehicles as $vehicle)
                        <tr>
                            <td><span
                                    style="font-weight:700;font-family:'Rajdhani',sans-serif;color:var(--danger);">{{ $vehicle->plate_number }}</span>
                            </td>
                            <td>{{ $vehicle->make }} {{ $vehicle->model }}</td>
                            <td><span class="badge badge-regular">{{ $vehicle->category }}</span></td>
                            <td>
                                @if($vehicle->customer)
                                    <a href="{{ route('customers.show', $vehicle->customer) }}"
                                        style="color:var(--text);">{{ $vehicle->customer->name }}</a>
                                    <div style="color:var(--muted);font-size:12px;">{{ $vehicle->customer->phone }}</div>
                                @else
                                    <span style="color:var(--muted);">—</span>
                                @endif
                            </td>
                            <td>{{ number_format($vehicle->current_mileage) }} km</td>
                            <td>
                                @if($vehicle->next_service_date)
                                    <span style="color:var(--danger);">
                                        {{ $vehicle->next_service_date->format('d M Y') }}
                                        <br><small>({{ $vehicle->next_service_date->diffForHumans() }})</small>
                                    </span>
                                @else
                                    <span style="color:var(--muted);">—</span>
                                @endif
                            </td>
                            <td>
                                @if($vehicle->next_service_mileage)
                                    <span
                                        style="color:{{ $vehicle->current_mileage >= $vehicle->next_service_mileage ? 'var(--danger)' : 'var(--muted)' }};">
                                        {{ number_format($vehicle->next_service_mileage) }} km
                                    </span>
                                @else
                                    <span style="color:var(--muted);">—</span>
                                @endif
                            </td>
                            <td style="color:var(--muted);">
                                @if($vehicle->latestService)
                                    {{ $vehicle->latestService->created_at->format('d M Y') }}
                                @else
                                    Never serviced
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('vehicles.show', $vehicle) }}" class="btn btn-ghost btn-sm"><i
                                        class="fas fa-eye"></i></a>
                                <a href="{{ route('services.create') }}" class="btn btn-orange btn-sm"><i
                                        class="fas fa-plus"></i> Service</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9">
                                <div class="empty-state">
                                    <i class="fas fa-check-circle" style="color:var(--success);"></i>
                                    <p>No overdue vehicles. All vehicles are up to date!</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection