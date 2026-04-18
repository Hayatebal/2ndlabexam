<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Rice Shop</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f5f5f5; }
        .nav { background: #28a745; padding: 15px 20px; }
        .nav a { color: white; text-decoration: none; margin-right: 20px; }
        .nav a:hover { text-decoration: underline; }
        .nav-right { float: right; }
        .container { max-width: 1200px; margin: 30px auto; padding: 0 20px; }
        h1 { color: #333; }
        .card { background: white; padding: 20px; border-radius: 8px; margin-bottom: 20px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; }
        .btn-card { display: block; padding: 30px; background: #28a745; color: white; text-decoration: none; border-radius: 8px; text-align: center; font-size: 18px; }
        .btn-card:hover { background: #218838; }
        .btn-card.blue { background: #007bff; }
        .btn-card.blue:hover { background: #0056b3; }
        .btn-card.purple { background: #6f42c1; }
        .btn-card.purple:hover { background: #5a32a3; }
    </style>
</head>
<body>
    <div class="nav">
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <a href="{{ route('rices.index') }}">Rice Products</a>
        <a href="{{ route('orders.index') }}">Orders</a>
        <a href="{{ route('payments.index') }}">Payments</a>
        <div class="nav-right">
            <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                @csrf
                <button type="submit" style="background:none; border:none; color:white; cursor:pointer; font-size:14px;">Logout</button>
            </form>
        </div>
    </div>
    <div class="container">
        <h1>Welcome to Rice Shop Dashboard!</h1>
        
        <div class="grid">
            <a href="{{ route('rices.index') }}" class="btn-card">
                Rice Products
            </a>
            <a href="{{ route('orders.index') }}" class="btn-card blue">
                Orders
            </a>
            <a href="{{ route('payments.index') }}" class="btn-card purple">
                Payments
            </a>
        </div>
    </div>
</body>
</html>
