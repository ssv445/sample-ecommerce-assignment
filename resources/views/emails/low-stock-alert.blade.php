<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Low Stock Alert</title>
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
            background: #dc2626;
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
        .product-info {
            background: white;
            padding: 15px;
            border-radius: 8px;
            margin: 15px 0;
            border: 1px solid #e5e7eb;
        }
        .stock-warning {
            color: #dc2626;
            font-weight: bold;
            font-size: 18px;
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
        <h1>Low Stock Alert</h1>
    </div>
    <div class="content">
        <p>Hello Admin,</p>
        <p>This is an automated notification to inform you that the following product is running low on stock:</p>

        <div class="product-info">
            <h3>{{ $product->name }}</h3>
            <p><strong>Product ID:</strong> {{ $product->id }}</p>
            <p><strong>Price:</strong> ${{ number_format($product->price, 2) }}</p>
            <p class="stock-warning">Current Stock: {{ $product->stock_quantity }} units</p>
        </div>

        <p>Please consider restocking this product soon to avoid stockouts.</p>

        <p>Best regards,<br>E-Commerce System</p>
    </div>
    <div class="footer">
        <p>This is an automated message from your e-commerce application.</p>
    </div>
</body>
</html>
