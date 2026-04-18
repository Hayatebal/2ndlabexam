<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Details - Rice Shop</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 20px; background: #f5f5f5; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; }
        h1 { color: #333; }
        .detail-row { margin-bottom: 15px; padding: 10px; border-bottom: 1px solid #eee; }
        .detail-label { font-weight: bold; color: #555; }
        .btn { padding: 10px 20px; background: #28a745; color: white; text-decoration: none; border-radius: 4px; display: inline-block; }
        .btn-secondary { background: #6c757d; }
        .nav { background: #333; padding: 15px; margin-bottom: 20px; }
        .nav a { color: white; margin-right: 20px; text-decoration: none; }
    </style>
</head>
<body>
    <div class="nav">
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <a href="{{ route('rices.index') }}">Rice Products</a>
        <a href="{{ route('orders.index') }}">Orders</a>
        <a href="{{ route('payments.index') }}">Payments</a>
    </div>
    <div class="container">
        <h1>Order Details</h1>
        
        <div class="detail-row">
            <span class="detail-label">Order ID:</span> {{ $order->id }}
        </div>
        <div class="detail-row">
            <span class="detail-label">Customer:</span> {{ $order->user->name }}
        </div>
        <div class="detail-row">
            <span class="detail-label">Rice Product:</span> {{ $order->rice->name }}
        </div>
        <div class="detail-row">
            <span class="detail-label">Price per KG:</span> ₱{{ number_format($order->rice->price_per_kg, 2) }}
        </div>
        <div class="detail-row">
            <span class="detail-label">Quantity:</span> {{ $order->quantity }} kg
        </div>
        <div class="detail-row">
            <span class="detail-label">Total Price:</span> ₱{{ number_format($order->total_price, 2) }}
        </div>
        <div class="detail-row">
            <span class="detail-label">Status:</span> {{ ucfirst($order->status) }}
        </div>
        <div class="detail-row">
            <span class="detail-label">Created At:</span> {{ $order->created_at }}
        </div>

        @if($order->payment)
        <div class="detail-row">
            <span class="detail-label">Payment Status:</span> {{ ucfirst($order->payment->status) }}
        </div>
        @endif

        <a href="{{ route('orders.index') }}" class="btn btn-secondary">Back to Orders</a>
    </div>
</body>
</html>