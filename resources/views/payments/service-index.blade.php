@extends('layouts.app')
@section('title', 'Payments - ' . $service->garage_entry_no)
@section('page-title', 'Service Payments')

@section('topbar-actions')
    <a href="{{ route('services.show', $service) }}" class="topbar-btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Back to Service
    </a>
@endsection

@section('content')
    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-money-bill" style="color:var(--accent);margin-right:8px;"></i>Service Payment</h3>
            <div style="margin-top:8px;color:var(--muted);font-size:14px;">
                {{ $service->garage_entry_no }} - {{ $service->vehicle->plate_number }}
            </div>
        </div>
        <div class="card-body">
            {{-- SERVICE SUMMARY --}}
            <div class="service-summary"
                style="background:var(--surface2);padding:20px;border-radius:12px;margin-bottom:20px;color:var(--text);border:1px solid var(--border);">
                <h4 style="margin:0 0 15px 0;color:var(--accent);">Service Summary</h4>
                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:15px;">
                    <div>
                        <strong>Customer:</strong> {{ $service->customer->name }}
                    </div>
                    <div>
                        <strong>Vehicle:</strong> {{ $service->vehicle->make }} {{ $service->vehicle->model }}
                    </div>
                    <div>
                        <strong>Plate:</strong> {{ $service->vehicle->plate_number }}
                    </div>
                    <div>
                        <strong>Service Type:</strong> {{ $service->serviceType->name ?? 'N/A' }}
                    </div>
                </div>
            </div>

            {{-- COST BREAKDOWN --}}
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:20px;">
                <div class="card">
                    <div class="card-header">
                        <h4><i class="fas fa-calculator" style="color:var(--accent);margin-right:8px;"></i>Cost Breakdown
                        </h4>
                    </div>
                    <div class="card-body">
                        <table style="width:100%;border-collapse:collapse;">
                            <tr style="border-top:2px solid var(--border);">
                                <td style="font-weight:600;padding:12px 0 8px 0;font-size:16px;">GRAND TOTAL</td>
                                <td style="text-align:right;font-weight:600;font-size:18px;color:var(--accent);">
                                    KES {{ number_format($service->total_cost, 2) }}
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h4><i class="fas fa-credit-card" style="color:var(--accent);margin-right:8px;"></i>Payment Status
                        </h4>
                    </div>
                    <div class="card-body">
                        <table style="width:100%;border-collapse:collapse;">
                            <tr>
                                <td style="color:var(--muted);padding:8px 0;">Total Paid</td>
                                <td style="text-align:right;color:var(--success);">
                                    KES {{ number_format($totalPaid, 2) }}
                                </td>
                            </tr>
                            <tr>
                                <td style="color:var(--muted);padding:8px 0;">Outstanding Balance</td>
                                <td style="text-align:right;color:{{ $balance > 0 ? 'var(--danger)' : 'var(--success)' }};">
                                    KES {{ number_format($balance, 2) }}
                                </td>
                            </tr>
                            <tr>
                                <td style="color:var(--muted);padding:8px 0;">Payment Status</td>
                                <td style="text-align:right;">
                                    <span class="badge badge-{{ strtolower($service->payment_status) }}">
                                        {{ $service->payment_status }}
                                    </span>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>

            {{-- PAYMENT FORM --}}
            @if(strtolower($service->payment_status) !== 'paid')
                <div class="card">
                    <div class="card-header">
                        <h4><i class="fas fa-plus" style="color:var(--accent);margin-right:8px;"></i>Record Payment</h4>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('services.payments.store', $service) }}">
                            @csrf
                            <div class="form-row">
                                <div class="form-group col-md-6" id="amount-group">
                                    <label for="amount_paid">Amount Paid *</label>
                                    <input type="number" id="amount_paid" name="amount_paid" class="form-control" min="0.01"
                                        {{ $balance > 0 ? 'max='.$balance : '' }} step="0.01" value="{{ old('amount_paid', $balance > 0 ? $balance : '') }}" required>
                                    @error('amount_paid') <div class="text-danger">{{ $message }}</div> @enderror
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="payment_method">Payment Method *</label>
                                    <select id="payment_method" name="payment_method" class="form-control" required
                                        onchange="toggleMpesaUI()">
                                        <option value="">Select Method</option>
                                        <option value="Cash" {{ old('payment_method') == 'Cash' ? 'selected' : '' }}>Cash</option>
                                        <option value="M-Pesa" {{ old('payment_method') == 'M-Pesa' ? 'selected' : '' }}>M-Pesa
                                            (STK Push)</option>
                                    </select>
                                    @error('payment_method') <div class="text-danger">{{ $message }}</div> @enderror
                                    <small style="display:block;margin-top:4px;color:#888;">If you choose M-Pesa an STK push
                                        will be sent to the provided phone number.</small>
                                </div>
                            </div>

                            {{-- M-Pesa Fields --}}
                            <div id="mpesa-fields" style="display:{{ old('payment_method') == 'M-Pesa' ? 'block' : 'none' }};">
                                <div class="form-row">
                                    <div class="form-group col-md-6" id="mpesa-code-group" style="display:none;">
                                        <label for="mpesa_transaction_code">M-Pesa Transaction Code (Optional)</label>
                                        <input type="text" id="mpesa_transaction_code" name="mpesa_transaction_code"
                                            class="form-control" value="{{ old('mpesa_transaction_code') }}"
                                            placeholder="e.g., ABC123DEF4" style="text-transform:uppercase;">
                                        @error('mpesa_transaction_code') <div class="text-danger">{{ $message }}</div> @enderror
                                    </div>
                                    <div class="form-group col-md-12">
                                        <label for="mpesa_phone">M-Pesa Phone Number *</label>
                                        <input type="tel" id="mpesa_phone" name="mpesa_phone" class="form-control"
                                            value="{{ old('mpesa_phone', $service->customer->phone ?? '') }}"
                                            placeholder="+254 7XX XXX XXX">
                                        @error('mpesa_phone') <div class="text-danger">{{ $message }}</div> @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="form-group" id="notes-group">
                                <label for="notes">Notes</label>
                                <textarea id="notes" name="notes" class="form-control" rows="3"
                                    placeholder="Payment notes or reference">{{ old('notes') }}</textarea>
                                @error('notes') <div class="text-danger">{{ $message }}</div> @enderror
                            </div>

                            <div class="form-actions">
                                <button type="submit" class="btn btn-primary" id="submit-btn" name="submit_payment">
                                    <i class="fas fa-save" id="submit-icon"></i> <span id="submit-text">Record Payment</span>
                                </button>
                                <a href="{{ route('services.show', $service) }}" class="btn btn-ghost">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>

                <script>
                    function toggleMpesaUI() {
                        const select = document.getElementById('payment_method');
                        if (!select) return;
                        const method = select.value;
                        const mpesaFields = document.getElementById('mpesa-fields');
                        const amountGroup = document.getElementById('amount-group');
                        const notesGroup = document.getElementById('notes-group');
                        const submitBtn = document.getElementById('submit-btn');
                        const submitText = document.getElementById('submit-text');
                        const submitIcon = document.getElementById('submit-icon');

                        if (method === 'M-Pesa') {
                            if (mpesaFields) mpesaFields.style.display = 'block';
                            if (amountGroup) amountGroup.style.display = 'none';
                            if (notesGroup) notesGroup.style.display = 'none';
                            if (submitText) submitText.innerText = 'Send STK Push';
                            if (submitIcon) submitIcon.className = 'fas fa-paper-plane';
                            if (submitBtn) submitBtn.className = 'btn btn-success';
                        } else {
                            if (mpesaFields) mpesaFields.style.display = 'none';
                            if (amountGroup) amountGroup.style.display = 'block';
                            if (notesGroup) notesGroup.style.display = 'block';
                            if (submitText) submitText.innerText = 'Record Payment';
                            if (submitIcon) submitIcon.className = 'fas fa-save';
                            if (submitBtn) submitBtn.className = 'btn btn-primary';
                        }
                    }
                    // Initialize on load and change
                    document.addEventListener('DOMContentLoaded', toggleMpesaUI);
                </script>
            @else
                <div class="card">
                    <div class="card-body text-center" style="padding:40px;">
                        <i class="fas fa-check-circle" style="font-size:48px;color:var(--success);margin-bottom:16px;"></i>
                        <h4 style="color:var(--success);margin:0 0 8px 0;">Payment Complete</h4>
                        <p style="color:var(--muted);margin:0;">This service has been fully paid.</p>
                        <div style="margin-top:20px;">
                            <a href="{{ route('services.print-report', $service) }}" class="btn btn-primary" target="_blank">
                                <i class="fas fa-print"></i> Print Receipt
                            </a>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    {{-- PAYMENT HISTORY --}}
    @if($payments->count())
        <div class="card" style="margin-top:20px;">
            <div class="card-header">
                <h4><i class="fas fa-history" style="color:var(--accent);margin-right:8px;"></i>Payment History</h4>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Amount</th>
                            <th>Method</th>
                            <th>Reference</th>
                            <th>Notes</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($payments as $payment)
                            <tr>
                                <td>{{ $payment->created_at->format('d M Y, H:i') }}</td>
                                <td>KES {{ number_format($payment->amount_paid, 2) }}</td>
                                <td>{{ $payment->payment_method }}</td>
                                <td>{{ $payment->mpesa_transaction_code ?? '—' }}</td>
                                <td style="color:var(--muted);">{{ $payment->notes ?? '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection