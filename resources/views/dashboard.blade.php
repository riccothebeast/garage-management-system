@extends('layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('topbar-actions')
    <a href="{{ route('services.create') }}" class="topbar-btn btn-primary">
        <i class="fas fa-plus"></i> New Service
    </a>
@endsection

@section('content')
<!-- STAT CARDS -->
<div class="stats-grid">
    <div class="stat-card orange">
        <div class="stat-icon"><i class="fas fa-wrench"></i></div>
        <div class="stat-value">{{ $stats['open_services'] }}</div>
        <div class="stat-label">Open Services</div>
    </div>
    <div class="stat-card green">
        <div class="stat-icon"><i class="fas fa-calendar-check"></i></div>
        <div class="stat-value">{{ $stats['today_services'] }}</div>
        <div class="stat-label">Today's Services</div>
    </div>
    <div class="stat-card red">
        <div class="stat-icon"><i class="fas fa-money-bill-wave"></i></div>
        <div class="stat-value">{{ $stats['unpaid_services'] }}</div>
        <div class="stat-label">Unpaid Services</div>
    </div>
    <div class="stat-card blue">
        <div class="stat-icon"><i class="fas fa-users"></i></div>
        <div class="stat-value">{{ $stats['total_customers'] }}</div>
        <div class="stat-label">Total Customers</div>
    </div>
</div>

<!-- RECENT SERVICES -->
<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-clock" style="color:var(--accent);margin-right:8px"></i>Recent Services</h3>
        <a href="{{ route('services.index') }}" class="btn btn-ghost btn-sm">View All</a>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Entry No.</th>
                    <th>Vehicle</th>
                    <th>Customer</th>
                    <th>Type</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse(\App\Models\Service::with(['vehicle','customer'])->latest()->limit(8)->get() as $service)
                <tr>
                    <td><span style="color:var(--accent);font-weight:600;font-family:'Rajdhani',sans-serif;">{{ $service->garage_entry_no }}</span></td>
                    <td>{{ $service->vehicle->plate_number }} <span style="color:var(--muted)">{{ $service->vehicle->make }}</span></td>
                    <td>{{ $service->customer->name }}</td>
                    <td><span class="badge {{ $service->service_type === 'Full' ? 'badge-full' : 'badge-regular' }}">{{ $service->service_type }}</span></td>
                    <td>
                        @php $s = $service->status; @endphp
                        <span class="badge {{ $s==='Open'?'badge-open':($s==='In Progress'?'badge-progress':($s==='Completed'?'badge-completed':'badge-closed')) }}">{{ $s }}</span>
                    </td>
                    <td style="color:var(--muted)">{{ $service->created_at->format('d M Y') }}</td>
                    <td><a href="{{ route('services.show', $service) }}" class="btn btn-ghost btn-sm"><i class="fas fa-eye"></i></a></td>
                </tr>
                @empty
                <tr><td colspan="7"><div class="empty-state"><i class="fas fa-wrench"></i><p>No services yet</p></div></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection