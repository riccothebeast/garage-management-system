@extends('layouts.app')
@section('title', 'Add Vehicle')
@section('page-title', 'Register Vehicle')

@section('topbar-actions')
    <a href="{{ route('vehicles.index') }}" class="topbar-btn btn-secondary"><i class="fas fa-arrow-left"></i> Back</a>
@endsection

@section('content')
    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-car" style="color:var(--accent);margin-right:8px;"></i>Vehicle Details</h3>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('vehicles.store') }}">
                @csrf
                <div class="form-grid">
                    <div class="form-group">
                        <label>Owner (Customer) *</label>
                        <select name="customer_id" required>
                            <option value="">Select Customer</option>
                            @foreach($customers as $c)
                                <option value="{{ $c->id }}" {{ (old('customer_id', $preselected?->id) == $c->id) ? 'selected' : '' }}>
                                    {{ $c->name }} — {{ $c->phone }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Category *</label>
                        <select name="category" required>
                            @foreach($categories as $cat)
                                <option value="{{ $cat }}" {{ old('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Plate Number *</label>
                        <input type="text" name="plate_number" value="{{ old('plate_number') }}" required
                            placeholder="e.g. KCA 123A" style="text-transform:uppercase;">
                    </div>
                    <div class="form-group">
                        <label>Make *</label>
                        <input type="text" name="make" value="{{ old('make') }}" required placeholder="e.g. Toyota">
                    </div>
                    <div class="form-group">
                        <label>Model *</label>
                        <input type="text" name="model" value="{{ old('model') }}" required placeholder="e.g. Hilux">
                    </div>
                    <div class="form-group">
                        <label>Color</label>
                        <input type="text" name="color" value="{{ old('color') }}" placeholder="e.g. White">
                    </div>
                    <div class="form-group">
                        <label>Year of Manufacture</label>
                        <input type="number" name="year_of_manufacture" value="{{ old('year_of_manufacture') }}"
                            placeholder="e.g. 2019" min="1970" max="{{ date('Y') }}">
                    </div>
                    <div class="form-group">
                        <label>Chassis Number</label>
                        <input type="text" name="chassis_number" value="{{ old('chassis_number') }}"
                            placeholder="VIN/Chassis">
                    </div>
                    <div class="form-group">
                        <label>Current Mileage (km) *</label>
                        <input type="number" name="current_mileage" value="{{ old('current_mileage', 0) }}" required
                            min="0">
                    </div>
                </div>
                <div class="form-actions" style="margin-top:20px;">
                    <button type="submit" class="btn btn-orange"><i class="fas fa-save"></i> Register Vehicle</button>
                    <a href="{{ route('vehicles.index') }}" class="btn btn-ghost">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection