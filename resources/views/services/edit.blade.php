@extends('layouts.app')
@section('title', 'Edit Service')
@section('page-title', 'Edit Service — ' . $service->garage_entry_no)

@section('topbar-actions')
    <a href="{{ route('services.show', $service) }}" class="topbar-btn btn-secondary"><i class="fas fa-arrow-left"></i>
        Back</a>
@endsection

@section('content')
    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-edit" style="color:var(--accent);margin-right:8px;"></i>Update Service</h3>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('services.update', $service) }}">
                @csrf @method('PATCH')
                <div class="form-grid">
                    <div class="form-group">
                        <label>Driver Name *</label>
                        <input type="text" name="driver_name" value="{{ old('driver_name', $service->driver_name) }}"
                            required>
                    </div>
                    <div class="form-group">
                        <label>Driver Phone *</label>
                        <input type="text" name="driver_phone" value="{{ old('driver_phone', $service->driver_phone) }}"
                            required>
                    </div>
                    <div class="form-group">
                        <label>Driver Email</label>
                        <input type="email" name="driver_email" value="{{ old('driver_email', $service->driver_email) }}">
                    </div>
                    <div class="form-group">
                        <label>Labour Cost (KES)</label>
                        <input type="number" name="labour_cost" value="{{ old('labour_cost', $service->labour_cost) }}"
                            step="0.01" min="0">
                    </div>
                    <div class="form-group">
                        <label>Status *</label>
                        <select name="status" required>
                            @foreach(['Open', 'In Progress', 'Completed', 'Closed'] as $s)
                                <option value="{{ $s }}" {{ old('status', $service->status) == $s ? 'selected' : '' }}>{{ $s }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group full">
                        <label>Notes</label>
                        <textarea name="notes">{{ old('notes', $service->notes) }}</textarea>
                    </div>
                </div>
                <div class="form-actions" style="margin-top:20px;">
                    <button type="submit" class="btn btn-orange"><i class="fas fa-save"></i> Update Service</button>
                    <a href="{{ route('services.show', $service) }}" class="btn btn-ghost">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection