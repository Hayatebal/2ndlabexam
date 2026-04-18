<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rice Products - Rice Shop</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 20px; background: #f5f5f5; }
        .container { max-width: 1200px; margin: 0 auto; }
        h1 { color: #333; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .btn { padding: 10px 20px; background: #28a745; color: white; text-decoration: none; border-radius: 4px; display: inline-block; }
        .btn:hover { background: #218838; }
        .btn-danger { background: #dc3545; }
        .btn-danger:hover { background: #c82333; }
        .btn-primary { background: #007bff; }
        .btn-primary:hover { background: #0056b3; }
        table { width: 100%; border-collapse: collapse; background: white; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #28a745; color: white; }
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
        <a href="{{ route('profile.edit') }}" style="float: right;">Profile</a>
    </div>
    <div class="container">
        <div class="header">
            <h1>Rice Products</h1>
            <a href="{{ route('rices.create') }}" class="btn">Create New Rice</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Price per KG</th>
                    <th>Stock</th>
                    <th>Description</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @foreach($rices as $rice)
                <tr>
                    <td>{{ $rice->name }}</td>
                    <td>₱{{ number_format($rice->price_per_kg, 2) }}</td>
                    <td>{{ $rice->stock }} kg</td>
                    <td>{{ $rice->description }}</td>
                    <td>
                        <a href="{{ route('rices.show', $rice->id) }}" class="btn btn-primary" style="padding: 5px 10px; font-size: 12px;">View</a>
                        <a href="{{ route('rices.edit', $rice->id) }}" class="btn" style="padding: 5px 10px; font-size: 12px;">Edit</a>
                        <form action="{{ route('rices.destroy', $rice->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" style="padding: 5px 10px; font-size: 12px;" onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>