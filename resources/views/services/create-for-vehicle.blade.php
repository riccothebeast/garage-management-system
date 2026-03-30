@extends('layouts.app')

@section('title', 'New Service - Service Details')
@section('page-title', 'New Service')

@section('content')
<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-wrench" style="color:var(--accent);margin-right:8px"></i>Step 3: Service Details</h3>
        <a href="{{ route('services.returning', ['plate' => $vehicle->plate_number]) }}" class="btn btn-ghost btn-sm">← Back</a>
    </div>
    <div class="card-body">
        <div class="vehicle-summary mb-4">
            <h4>Vehicle Information</h4>
            <p><strong>Plate:</strong> {{ $vehicle->plate_number }}</p>
            <p><strong>Make/Model:</strong> {{ $vehicle->make }} {{ $vehicle->model }}</p>
            <p><strong>Customer:</strong> {{ $vehicle->customer->name }}</p>
            <p><strong>Current Mileage:</strong> {{ number_format($vehicle->current_mileage) }} km</p>
        </div>

        <form method="POST" action="{{ route('services.store') }}">
            @csrf
            <input type="hidden" name="is_new_customer" value="0">
            <input type="hidden" name="vehicle_id" value="{{ $vehicle->id }}">
            <input type="hidden" name="customer_id" value="{{ $vehicle->customer->id }}">

            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="service_type_id">Service Type *</label>
                    <select id="service_type_id" name="service_type_id" class="form-control" required>
                        <option value="">Select Service Type</option>
                        @foreach($serviceTypes as $type)
                            <option value="{{ $type->id }}" {{ old('service_type_id') == $type->id ? 'selected' : '' }}>
                                {{ $type->name }} (KES {{ number_format($type->labour_cost, 2) }})
                            </option>
                        @endforeach
                    </select>
                    @error('service_type_id') <div class="text-danger">{{ $message }}</div> @enderror
                </div>
                <div class="form-group col-md-6">
                    <label for="mileage_at_service">Mileage at Service *</label>
                    <input type="number" id="mileage_at_service" name="mileage_at_service" class="form-control" min="{{ $vehicle->current_mileage }}" value="{{ old('mileage_at_service', $vehicle->current_mileage) }}" required>
                    @error('mileage_at_service') <div class="text-danger">{{ $message }}</div> @enderror
                </div>
            </div>

            <h4>Driver Information</h4>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="driver_name">Driver Name *</label>
                    <input type="text" id="driver_name" name="driver_name" class="form-control" value="{{ old('driver_name') }}" required>
                    @error('driver_name') <div class="text-danger">{{ $message }}</div> @enderror
                </div>
                <div class="form-group col-md-6">
                    <label for="driver_phone">Driver Phone *</label>
                    <input type="tel" id="driver_phone" name="driver_phone" class="form-control" value="{{ old('driver_phone') }}" required>
                    @error('driver_phone') <div class="text-danger">{{ $message }}</div> @enderror
                </div>
            </div>
            <div class="form-group">
                <label for="driver_email">Driver Email</label>
                <input type="email" id="driver_email" name="driver_email" class="form-control" value="{{ old('driver_email') }}">
                @error('driver_email') <div class="text-danger">{{ $message }}</div> @enderror
            </div>



            <div class="form-group">
                <label for="notes">Notes</label>
                <textarea id="notes" name="notes" class="form-control" rows="3">{{ old('notes') }}</textarea>
                @error('notes') <div class="text-danger">{{ $message }}</div> @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Create Service
                </button>
            </div>
        </form>
    </div>
</div>


@endsection