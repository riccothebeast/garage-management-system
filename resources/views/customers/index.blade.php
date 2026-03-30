@extends('layouts.app')
@section('title', 'Customers')
@section('page-title', 'Customers')

@section('topbar-actions')
    <a href="{{ route('customers.create') }}" class="topbar-btn btn-primary">
        <i class="fas fa-plus"></i> Add Customer
    </a>
@endsection

@section('content')
    {{-- SEARCH --}}
    <div class="card" style="margin-bottom:20px;">
        <div class="card-body">
            <form method="GET" action="{{ route('customers.index') }}" style="display:flex;gap:12px;align-items:flex-end;">
                <div class="search-bar" style="flex:1;">
                    <i class="fas fa-search"></i>
                    <input type="text" name="search" placeholder="Search by name, phone, or email..."
                        value="{{ request('search') }}">
                </div>
                <button type="submit" class="btn btn-orange"><i class="fas fa-search"></i> Search</button>
                <a href="{{ route('customers.index') }}" class="btn btn-ghost">Clear</a>
            </form>
        </div>
    </div>

    {{-- TABLE --}}
    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-users" style="color:var(--accent);margin-right:8px;"></i>Customers</h3>
            <span style="color:var(--muted);font-size:13px;">{{ $customers->total() }} customers</span>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th>Vehicles</th>
                        <th>Joined</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customers as $customer)
                        <tr>
                            <td style="font-weight:600;">{{ $customer->name }}</td>
                            <td>{{ $customer->phone }}</td>
                            <td style="color:var(--muted);">{{ $customer->email ?? '—' }}</td>
                            <td><span class="badge badge-regular">{{ $customer->vehicles_count }} vehicle(s)</span></td>
                            <td style="color:var(--muted);">{{ $customer->created_at->format('d M Y') }}</td>
                            <td>
                                <a href="{{ route('customers.show', $customer) }}" class="btn btn-ghost btn-sm"><i
                                        class="fas fa-eye"></i></a>
                                <a href="{{ route('customers.edit', $customer) }}" class="btn btn-ghost btn-sm"><i
                                        class="fas fa-edit"></i></a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="empty-state"><i class="fas fa-users"></i>
                                    <p>No customers found</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($customers->hasPages())
            <div class="pagination-wrap">{{ $customers->withQueryString()->links() }}</div>
        @endif
    </div>
@endsection