@extends('layouts.app')
@section('title', 'Add Customer')
@section('page-title', 'Add Customer')

@section('topbar-actions')
    <a href="{{ route('customers.index') }}" class="topbar-btn btn-secondary"><i class="fas fa-arrow-left"></i> Back</a>
@endsection

@section('content')
    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-user-plus" style="color:var(--accent);margin-right:8px;"></i>Customer Details</h3>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('customers.store') }}">
                @csrf
                <div class="form-grid">
                    <div class="form-group">
                        <label>Full Name *</label>
                        <input type="text" name="name" value="{{ old('name') }}" required placeholder="John Doe">
                    </div>
                    <div class="form-group">
                        <label>Phone Number *</label>
                        <input type="text" name="phone" value="{{ old('phone') }}" required placeholder="+254 7XX XXX XXX">
                    </div>
                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email" name="email" value="{{ old('email') }}" placeholder="john@example.com">
                    </div>
                    <div class="form-group">
                        <label>ID Number</label>
                        <input type="text" name="id_number" value="{{ old('id_number') }}"
                            placeholder="National ID / Passport">
                    </div>
                    <div class="form-group full">
                        <label>Address</label>
                        <textarea name="address" placeholder="Physical address">{{ old('address') }}</textarea>
                    </div>
                </div>
                <div class="form-actions" style="margin-top:20px;">
                    <button type="submit" class="btn btn-orange"><i class="fas fa-save"></i> Save Customer</button>
                    <a href="{{ route('customers.index') }}" class="btn btn-ghost">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection