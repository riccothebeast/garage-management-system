@extends('layouts.app')
@section('title', 'Service ' . $service->garage_entry_no)
@section('page-title', 'Service Details')

@section('topbar-actions')
    <a href="{{ route('services.checklist', $service) }}" class="topbar-btn btn-secondary">
        <i class="fas fa-clipboard-list"></i> Checklist
    </a>
    <a href="{{ route('services.edit', $service) }}" class="topbar-btn btn-secondary">
        <i class="fas fa-edit"></i> Edit
    </a>
    @if(in_array($service->status, ['Open', 'In Progress', 'Completed']))
        <form method="POST" action="{{ route('services.close', $service) }}" style="display:inline;">
            @csrf
            <button type="submit" class="topbar-btn btn-secondary" onclick="return confirm('Close this service?')">
                <i class="fas fa-lock"></i> Close
            </button>
        </form>
    @endif
    <a href="{{ route('services.print-report', $service) }}" class="topbar-btn btn-secondary" target="_blank">
        <i class="fas fa-print"></i> Print Receipt
    </a>
    <a href="{{ route('services.index') }}" class="topbar-btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Back
    </a>
@endsection

@section('content')
    {{-- SERVICE HEADER --}}
    <div class="card" style="margin-bottom:20px;">
        <div class="card-body">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:16px;">
                <div>
                    <div style="font-family:'Rajdhani',sans-serif;font-size:28px;font-weight:700;color:var(--accent);">
                        {{ $service->garage_entry_no }}
                    </div>
                    <div style="color:var(--muted);font-size:13px;margin-top:2px;">
                        Created {{ $service->created_at->format('d M Y, H:i') }}
                        @if($service->createdBy) by {{ $service->createdBy->name }} @endif
                    </div>
                </div>
                <div style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;">
                    @php $s = $service->status; @endphp
                    <span
                        class="badge {{ $s === 'Open' ? 'badge-open' : ($s === 'In Progress' ? 'badge-progress' : ($s === 'Completed' ? 'badge-completed' : 'badge-closed')) }}"
                        style="font-size:13px;padding:6px 16px;">
                        {{ $s }}
                    </span>
                    <span class="badge {{ $service->service_type === 'Full' ? 'badge-full' : 'badge-regular' }}"
                        style="font-size:13px;padding:6px 16px;">
                        {{ $service->service_type }} Service
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:20px;">
        {{-- VEHICLE INFO --}}
        <div class="card">
            <div class="card-header">
                <h3><i class="fas fa-car" style="color:var(--accent);margin-right:8px;"></i>Vehicle</h3>
            </div>
            <div class="card-body">
                <table style="width:100%;border-collapse:collapse;">
                    <tr>
                        <td style="color:var(--muted);padding:6px 0;width:130px;">Plate</td>
                        <td style="font-weight:600;">{{ $service->vehicle->plate_number }}</td>
                    </tr>
                    <tr>
                        <td style="color:var(--muted);padding:6px 0;">Make / Model</td>
                        <td>{{ $service->vehicle->make }} {{ $service->vehicle->model }}</td>
                    </tr>
                    <tr>
                        <td style="color:var(--muted);padding:6px 0;">Category</td>
                        <td>{{ $service->vehicle->category }}</td>
                    </tr>
                    @if($service->vehicle->chassis_number)
                        <tr>
                            <td style="color:var(--muted);padding:6px 0;">Chassis</td>
                            <td>{{ $service->vehicle->chassis_number }}</td>
                        </tr>
                    @endif
                    <tr>
                        <td style="color:var(--muted);padding:6px 0;">Mileage</td>
                        <td>{{ number_format($service->mileage_at_service) }} km</td>
                    </tr>
                    <tr>
                        <td style="color:var(--muted);padding:6px 0;">Next Service</td>
                        <td>
                            {{ $service->next_service_mileage ? number_format($service->next_service_mileage) . ' km' : '—' }}
                            @if($service->next_service_date) / {{ $service->next_service_date->format('d M Y') }} @endif
                        </td>
                    </tr>
                </table>
                <div style="margin-top:12px;">
                    <a href="{{ route('vehicles.show', $service->vehicle) }}" class="btn btn-ghost btn-sm"><i
                            class="fas fa-eye"></i> View Vehicle</a>
                </div>
            </div>
        </div>

        {{-- CUSTOMER INFO --}}
        <div class="card">
            <div class="card-header">
                <h3><i class="fas fa-user" style="color:var(--accent);margin-right:8px;"></i>Customer / Driver</h3>
            </div>
            <div class="card-body">
                <table style="width:100%;border-collapse:collapse;">
                    <tr>
                        <td style="color:var(--muted);padding:6px 0;width:130px;">Owner</td>
                        <td style="font-weight:600;">{{ $service->customer->name }}</td>
                    </tr>
                    <tr>
                        <td style="color:var(--muted);padding:6px 0;">Owner Phone</td>
                        <td>{{ $service->customer->phone }}</td>
                    </tr>
                    <tr>
                        <td style="color:var(--muted);padding:6px 0;">Driver</td>
                        <td>{{ $service->driver_name }}</td>
                    </tr>
                    <tr>
                        <td style="color:var(--muted);padding:6px 0;">Driver Phone</td>
                        <td>{{ $service->driver_phone }}</td>
                    </tr>
                    @if($service->driver_email)
                        <tr>
                            <td style="color:var(--muted);padding:6px 0;">Driver Email</td>
                            <td>{{ $service->driver_email }}</td>
                        </tr>
                    @endif
                </table>
                <div style="margin-top:12px;">
                    <a href="{{ route('customers.show', $service->customer) }}" class="btn btn-ghost btn-sm"><i
                            class="fas fa-eye"></i> View Customer</a>
                </div>
            </div>
        </div>
    </div>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:20px;">
        {{-- COSTS --}}
        <div class="card">
            <div class="card-header">
                <h3><i class="fas fa-dollar-sign" style="color:var(--accent);margin-right:8px;"></i>Costs & Payments</h3>
            </div>
            <div class="card-body">
                <table style="width:100%;border-collapse:collapse;">
                    <tr>
                        <td style="color:var(--muted);padding:6px 0;width:130px;">Labour</td>
                        <td>KES {{ number_format($service->labour_cost, 2) }}</td>
                    </tr>
                    <tr>
                        <td style="color:var(--muted);padding:6px 0;">Parts</td>
                        <td>KES {{ number_format($service->parts_cost, 2) }}</td>
                    </tr>
                    <tr>
                        <td style="color:var(--muted);padding:6px 0;font-weight:600;">Total</td>
                        <td style="font-weight:600;color:var(--accent);">KES {{ number_format($service->total_cost, 2) }}
                        </td>
                    </tr>
                    <tr>
                        <td style="color:var(--muted);padding:6px 0;">Paid</td>
                        <td style="color:var(--success);">KES {{ number_format($service->total_paid, 2) }}</td>
                    </tr>
                    <tr>
                        <td style="color:var(--muted);padding:6px 0;">Balance</td>
                        <td style="color:{{ $service->balance > 0 ? 'var(--danger)' : 'var(--success)' }};">KES
                            {{ number_format($service->balance, 2) }}</td>
                    </tr>
                </table>
                <div style="margin-top:12px;">
                    <span
                        class="badge badge-{{ strtolower($service->payment_status) }}">{{ $service->payment_status }}</span>
                    @if($service->balance > 0)
                        <a href="{{ route('payments.indexForService', $service) }}" class="btn btn-primary btn-sm" style="margin-left:10px;">
                            <i class="fas fa-credit-card"></i> Record Payment
                        </a>
                    @else
                        <a href="{{ route('services.print-report', $service) }}" class="btn btn-success btn-sm" style="margin-left:10px;" target="_blank">
                            <i class="fas fa-print"></i> Print Receipt
                        </a>
                    @endif
                </div>
            </div>
        </div>

        {{-- NOTES --}}
        <div class="card">
            <div class="card-header">
                <h3><i class="fas fa-sticky-note" style="color:var(--accent);margin-right:8px;"></i>Notes</h3>
            </div>
            <div class="card-body">
                @if($service->notes)
                    <p style="color:var(--text);line-height:1.6;">{{ $service->notes }}</p>
                @else
                    <p style="color:var(--muted);font-style:italic;">No notes recorded.</p>
                @endif
            </div>
        </div>
    </div>

    {{-- PARTS --}}
    @if($service->parts->count())
        <div class="card" style="margin-bottom:20px;">
            <div class="card-header">
                <h3><i class="fas fa-cogs" style="color:var(--accent);margin-right:8px;"></i>Parts Replaced</h3>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Part Name</th>
                            <th>Quantity</th>
                            <th>Unit Price</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($service->parts as $part)
                            <tr>
                                <td>{{ $part->name }}</td>
                                <td>{{ $part->quantity }}</td>
                                <td>KES {{ number_format($part->unit_price, 2) }}</td>
                                <td>KES {{ number_format($part->total_price, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    {{-- REPAIRS --}}
    @if($service->repairs->count())
        <div class="card" style="margin-bottom:20px;">
            <div class="card-header">
                <h3><i class="fas fa-tools" style="color:var(--accent);margin-right:8px;"></i>Repairs / Diagnostics</h3>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Description</th>
                            <th>Cost</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($service->repairs as $repair)
                            <tr>
                                <td>{{ $repair->description }}</td>
                                <td>KES {{ number_format($repair->repair_cost, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    {{-- PAYMENTS --}}
    @if($service->payments->count())
        <div class="card" style="margin-bottom:20px;">
            <div class="card-header">
                <h3><i class="fas fa-money-bill" style="color:var(--accent);margin-right:8px;"></i>Payment History</h3>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Amount</th>
                            <th>Method</th>
                            <th>Notes</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($service->payments as $payment)
                            <tr>
                                <td>{{ $payment->created_at->format('d M Y') }}</td>
                                <td>KES {{ number_format($payment->amount_paid, 2) }}</td>
                                <td>{{ $payment->payment_method ?? '—' }}</td>
                                <td style="color:var(--muted);">{{ $payment->notes ?? '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection