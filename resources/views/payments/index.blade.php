@extends('layouts.app')
@section('title', 'Payments')
@section('page-title', 'Payments')

@section('topbar-actions')
@endsection

@section('content')
    {{-- SEARCH --}}
    <div class="card" style="margin-bottom:20px;">
        <div class="card-body">
            <form method="GET" action="{{ route('payments.index') }}" style="display:flex;gap:12px;align-items:flex-end;">
                <div class="search-bar" style="flex:1;">
                    <i class="fas fa-search"></i>
                    <input type="text" name="search" placeholder="Search by service number, customer, or vehicle..."
                        value="{{ request('search') }}">
                </div>
                <button type="submit" class="btn btn-orange"><i class="fas fa-search"></i> Search</button>
                <a href="{{ route('payments.index') }}" class="btn btn-ghost">Clear</a>
            </form>
        </div>
    </div>

    {{-- TABLE --}}
    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-money-bill-wave" style="color:var(--accent);margin-right:8px;"></i>Payments</h3>
            <span style="color:var(--muted);font-size:13px;">{{ $services->total() }} services</span>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Service #</th>
                        <th>Customer</th>
                        <th>Vehicle</th>
                        <th>Total Cost</th>
                        <th>Paid</th>
                        <th>Balance</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($services as $service)
                        <tr>
                            <td style="font-weight:600;">
                                <a href="{{ route('services.show', $service) }}" class="text-decoration-none">
                                    {{ $service->garage_entry_no }}
                                </a>
                            </td>
                            <td>{{ $service->customer->name }}</td>
                            <td>
                                <div style="font-weight:500;">{{ $service->vehicle->make }} {{ $service->vehicle->model }}</div>
                                <div style="color:var(--muted);font-size:12px;">{{ $service->vehicle->plate_number }}</div>
                            </td>
                            <td style="font-weight:600;">KES {{ number_format($service->total_cost, 2) }}</td>
                            <td style="color:var(--success);">KES {{ number_format($service->total_paid, 2) }}</td>
                            <td style="color:var(--danger);font-weight:600;">KES {{ number_format($service->balance, 2) }}</td>
                            <td>
                                <span class="badge badge-{{ strtolower($service->payment_status) }}">
                                    {{ $service->payment_status }}
                                </span>
                            </td>
                            <td style="display:flex;gap:8px;">
                                @if(strtolower($service->payment_status) !== 'paid')
                                    <a href="{{ route('payments.indexForService', $service) }}" class="btn btn-primary btn-sm">
                                        <i class="fas fa-credit-card"></i> Pay
                                    </a>
                                @endif
                                <a href="{{ route('services.print-report', $service) }}" class="btn btn-success btn-sm"
                                    target="_blank">
                                    <i class="fas fa-print"></i> Receipt
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align:center;padding:40px;color:var(--muted);">
                                <i class="fas fa-check-circle"
                                    style="font-size:48px;margin-bottom:16px;color:var(--success);"></i>
                                <div style="font-size:18px;margin-bottom:8px;">All services are paid!</div>
                                <div>No outstanding payments found.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- PAGINATION --}}
    @if($services->hasPages())
        <div style="margin-top:20px;text-align:center;">
            {{ $services->links() }}
        </div>
    @endif
@endsection