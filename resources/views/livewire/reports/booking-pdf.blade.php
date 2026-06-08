<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Booking Report</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #333; }
        h1 { font-size: 18px; margin-bottom: 2px; color: #111; }
        h2 { font-size: 12px; color: #666; font-weight: normal; margin-top: 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th { background: #f3f4f6; text-align: left; padding: 6px 8px; font-size: 10px; text-transform: uppercase; border-bottom: 2px solid #e5e7eb; }
        td { padding: 6px 8px; border-bottom: 1px solid #e5e7eb; }
        tr:nth-child(even) td { background: #fafafa; }
        .summary { width: 100%; margin-bottom: 16px; }
        .summary td { border: 1px solid #e5e7eb; padding: 10px; text-align: center; }
        .summary .label { font-size: 10px; color: #666; }
        .summary .value { font-size: 16px; font-weight: bold; margin-top: 4px; }
        .footer { margin-top: 20px; font-size: 9px; color: #999; border-top: 1px solid #e5e7eb; padding-top: 8px; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .text-red { color: #dc2626; }
        .text-green { color: #16a34a; }
    </style>
</head>
<body>
    <h1>Booking Report</h1>
    <h2>Generated: {{ $generatedAt }}</h2>

    <table class="summary">
        <tr>
            <td><div class="label">Total Bookings</div><div class="value">{{ $summary['total_bookings'] }}</div></td>
            <td><div class="label">Total Amount</div><div class="value">{{ number_format($summary['total_amount'], 0) }} RWF</div></td>
            <td><div class="label">Total Paid</div><div class="value">{{ number_format($summary['total_paid'], 0) }} RWF</div></td>
            <td><div class="label">Outstanding</div><div class="value">{{ number_format($summary['total_balance'], 0) }} RWF</div></td>
        </tr>
    </table>

    <table>
        <thead>
            <tr>
                <th>Client</th>
                <th>Event</th>
                <th>Date</th>
                <th>Status</th>
                <th class="text-right">Guests</th>
                <th class="text-right">Amount</th>
                <th class="text-right">Paid</th>
                <th class="text-right">Balance</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($bookings as $booking)
                <tr>
                    <td>{{ $booking->client->name }}</td>
                    <td>{{ $booking->event->name }}</td>
                    <td>{{ $booking->event->date->format('M d, Y') }}</td>
                    <td>{{ ucfirst($booking->status) }}</td>
                    <td class="text-right">{{ $booking->guest_count }}</td>
                    <td class="text-right">{{ number_format($booking->amount, 0) }}</td>
                    <td class="text-right">{{ number_format($booking->paid_amount, 0) }}</td>
                    <td class="text-right {{ $booking->balance() > 0 ? 'text-red' : 'text-green' }}">{{ number_format($booking->balance(), 0) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Status Breakdown: {{ $summary['confirmed'] }} Confirmed, {{ $summary['pending'] }} Pending, {{ $summary['completed'] }} Completed, {{ $summary['cancelled'] }} Cancelled</p>
        <p>Event Management System — Kicukiro District</p>
    </div>
</body>
</html>
