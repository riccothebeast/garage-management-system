<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Service Checklist - {{ $service->garage_entry_no }}</title>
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
        
        .subheader {
            font-size: 13px;
            color: #666;
            margin-top: 10px;
        }
        
        .service-id {
            font-size: 18px;
            color: #f97316;
            font-weight: bold;
            font-family: 'Courier New', monospace;
        }
        
        .info-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 40px;
            padding-bottom: 20px;
            border-bottom: 1px solid #e0e0e0;
        }
        
        .info-group {
            margin-bottom: 15px;
        }
        
        .info-label {
            font-size: 11px;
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
        
        .checklist-section {
            margin-bottom: 40px;
        }
        
        .section-title {
            background: #f5f5f5;
            border-left: 4px solid #f97316;
            padding: 12px 16px;
            font-weight: 600;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 20px;
            margin-top: 30px;
        }
        
        .checklist-group {
            margin-bottom: 30px;
        }
        
        .checklist-title {
            font-weight: 600;
            color: #1a1a1a;
            margin-bottom: 15px;
            font-size: 16px;
        }
        
        .checklist-items {
            list-style: none;
        }
        
        .checklist-items li {
            padding: 12px 0;
            border-bottom: 1px solid #e0e0e0;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .checklist-items li:last-child {
            border-bottom: none;
        }
        
        .checkbox {
            width: 24px;
            height: 24px;
            flex-shrink: 0;
            border: 2px solid #ddd;
            border-radius: 3px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: white;
        }
        
        .checkbox.checked {
            background: #f97316;
            border-color: #f97316;
            color: white;
            font-weight: bold;
        }
        
        .checkbox-label {
            flex: 1;
            font-size: 14px;
            color: #333;
        }
        
        .checklist-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        
        .checklist-table thead {
            background: #f5f5f5;
        }
        
        .checklist-table th {
            padding: 12px;
            text-align: left;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            border-bottom: 2px solid #e0e0e0;
            color: #666;
        }
        
        .checklist-table td {
            padding: 12px;
            border-bottom: 1px solid #e0e0e0;
            font-size: 14px;
        }
        
        .status-column {
            text-align: center;
        }
        
        .status-passed {
            color: #16a34a;
            font-weight: 600;
        }
        
        .status-failed {
            color: #dc2626;
            font-weight: 600;
        }
        
        .notes-section {
            margin-top: 30px;
            padding: 20px;
            background: #f9f9f9;
            border-left: 4px solid #f97316;
            border-radius: 4px;
        }
        
        .notes-title {
            font-weight: 600;
            color: #1a1a1a;
            margin-bottom: 10px;
        }
        
        .notes-content {
            font-size: 14px;
            color: #666;
            min-height: 60px;
            border: 1px solid #e0e0e0;
            padding: 12px;
            border-radius: 3px;
            background: white;
        }
        
        .signature-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            margin-top: 50px;
            padding-top: 30px;
            border-top: 1px solid #e0e0e0;
        }
        
        .signature-block {
            text-align: center;
        }
        
        .signature-line {
            border-bottom: 2px solid #333;
            height: 40px;
            margin-bottom: 10px;
        }
        
        .signature-label {
            font-size: 12px;
            color: #666;
            text-transform: uppercase;
            letter-spacing: 0.5px;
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
            .page-break {
                page-break-after: always;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        {{-- Header --}}
        <div class="header">
            <h1>Service Checklist</h1>
            <div class="service-id">{{ $service->garage_entry_no }}</div>
            <div class="subheader">{{ $service->created_at->format('d M Y') }}</div>
        </div>

        {{-- Service Information --}}
        <div class="info-section">
            <div>
                <div class="info-group">
                    <div class="info-label">Customer</div>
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
                    <div class="info-label">Mileage at Service</div>
                    <div class="info-value">{{ number_format($service->mileage_at_service) }} km</div>
                </div>
            </div>
        </div>

        {{-- Exterior Inspection --}}
        <div class="checklist-section">
            <div class="section-title">Exterior Inspection</div>
            <ul class="checklist-items">
                <li>
                    <div class="checkbox {{ $service->checklist->inspection_exterior ? 'checked' : '' }}">
                        {{ $service->checklist->inspection_exterior ? '✓' : '' }}
                    </div>
                    <span class="checkbox-label">Exterior Condition & Paint</span>
                </li>
            </ul>
        </div>

        {{-- Interior Inspection --}}
        <div class="checklist-section">
            <div class="section-title">Interior Inspection</div>
            <ul class="checklist-items">
                <li>
                    <div class="checkbox {{ $service->checklist->inspection_interior ? 'checked' : '' }}">
                        {{ $service->checklist->inspection_interior ? '✓' : '' }}
                    </div>
                    <span class="checkbox-label">Interior Condition & Cleanliness</span>
                </li>
            </ul>
        </div>

        {{-- Standard Service Checks --}}
        <div class="checklist-section">
            <div class="section-title">Standard Service Checks</div>
            <table class="checklist-table">
                <thead>
                    <tr>
                        <th>Item</th>
                        <th class="status-column">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Oil & Oil Filter</td>
                        <td class="status-column">
                            @if($service->checklist->inspection_exterior)
                                <span class="status-passed">✓ Checked</span>
                            @else
                                <span>—</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td>Air Filter</td>
                        <td class="status-column">
                            @if($service->checklist->inspection_exterior)
                                <span class="status-passed">✓ Checked</span>
                            @else
                                <span>—</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td>Brake System</td>
                        <td class="status-column">
                            @if($service->checklist->inspection_exterior)
                                <span class="status-passed">✓ Checked</span>
                            @else
                                <span>—</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td>Cooling System</td>
                        <td class="status-column">
                            @if($service->checklist->inspection_exterior)
                                <span class="status-passed">✓ Checked</span>
                            @else
                                <span>—</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td>Tire Pressure & Condition</td>
                        <td class="status-column">
                            @if($service->checklist->inspection_exterior)
                                <span class="status-passed">✓ Checked</span>
                            @else
                                <span>—</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td>Battery & Electrical</td>
                        <td class="status-column">
                            @if($service->checklist->inspection_exterior)
                                <span class="status-passed">✓ Checked</span>
                            @else
                                <span>—</span>
                            @endif
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        {{-- Notes --}}
        <div class="notes-section">
            <div class="notes-title">Technician Notes & Observations</div>
            <div class="notes-content">
                @if($service->notes)
                    {{ $service->notes }}
                @else
                    <em style="color: #999;">No notes recorded</em>
                @endif
            </div>
        </div>

        {{-- Signature Section --}}
        <div class="signature-section">
            <div class="signature-block">
                <div class="signature-line"></div>
                <div class="signature-label">Technician Signature</div>
            </div>
            <div class="signature-block">
                <div class="signature-line"></div>
                <div class="signature-label">Customer Signature</div>
            </div>
        </div>

        {{-- Footer --}}
        <div class="footer">
            <p>This is an official service checklist for {{ config('app.name', 'Garage Management System') }}</p>
            <p>Generated on {{ now()->format('d M Y, H:i') }}</p>
        </div>
    </div>

    <script>
        window.print();
    </script>
</body>
</html>
