@extends('layouts.app')

@section('title', 'New Service - Step 1')
@section('page-title', 'New Service')

@section('content')
<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-plus" style="color:var(--accent);margin-right:8px"></i>Step 1: Customer Selection</h3>
    </div>
    <div class="card-body">
        <p>Is this a new customer or a returning customer?</p>

        <div class="button-group">
            <a href="{{ route('services.createNew') }}" class="btn btn-primary">
                <i class="fas fa-user-plus"></i> New Customer
            </a>
            <button type="button" class="btn btn-secondary" onclick="toggleReturningForm()">
                <i class="fas fa-user-check"></i> Returning Customer
            </button>
        </div>

        <form id="returning-form" method="GET" action="{{ route('services.returning') }}" style="display:none; margin-top:20px;">
            <div class="form-group">
                <label for="plate">Vehicle Plate Number</label>
                <input type="text" id="plate" name="plate" class="form-control" placeholder="Enter plate number (e.g., ABC-123)" required style="text-transform:uppercase;">
            </div>
            <button type="submit" class="btn btn-success">
                <i class="fas fa-search"></i> Lookup Vehicle
            </button>
        </form>
    </div>
</div>

<script>
function toggleReturningForm() {
    const form = document.getElementById('returning-form');
    form.style.display = form.style.display === 'none' ? 'block' : 'none';
}
</script>
@endsection