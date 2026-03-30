<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Service Receipt - {{ $service->garage_entry_no }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #333;
            background: white;
            padding: 20px;
            line-height: 1.6;
        }
        
        .container {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            padding: 40px;
        }
        
        .header {
            text-align: center;
            margin-bottom: 40px;
            border-bottom: 3px solid #f97316;
            padding-bottom: 20px;
        }
        
        .header h1 {
            font-size: 28px;
            color: #1a1a1a;
            margin-bottom: 10px;
        }
        
        .report-date {
            color: #666;
            font-size: 13px;
            margin-top: 10px;
        }
        
        .section {
            margin-bottom: 30px;
        }
        
        .section-title {
            background: #f5f5f5;
            border-left: 4px solid #f97316;
            padding: 12px 16px;
            font-weight: 600;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 15px;
        }
        
        .two-column {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 20px;
        }
        
        .info-group {
            margin-bottom: 15px;
        }
        
        .info-label {
            font-size: 12px;
            color: #666;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 4px;
            font-weight: 600;
        }
        
        .info-value {
            font-size: 15px;
            color: #1a1a1a;
            font-weight: 500;
        }
        
        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }
        
        .status-open {
            background: #fef3c7;
            color: #92400e;
        }
        
        .status-in-progress {
            background: #dbeafe;
            color: #1e40af;
        }
        
        .status-completed {
            background: #dcfce7;
            color: #166534;
        }
        
        .status-closed {
            background: #f3f4f6;
            color: #374151;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        
        thead {
            background: #f5f5f5;
        }
        
        th {
            padding: 12px;
            text-align: left;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            border-bottom: 2px solid #e0e0e0;
            color: #666;
        }
        
        td {
            padding: 12px;
            border-bottom: 1px solid #e0e0e0;
            font-size: 14px;
        }
        
        tr:last-child td {
            border-bottom: 1px solid #e0e0e0;
        }
        
        .cost-table {
            width: 100%;
            max-width: 400px;
        }
        
        .cost-label {
            text-align: right;
            font-weight: 500;
            color: #666;
            padding: 8px 12px;
        }
        
        .cost-value {
            text-align: right;
            font-weight: 600;
            padding: 8px 12px;
            color: #1a1a1a;
        }
        
        .cost-total {
            background: #f97316;
            color: white;
            font-weight: bold;
            font-size: 16px;
        }
        
        .cost-row {
            border-bottom: 1px solid #e0e0e0;
        }
        
        .empty-state {
            color: #999;
            font-style: italic;
            padding: 20px;
            text-align: center;
            background: #f9f9f9;
            border-radius: 4px;
        }
        
        .footer {
            margin-top: 50px;
            padding-top: 20px;
            border-top: 1px solid #e0e0e0;
            text-align: center;
            color: #666;
            font-size: 12px;
        }
        
        @media print {
            body {
                padding: 0;
            }
            .container {
                padding: 0;
                max-width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        {{-- Header --}}
        <div class="header">
            <h1>Service Receipt</h1>
            <div class="report-number">{{ $service->garage_entry_no }}</div>
            <div class="report-date">{{ $service->created_at->format('d M Y') }}</div>
        </div>

        {{-- Customer & Vehicle Info --}}
        <div class="section">
            <div class="section-title">Customer & Vehicle Information</div>
            <div class="two-column">
                <div>
                    <div class="info-group">
                        <div class="info-label">Customer Name</div>
                        <div class="info-value">{{ $service->customer->name }}</div>
                    </div>
                    <div class="info-group">
                        <div class="info-label">Phone</div>
                        <div class="info-value">{{ $service->customer->phone }}</div>
                    </div>
                    @if($service->customer->email)
                    <div class="info-group">
                        <div class="info-label">Email</div>
                        <div class="info-value">{{ $service->customer->email }}</div>
                    </div>
                    @endif
                </div>
                <div>
                    <div class="info-group">
                        <div class="info-label">Vehicle</div>
                        <div class="info-value">{{ $service->vehicle->make }} {{ $service->vehicle->model }}</div>
                    </div>
                    <div class="info-group">
                        <div class="info-label">Plate Number</div>
                        <div class="info-value">{{ $service->vehicle->plate_number }}</div>
                    </div>
                    <div class="info-group">
                        <div class="info-label">Category</div>
                        <div class="info-value">{{ $service->vehicle->category }}</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Service Details --}}
        <div class="section">
            <div class="section-title">Service Details</div>
            <div class="two-column">
                <div>
                    <div class="info-group">
                        <div class="info-label">Status</div>
                        <div class="info-value">
                            <span class="status-badge status-{{ strtolower(str_replace(' ', '-', $service->status)) }}">
                                {{ $service->status }}
                            </span>
                        </div>
                    </div>
                    <div class="info-group">
                        <div class="info-label">Mileage at Service</div>
                        <div class="info-value">{{ number_format($service->mileage_at_service) }} km</div>
                    </div>
                    @if($service->serviceType)
                    <div class="info-group">
                        <div class="info-label">Service Type</div>
                        <div class="info-value">{{ $service->serviceType->name }}</div>
                    </div>
                    @endif
                </div>
                <div>
                    <div class="info-group">
                        <div class="info-label">Driver Name</div>
                        <div class="info-value">{{ $service->driver_name }}</div>
                    </div>
                    <div class="info-group">
                        <div class="info-label">Driver Phone</div>
                        <div class="info-value">{{ $service->driver_phone }}</div>
                    </div>
                    <div class="info-group">
                        <div class="info-label">Next Service Mileage</div>
                        <div class="info-value">{{ number_format($service->next_service_mileage) }} km</div>
                    </div>
                </div>
            </div>
            
            @if($service->notes)
            <div class="info-group">
                <div class="info-label">Notes</div>
                <div class="info-value">{{ $service->notes }}</div>
            </div>
            @endif
        </div>

        {{-- Cost Breakdown --}}
        <div class="section">
            <div class="section-title">Cost Breakdown</div>
            <table class="cost-table">
                <tr class="cost-row">
                    <td class="cost-label">Labour Cost:</td>
                    <td class="cost-value">KES {{ number_format($service->labour_cost, 2) }}</td>
                </tr>
                <tr class="cost-row">
                    <td class="cost-label">Parts Cost:</td>
                    <td class="cost-value">KES {{ number_format($service->parts_cost, 2) }}</td>
                </tr>
                <tr>
                    <td class="cost-label cost-total">Total Cost:</td>
                    <td class="cost-value cost-total">KES {{ number_format($service->labour_cost + $service->parts_cost, 2) }}</td>
                </tr>
            </table>
        </div>

        {{-- Service Checklist --}}
        @if($service->checklist)
        <div class="section">
            <div class="section-title">Service Checklist</div>
            @if($service->checklist->inspection_exterior || $service->checklist->inspection_interior)
            <table>
                <thead>
                    <tr>
                        <th>Item</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @if($service->checklist->inspection_exterior)
                    <tr>
                        <td>Exterior Inspection</td>
                        <td><strong>✓ Completed</strong></td>
                    </tr>
                    @endif
                    @if($service->checklist->inspection_interior)
                    <tr>
                        <td>Interior Inspection</td>
                        <td><strong>✓ Completed</strong></td>
                    </tr>
                    @endif
                </tbody>
            </table>
            @else
            <div class="empty-state">No checklist items recorded yet</div>
            @endif
        </div>
        @endif

        {{-- Parts --}}
        @if($service->parts->count() > 0)
        <div class="section">
            <div class="section-title">Parts Replaced</div>
            <table>
                <thead>
                    <tr>
                        <th>Part</th>
                        <th>Quantity</th>
                        <th>Cost</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($service->parts as $part)
                    <tr>
                        <td>{{ $part->part_name }}</td>
                        <td>{{ $part->quantity }}</td>
                        <td>KES {{ number_format($part->cost, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif

        {{-- Repairs --}}
        @if($service->repairs->count() > 0)
        <div class="section">
            <div class="section-title">Repairs & Work Done</div>
            <table>
                <thead>
                    <tr>
                        <th>Description</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($service->repairs as $repair)
                    <tr>
                        <td>{{ $repair->description }}</td>
                        <td>{{ $repair->status }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif

        {{-- Payments --}}
        @if($service->payments->count() > 0)
        <div class="section">
            <div class="section-title">Payments Received</div>
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Method</th>
                        <th>Amount</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($service->payments as $payment)
                    <tr>
                        <td>{{ $payment->paid_at->format('d M Y') }}</td>
                        <td>{{ $payment->payment_method }}</td>
                        <td>KES {{ number_format($payment->amount_paid, 2) }}</td>
                        <td>{{ $payment->payment_status }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <div style="margin-top: 20px; text-align: right;">
                <strong>Total Paid:</strong> KES {{ number_format($service->payments->sum('amount_paid'), 2) }}<br>
                <strong>Balance:</strong> KES {{ number_format($service->labour_cost + $service->parts_cost - $service->payments->sum('amount_paid'), 2) }}
            </div>
        </div>
        @endif

        {{-- Footer --}}
        <div class="footer">
            <p>This is an official service receipt for {{ config('app.name', 'Garage Management System') }}</p>
            <p>Generated on {{ now()->format('d M Y, H:i') }}</p>
        </div>
    </div>

    <script>
        window.print();
    </script>
</body>
</html>
