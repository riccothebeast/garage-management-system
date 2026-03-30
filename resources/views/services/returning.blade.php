@extends('layouts.app')

@section('title', 'New Service - Returning Customer')
@section('page-title', 'New Service')

@section('content')
<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-user-check" style="color:var(--accent);margin-right:8px"></i>Step 2: Returning Customer Lookup</h3>
        <a href="{{ route('services.create') }}" class="btn btn-ghost btn-sm">← Back</a>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('services.returning') }}" class="mb-4">
            <div class="form-group">
                <label for="plate">Vehicle Plate Number</label>
                <input type="text" id="plate" name="plate" class="form-control" placeholder="Enter plate number (e.g., ABC-123)" value="{{ request('plate') }}" style="text-transform:uppercase;" required>
            </div>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-search"></i> Lookup Vehicle
            </button>
        </form>

        @if($vehicle)
            <hr>
            <h4>Vehicle Found</h4>
            <div class="vehicle-info">
                <p><strong>Plate:</strong> {{ $vehicle->plate_number }}</p>
                <p><strong>Make/Model:</strong> {{ $vehicle->make }} {{ $vehicle->model }}</p>
                <p><strong>Customer:</strong> {{ $vehicle->customer->name }}</p>
                <p><strong>Current Mileage:</strong> {{ number_format($vehicle->current_mileage) }} km</p>
                @if($vehicle->latestService)
                    <p><strong>Last Service:</strong> {{ $vehicle->latestService->created_at->format('d/m/Y') }}</p>
                @endif
            </div>
            <a href="{{ route('services.createForVehicle', $vehicle) }}" class="btn btn-success">
                <i class="fas fa-plus"></i> Proceed with this Vehicle
            </a>
        @elseif(request()->has('plate'))
            <div class="alert alert-warning">
                No vehicle found with plate number "{{ strtoupper(request('plate')) }}".
                Please check the plate number or <a href="{{ route('services.createNew') }}">create a new customer</a>.
            </div>
        @endif
    </div>
</div>
@endsection