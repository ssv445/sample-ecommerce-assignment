<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daily Sales Report</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background: #4f46e5;
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 8px 8px 0 0;
        }
        .content {
            background: #f9fafb;
            padding: 20px;
            border: 1px solid #e5e7eb;
            border-top: none;
            border-radius: 0 0 8px 8px;
        }
        .summary {
            display: flex;
            justify-content: space-around;
            background: white;
            padding: 20px;
            border-radius: 8px;
            margin: 15px 0;
            border: 1px solid #e5e7eb;
        }
        .summary-item {
            text-align: center;
        }
        .summary-value {
            font-size: 24px;
            font-weight: bold;
            color: #4f46e5;
        }
        .summary-label {
            color: #6b7280;
            font-size: 14px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
            background: white;
            border-radius: 8px;
            overflow: hidden;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
        }
        th {
            background: #f3f4f6;
            font-weight: 600;
        }
        .no-sales {
            text-align: center;
            padding: 20px;
            color: #6b7280;
        }
        .footer {
            text-align: center;
            margin-top: 20px;
            color: #6b7280;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Daily Sales Report</h1>
        <p>{{ $date->format('F d, Y') }}</p>
    </div>
    <div class="content">
        <p>Hello Admin,</p>
        <p>Here is your daily sales summary:</p>

        <div class="summary">
            <div class="summary-item">
                <div class="summary-value">${{ number_format($totalSales, 2) }}</div>
                <div class="summary-label">Total Revenue</div>
            </div>
            <div class="summary-item">
                <div class="summary-value">{{ $totalOrders }}</div>
                <div class="summary-label">Orders Placed</div>
            </div>
        </div>

        @if($productsSold->isNotEmpty())
            <h3>Products Sold Today</h3>
            <table>
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Qty Sold</th>
                        <th>Revenue</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($productsSold as $item)
                        <tr>
                            <td>{{ $item['product']->name ?? 'Deleted Product' }}</td>
                            <td>{{ $item['quantity'] }}</td>
                            <td>${{ number_format($item['revenue'], 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="no-sales">
                <p>No sales were recorded today.</p>
            </div>
        @endif

        <p>Best regards,<br>E-Commerce System</p>
    </div>
    <div class="footer">
        <p>This is an automated daily report from your e-commerce application.</p>
    </div>
</body>
</html>
