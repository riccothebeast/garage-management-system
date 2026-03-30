@extends('layouts.app')
@section('title', 'Edit Vehicle')
@section('page-title', 'Edit Vehicle — ' . $vehicle->plate_number)

@section('topbar-actions')
    <a href="{{ route('vehicles.show', $vehicle) }}" class="topbar-btn btn-secondary"><i class="fas fa-arrow-left"></i>
        Back</a>
@endsection

@section('content')
    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-edit" style="color:var(--accent);margin-right:8px;"></i>Update Vehicle</h3>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('vehicles.update', $vehicle) }}">
                @csrf
                @method('PATCH')
                <div class="form-grid">
                    <div class="form-group">
                        <label>Owner (Customer) *</label>
                        <select name="customer_id" required>
                            @foreach($customers as $c)
                                <option value="{{ $c->id }}" {{ old('customer_id', $vehicle->customer_id) == $c->id ? 'selected' : '' }}>
                                    {{ $c->name }} — {{ $c->phone }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Category *</label>
                        <select name="category" required>
                            @foreach($categories as $cat)
                                <option value="{{ $cat }}" {{ old('category', $vehicle->category) == $cat ? 'selected' : '' }}>
                                    {{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Plate Number *</label>
                        <input type="text" name="plate_number" value="{{ old('plate_number', $vehicle->plate_number) }}"
                            required style="text-transform:uppercase;">
                    </div>
                    <div class="form-group">
                        <label>Make *</label>
                        <input type="text" name="make" value="{{ old('make', $vehicle->make) }}" required>
                    </div>
                    <div class="form-group">
                        <label>Model *</label>
                        <input type="text" name="model" value="{{ old('model', $vehicle->model) }}" required>
                    </div>
                    <div class="form-group">
                        <label>Color</label>
                        <input type="text" name="color" value="{{ old('color', $vehicle->color) }}">
                    </div>
                    <div class="form-group">
                        <label>Year of Manufacture</label>
                        <input type="number" name="year_of_manufacture"
                            value="{{ old('year_of_manufacture', $vehicle->year_of_manufacture) }}" min="1970"
                            max="{{ date('Y') }}">
                    </div>
                    <div class="form-group">
                        <label>Chassis Number</label>
                        <input type="text" name="chassis_number"
                            value="{{ old('chassis_number', $vehicle->chassis_number) }}">
                    </div>
                    <div class="form-group">
                        <label>Current Mileage (km) *</label>
                        <input type="number" name="current_mileage"
                            value="{{ old('current_mileage', $vehicle->current_mileage) }}" required min="0">
                    </div>
                </div>
                <div class="form-actions" style="margin-top:20px;">
                    <button type="submit" class="btn btn-orange"><i class="fas fa-save"></i> Update Vehicle</button>
                    <a href="{{ route('vehicles.show', $vehicle) }}" class="btn btn-ghost">Cancel</a>
                </div>
            </form>
            <form method="POST" action="{{ route('vehicles.destroy', $vehicle) }}" style="margin-top:20px;"
                onsubmit="return confirm('Delete this vehicle? This cannot be undone.')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger"><i class="fas fa-trash"></i> Delete Vehicle</button>
            </form>
        </div>
    </div>
@endsection