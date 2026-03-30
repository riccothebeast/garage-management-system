@extends('layouts.app')
@section('title', 'Edit Customer')
@section('page-title', 'Edit Customer — ' . $customer->name)

@section('topbar-actions')
    <a href="{{ route('customers.show', $customer) }}" class="topbar-btn btn-secondary"><i class="fas fa-arrow-left"></i>
        Back</a>
@endsection

@section('content')
    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-edit" style="color:var(--accent);margin-right:8px;"></i>Update Customer</h3>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('customers.update', $customer) }}">
                @csrf @method('PATCH')
                <div class="form-grid">
                    <div class="form-group">
                        <label>Full Name *</label>
                        <input type="text" name="name" value="{{ old('name', $customer->name) }}" required>
                    </div>
                    <div class="form-group">
                        <label>Phone Number *</label>
                        <input type="text" name="phone" value="{{ old('phone', $customer->phone) }}" required>
                    </div>
                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email" name="email" value="{{ old('email', $customer->email) }}">
                    </div>
                    <div class="form-group">
                        <label>ID Number</label>
                        <input type="text" name="id_number" value="{{ old('id_number', $customer->id_number) }}">
                    </div>
                    <div class="form-group full">
                        <label>Address</label>
                        <textarea name="address">{{ old('address', $customer->address) }}</textarea>
                    </div>
                </div>
                <div class="form-actions" style="margin-top:20px;">
                    <button type="submit" class="btn btn-orange"><i class="fas fa-save"></i> Update Customer</button>
                    <a href="{{ route('customers.show', $customer) }}" class="btn btn-ghost">Cancel</a>
                </div>
            </form>
            <form method="POST" action="{{ route('customers.destroy', $customer) }}" style="margin-top:20px;"
                onsubmit="return confirm('Delete this customer? All linked data will be affected.')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger"><i class="fas fa-trash"></i> Delete Customer</button>
            </form>
        </div>
    </div>
@endsection