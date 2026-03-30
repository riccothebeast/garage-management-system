@extends('layouts.app')
@section('title', 'New Service - New Customer')
@section('page-title', 'New Service')

@section('topbar-actions')
    <a href="{{ route('services.create') }}" class="topbar-btn btn-secondary"><i class="fas fa-arrow-left"></i> Back</a>
@endsection

@section('content')
<form method="POST" action="{{ route('services.store') }}">
    @csrf
    <input type="hidden" name="is_new_customer" value="1">

    {{-- CUSTOMER INFORMATION --}}
    <div class="card" style="margin-bottom:20px;">
        <div class="card-header">
            <h3><i class="fas fa-user-plus" style="color:var(--accent);margin-right:8px;"></i>Step 1: Customer Information</h3>
        </div>
        <div class="card-body">
            <div class="form-grid">
                <div class="form-group">
                    <label>Full Name *</label>
                    {{-- FIXED: was name="name", must be name="customer_name" --}}
                    <input type="text" name="customer_name" value="{{ old('customer_name') }}" required placeholder="John Doe">
                    @error('customer_name') <span style="color:var(--danger);font-size:12px;">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label>Phone Number *</label>
                    {{-- FIXED: was name="phone", must be name="customer_phone" --}}
                    <input type="tel" name="customer_phone" value="{{ old('customer_phone') }}" required placeholder="+254 7XX XXX XXX">
                    @error('customer_phone') <span style="color:var(--danger);font-size:12px;">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label>Email</label>
                    {{-- FIXED: was name="email", must be name="customer_email" --}}
                    <input type="email" name="customer_email" value="{{ old('customer_email') }}" placeholder="john@example.com">
                    @error('customer_email') <span style="color:var(--danger);font-size:12px;">{{ $message }}</span> @enderror
                </div>
            </div>
        </div>
    </div>

    {{-- VEHICLE INFORMATION --}}
    <div class="card" style="margin-bottom:20px;">
        <div class="card-header">
            <h3><i class="fas fa-car" style="color:var(--accent);margin-right:8px;"></i>Step 2: Vehicle Information</h3>
        </div>
        <div class="card-body">
            <div class="form-grid">
                <div class="form-group">
                    <label>Plate Number *</label>
                    <input type="text" name="plate_number" value="{{ old('plate_number') }}" required placeholder="e.g. KCA 123A" style="text-transform:uppercase;">
                    @error('plate_number') <span style="color:var(--danger);font-size:12px;">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label>Category *</label>
                    <select name="category" required>
                        <option value="">Select Category</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat }}" {{ old('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                    </select>
                    @error('category') <span style="color:var(--danger);font-size:12px;">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label>Make *</label>
                    <select name="make" required>
                        <option value="">Select Make</option>
                        @php
                            $carMakes = [
                                'Toyota', 'Nissan', 'Honda', 'Mitsubishi', 'Mazda', 'Subaru', 'Suzuki',
                                'Mercedes-Benz', 'BMW', 'Audi', 'Volkswagen', 'Volvo', 'Peugeot', 'Renault',
                                'Ford', 'Chevrolet', 'Jeep', 'Dodge', 'Chrysler', 'GMC', 'Cadillac',
                                'Hyundai', 'Kia', 'SsangYong', 'Daewoo', 'Isuzu', 'Hino', 'Fuso',
                                'Land Rover', 'Jaguar', 'Porsche', 'Ferrari', 'Lamborghini', 'Maserati',
                                'Lexus', 'Infiniti', 'Acura', 'Tesla', 'BYD', 'JAC', 'Chery', 'Geely',
                                'Great Wall', 'Foton', 'Dongfeng', 'FAW', 'BAIC', 'Changan', 'Zotye'
                            ];
                            sort($carMakes);
                        @endphp
                        @foreach($carMakes as $make)
                            <option value="{{ $make }}" {{ old('make') == $make ? 'selected' : '' }}>{{ $make }}</option>
                        @endforeach
                    </select>
                    @error('make') <span style="color:var(--danger);font-size:12px;">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label>Model *</label>
                    <input type="text" name="model" value="{{ old('model') }}" required placeholder="e.g. Hilux">
                    @error('model') <span style="color:var(--danger);font-size:12px;">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label>Color</label>
                    <input type="text" name="color" value="{{ old('color') }}" placeholder="e.g. White">
                </div>
                <div class="form-group">
                    <label>Year of Manufacture</label>
                    <input type="number" name="year_of_manufacture" value="{{ old('year_of_manufacture') }}" placeholder="{{ date('Y') }}" min="1970" max="{{ date('Y') }}">
                </div>
                <div class="form-group">
                    <label>Chassis Number</label>
                    <input type="text" name="chassis_number" value="{{ old('chassis_number') }}" placeholder="VIN / Chassis No.">
                    @error('chassis_number') <span style="color:var(--danger);font-size:12px;">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label>Current Mileage (km) *</label>
                    <input type="number" name="mileage_at_service" value="{{ old('mileage_at_service', 0) }}" required min="0">
                    @error('mileage_at_service') <span style="color:var(--danger);font-size:12px;">{{ $message }}</span> @enderror
                </div>
            </div>
        </div>
    </div>

    {{-- SERVICE DETAILS (was completely missing) --}}
    <div class="card" style="margin-bottom:20px;">
        <div class="card-header">
            <h3><i class="fas fa-wrench" style="color:var(--accent);margin-right:8px;"></i>Step 3: Service Details</h3>
        </div>
        <div class="card-body">
            <div class="form-grid">
                <div class="form-group">
                    <label>Service Type *</label>
                    <select id="service_type_id" name="service_type_id" required>
                        <option value="">Select Service Type</option>
                        @foreach($serviceTypes as $type)
                            <option value="{{ $type->id }}" {{ old('service_type_id') == $type->id ? 'selected' : '' }}>
                                {{ $type->name }} (KES {{ number_format($type->labour_cost, 2) }})
                            </option>
                        @endforeach
                    </select>
                    @error('service_type_id') <span style="color:var(--danger);font-size:12px;">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label>Driver Name *</label>
                    <input type="text" name="driver_name" value="{{ old('driver_name') }}" required placeholder="Person dropping off the vehicle">
                    @error('driver_name') <span style="color:var(--danger);font-size:12px;">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label>Driver Phone *</label>
                    <input type="tel" name="driver_phone" value="{{ old('driver_phone') }}" required placeholder="+254 7XX XXX XXX">
                    @error('driver_phone') <span style="color:var(--danger);font-size:12px;">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label>Driver Email</label>
                    <input type="email" name="driver_email" value="{{ old('driver_email') }}" placeholder="Optional">
                    @error('driver_email') <span style="color:var(--danger);font-size:12px;">{{ $message }}</span> @enderror
                </div>
                <div class="form-group full">
                    <label>Notes</label>
                    <textarea name="notes" placeholder="Any issues reported, special instructions...">{{ old('notes') }}</textarea>
                </div>
            </div>
        </div>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-orange btn-primary" style="padding:10px 28px;font-size:15px;">
            <i class="fas fa-save"></i> Open Service
        </button>
        <a href="{{ route('services.create') }}" class="btn btn-ghost">Cancel</a>
    </div>
</form>

@endsection